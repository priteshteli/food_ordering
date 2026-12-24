
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Food Ordering System')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        .navbar {
            background: #1f2937;
            padding: 18px 30px;
            display: flex;
            gap: 25px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar a:hover {
            color: #60a5fa;
        }
    </style>

    @yield('styles')
</head>
<body>

    <nav class="navbar">
        <a href="{{ url('/scale-orders') }}">Order List</a>
        <a href="{{ url('/scale-orders/create') }}">Create Order</a>
        <a href="{{ url('/scale-orders/report') }}">Sales Report</a>
    </nav>

    <main>
        @yield('content')
    </main>

</body>
</html>
