<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Alumni Message</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; background-color: #f5f5f5;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px;">
        <h2 style="color: #2c3e50;">Message</h2>
        <p>{{ is_string($message) ? $message : 'Invalid message format' }}
</p>

        <hr>


</body>
</html>
