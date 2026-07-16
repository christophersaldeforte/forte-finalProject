<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Contest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Create Contest</h1>
    <form method="POST" action="{{ route('contests.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Contest Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contest Type</label>
            <select name="contest_type" class="form-select">
                <option value="single">Single</option>
                <option value="double">Double</option>
                <option value="group">Group</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Number of Judges</label>
            <input type="number" name="number_of_judges" class="form-control" value="2" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Number of Contestants</label>
            <input type="number" name="number_of_contestants" class="form-control" value="2" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tabulator Name</label>
            <input type="text" name="tabulator_name" class="form-control">
        </div>
        <button class="btn btn-primary">Save Contest</button>
    </form>
</div>
</body>
</html>
