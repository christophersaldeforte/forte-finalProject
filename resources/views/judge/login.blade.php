<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Judge Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h1>Judge Portal</h1>
    <form method="POST" action="{{ route('judge.login.submit') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Access Code</label>
            <input type="text" name="access_code" class="form-control" required>
        </div>
        <button class="btn btn-primary">Login</button>
    </form>
</div>
</body>
</html>
