
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #343a40;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f8f9fa;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 0 0 5px 5px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>CRUD Laravel</h2>
    </div>
    <div class="content">
        {!! nl2br(e($body)) !!}
    </div>
    <div class="footer">
        <p>Email ini dikirim dari aplikasi CRUD Laravel</p>
        <p>&copy; {{ date('Y') }} CRUD Laravel. All rights reserved.</p>
    </div>
</body>
</html>

