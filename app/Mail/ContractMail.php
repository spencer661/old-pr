<?php

namespace App\Mail;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ContractMail extends Mailable
{
    use Queueable, SerializesModels;

    public Contract $contract;

    public function __construct(Contract $contract)
    {
        $this->contract = $contract->load('customer');
    }

    public function build()
    {
        return $this->subject('Your Electricity Contract')
            ->view('emails.contract')
            ->attach(Storage::disk('public')->path($this->contract->file_path), [
                'as'   => $this->contract->original_name ?? 'contract.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}