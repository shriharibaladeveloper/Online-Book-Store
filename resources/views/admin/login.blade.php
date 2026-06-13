<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container" style="max-width:380px; margin-top:8%;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="text-center mb-3">Admin Login</h4>

                @if($errors->any())
                    <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('admin.login.attempt') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Sign in</button>
                </form>

                <p class="text-muted small text-center mt-3 mb-0">
                    Demo: admin@bookstore.test / password
                </p>
            </div>
        </div>
        <p class="text-center mt-3"><a href="{{ route('home') }}">&larr; Back to store</a></p>
    </div>
</body>
</html>
