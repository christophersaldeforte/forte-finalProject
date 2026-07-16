<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1 class="mb-4">CCDI Tabulation System</h1>
    <a href="{{ route('contests.create') }}" class="btn btn-primary">Create Contest</a>
    <hr>
    @foreach($contests as $contest)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $contest->name }}</h5>
                <p class="card-text">Type: {{ $contest->typeLabel() }} | Judges: {{ $contest->number_of_judges }} | Contestants: {{ $contest->number_of_contestants }}</p>
                <a href="{{ route('contests.show', $contest) }}" class="btn btn-outline-primary">Open</a>
            </div>
        </div>
    @endforeach
</div>
</body>
</html>
