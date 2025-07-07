<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Alumni Notification</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">
    <h2>Message</h2>

    
    <p>{{ $messageMail }}</p>

    <hr>

    <h3>Student Info</h3>
    <p>Name: {{ $data->user->name ?? 'N/A' }}</p>
    <p>Faculty: {{ $data->faculty->name ?? 'N/A' }}</p>
    <p>Graduation Year: {{ $data->graduation_year }}</p>
</body>
</html>
