<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Success</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            background-color: #121212;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #e0e0e0;
        }
        .success-container {
            width: 400px;
            padding: 30px;
            border-radius: 12px;
            background-color: #1e1e1e;
            box-shadow: 0 0 20px rgba(255,77,77,0.3);
            text-align: center;
        }
        h1 {
            color: #ff4d4d;
            margin-bottom: 20px;
        }
        p {
            font-size: 16px;
            margin: 10px 0;
        }
        strong {
            color: #81c784;
        }
        .btn {
            margin-top: 20px;
            display: inline-block;
            background-color: #ff4d4d;
            color: #fff;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #ff6f6f;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <h1>Registration Successful</h1>
        <p><strong>Name:</strong> {{ $name }}</p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <a href="{{ route('register.form') }}" class="btn">Back to Register</a>
    </div>
</body>
</html>
