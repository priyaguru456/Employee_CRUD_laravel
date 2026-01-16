<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-dark text-white">
            Dashboard
        </div>
        <div class="card-body">
            <h4>Welcome, {{ auth()->user()->name }}</h4>
            <p>You are logged in successfully.</p>

            <a href="{{ route('products.index') }}" class="btn btn-primary">Products</a>

            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>