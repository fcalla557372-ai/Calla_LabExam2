<!DOCTYPE html>
<html>
<head>
    <title>Car Rental Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .btn { padding: 5px 10px; text-decoration: none; border: 1px solid #333; color: black; background: #eee; cursor: pointer;}
        .alert { color: green; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>Car Rental Management System</h2>
    @if ($message = Session::get('success'))
        <div class="alert">{{ $message }}</div>
    @endif
    
    @yield('content')
</body>
</html>