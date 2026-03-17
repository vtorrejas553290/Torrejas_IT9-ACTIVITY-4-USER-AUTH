<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <div class="card">
        <h1>Welcome, {{ auth()->user()->name }}!</h1>
        <p>You are logged in as {{ auth()->user()->email }}</p>

        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</div>

</body>
</html>