@extends('layouts.app')

@section('title', 'Judge Scoring')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Judge Scoring</h1>
            <p class="text-muted mb-1">Judge: {{ $judge->name }} · Contest: {{ $contest->name }}</p>
            @if($exposure)
                <p class="text-muted mb-0">Exposure: {{ $exposure->title }}</p>
            @endif
        </div>
        <div class="text-end">
            <a href="{{ route('judge.logout') }}" class="btn btn-outline-secondary">Logout</a>
        </div>
    </div>

    @if (! $exposure)
        <div class="alert alert-warning">No exposure has been assigned yet. Please ask the contest administrator to add an exposure.</div>
    @else
        <div class="card card-modern p-4">
            <form method="POST" action="{{ route('judge.score.submit') }}">
                @csrf
                <input type="hidden" name="exposure_id" value="{{ $exposure->id }}">

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Contestant</th>
                                @if($exposure->criteria->isNotEmpty())
                                    @foreach($exposure->criteria as $criterion)
                                        <th>
                                            <div>{{ $criterion->name }}</div>
                                            <small class="text-muted">{{ $criterion->min_score }}–{{ $criterion->max_score }}</small>
                                        </th>
                                    @endforeach
                                @else
                                    <th>Score</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contest->contestants as $contestant)
                                <tr>
                                    <td>{{ $contestant->displayName() }}</td>
                                    @if($exposure->criteria->isNotEmpty())
                                        @foreach($exposure->criteria as $criterion)
                                            <td>
                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    min="{{ $criterion->min_score }}"
                                                    max="{{ $criterion->max_score }}"
                                                    name="scores[{{ $contestant->id }}][{{ $criterion->id }}]"
                                                    class="form-control"
                                                    placeholder="{{ $criterion->min_score }}-{{ $criterion->max_score }}"
                                                >
                                            </td>
                                        @endforeach
                                    @else
                                        <td>
                                            <input type="number" step="0.01" name="scores[{{ $contestant->id }}]" class="form-control" placeholder="Score">
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 gap-3 flex-column flex-md-row">
                    <p class="text-muted mb-0">The final score is calculated automatically by criterion weight.</p>
                    <button class="btn btn-primary">Submit Scores</button>
                </div>
            </form>
        </div>
    @endif
@endsection
