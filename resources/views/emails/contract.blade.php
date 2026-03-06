<!DOCTYPE html>
<html>
<body>
    <h2>Electricity Contract</h2>

    <p>Dear {{ $contract->customer->firstname }} {{ $contract->customer->lastname }},</p>

    <p>Please find attached your electricity contract.</p>

    <p>Kind regards,<br>Finance Department</p>
</body>
</html>