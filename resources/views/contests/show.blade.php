<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $contest->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>{{ $contest->name }}</h1>
    <p><strong>Type:</strong> {{ $contest->typeLabel() }}</p>

    <h3 class="mt-4">Add Exposure</h3>
    <form method="POST" action="{{ route('contests.exposures.store', $contest) }}" class="row g-2">
        @csrf
        <div class="col-md-4">
            <input type="text" name="title" class="form-control" placeholder="Exposure title" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="order" class="form-control" value="1" min="1">
        </div>
        <div class="col-md-2">
            <select name="is_final" class="form-select">
                <option value="0">Regular</option>
                <option value="1">Final</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" step="0.01" name="carry_over_percentage" class="form-control" value="0">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Add</button>
        </div>
    </form>

    <h3 class="mt-4">Add Contestant</h3>
    <form method="POST" action="{{ route('contests.contestants.store', $contest) }}" class="row g-2">
        @csrf
        <div class="col-md-2">
            <input type="number" name="number" class="form-control" placeholder="No." required>
        </div>
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="Name" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="second_name" class="form-control" placeholder="Second name">
        </div>
        <div class="col-md-2">
            <input type="text" name="gender" class="form-control" placeholder="Gender">
        </div>
        <div class="col-md-2">
            <button class="btn btn-secondary">Add</button>
        </div>
    </form>

    <h3 class="mt-4">Add Judge</h3>
    <form method="POST" action="{{ route('contests.judges.store', $contest) }}" class="row g-2">
        @csrf
        <div class="col-md-6">
            <input type="text" name="name" class="form-control" placeholder="Judge name" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="access_code" class="form-control" placeholder="Access code" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success">Add</button>
        </div>
    </form>

    <div class="mt-4">
        <a href="{{ route('contests.tabulate', $contest) }}" class="btn btn-outline-primary">Go to Tabulation</a>
        <a href="{{ route('judge.login') }}" class="btn btn-outline-secondary">Judge Portal</a>
    </div>
</div>
</body>
</html>
