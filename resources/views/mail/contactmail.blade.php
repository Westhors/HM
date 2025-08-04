<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Message</title>
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            padding: 30px;
        }
        h2 {
            color: #4a90e2;
            margin-bottom: 10px;
        }
        h3 {
            margin: 5px 0;
            color: #444;
            font-weight: 500;
        }
        .content {
            margin-top: 20px;
            padding: 15px;
            background: #f2f2f2;
            border-left: 5px solid #4a90e2;
            border-radius: 4px;
            line-height: 1.6;
        }
        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #888;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h2>{{ $subject_mail }}</h2>

        <h3>👤 Name: <strong>{{ $name }}</strong></h3>
        <h3>📧 Email: <a href="mailto:{{ $email }}">{{ $email }}</a></h3>

        <div class="content">
            {!! nl2br(e($content)) !!}
        </div>

        <div class="footer">
            This message was sent via your website contact form.
        </div>
    </div>
</body>
</html>
