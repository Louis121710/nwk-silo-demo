<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Silo Tracker</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; color: #222; }
        nav { border-bottom: 2px solid #2e7d32; padding-bottom: .5rem; margin-bottom: 1.5rem; }
        nav a { margin-right: 1rem; color: #2e7d32; font-weight: bold; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #ddd; }
        label { display: block; margin-top: .75rem; font-weight: bold; }
        input { padding: .4rem; width: 100%; max-width: 300px; box-sizing: border-box; }
        button { margin-top: 1rem; padding: .5rem 1rem; cursor: pointer; }
        .success { background: #e8f5e9; color: #1b5e20; padding: .75rem; border-radius: 4px; margin-bottom: 1rem; }
        .error { color: #b71c1c; font-size: .9rem; margin: .25rem 0 0; }
        .danger { background: #b71c1c; color: #fff; border: none; border-radius: 4px; margin: 0; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('silos.index') }}">Silos</a>
        <a href="{{ route('silos.create') }}">New silo</a>
    </nav>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>