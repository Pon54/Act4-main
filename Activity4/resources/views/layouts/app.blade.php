<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Blog Manager')</title>
  <style>
    body { 
      font-family: 'Segoe UI', Arial, sans-serif; 
      background: #121212; 
      margin: 0; 
      padding: 0; 
      color: #e0e0e0; 
      display: flex; 
      justify-content: center; 
      padding-top: 40px;
    }
    .container { 
      max-width: 900px; 
      width: 100%; 
      padding: 0 20px;
      box-sizing: border-box;
    }
    h1 { color: #ff4d4d; margin: 20px 0; }

    form { background: #1e1e1e; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(255,77,77,0.2); margin-bottom: 40px; }
    .form-group { margin-bottom: 14px; }
    label { font-weight: bold; display: block; margin-bottom: 6px; color: #81c784; }
    input, textarea { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 12px; background: #2c2c2c; color: #e0e0e0; }
    textarea { resize: vertical; min-height: 120px; }
    button { background: #ff4d4d; color: white; border: none; padding: 10px 16px; border-radius: 50px; cursor: pointer; transition: background 0.3s ease; }
    button:hover { background: #ff6f6f; }

    .error { background: #a5d6a7; color: #121212; padding: 10px; border-radius: 12px; margin-bottom: 16px; }

    .post { background: #1e1e1e; padding: 16px; border-radius: 12px; box-shadow: 0 4px 12px rgba(255,77,77,0.2); margin-bottom: 20px; }
    .post h2 { margin: 0 0 6px; color: #ff4d4d; }
    .post img { max-width: 100%; border-radius: 12px; margin-top: 10px; }
    .meta { color: #81c784; font-size: 0.9em; margin-bottom: 10px; }
    .actions a { margin-right: 12px; text-decoration: none; color: #ff4d4d; font-weight: bold; }
    .actions a:hover { color: #ff6f6f; }
  </style>
</head>
<body>
  <div class="container">
    @yield('content')
  </div>
</body>
</html>
