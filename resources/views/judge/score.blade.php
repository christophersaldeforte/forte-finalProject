<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Judge Scoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Judge Scoring</h1>
    <p><strong>Judge:</strong> {{ $judge->name }} | <strong>Contest:</strong> {{ $contest->name }}</p>
    <form method="POST" action="{{ route('judge.score.submit') }}">
        @csrf
        <input type="hidden" name="exposure_id" value="{{ $exposure?->id }}">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Contestant</th>
                <th>Score</th>
            </tr>
            </thead>
            <tbody>
            @foreach($contest->contestants as $contestant)
                <tr>
                    <td>{{ $contestant->displayName() }}</td>
                    <td>
                        <input type="number" step="0.01" name="scores[{{ $contestant->id }}]" class="form-control" value="0">
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <button class="btn btn-primary">Submit Scores</button>
    </form>
</div>
</body>
</html>
