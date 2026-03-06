<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Monthly automatic invoice generation
|--------------------------------------------------------------------------
*/
Schedule::command('invoices:generate-monthly')
    ->monthlyOn(1, '09:00')
    ->timezone('Europe/Brussels');

/*
|--------------------------------------------------------------------------
| Yearly invoices
|--------------------------------------------------------------------------
*/
Schedule::command('invoices:generate --type=yearly')
    ->yearlyOn(1, 1, '09:00')
    ->timezone('Europe/Brussels');

/*
|--------------------------------------------------------------------------
| Daily overdue reminders (BEST: via command)
|--------------------------------------------------------------------------
*/
Schedule::command('invoices:send-reminders')
    ->dailyAt('09:00')
    ->timezone('Europe/Brussels');