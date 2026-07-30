@extends('layouts.app')

@section('title', 'Tabulation')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Tabulation</h1>
            <p class="text-muted mb-0">{{ $contest->name }} · {{ $exposure?->title ?? 'No exposure selected' }}</p>
        </div>
        <div class="text-end">
            <a href="{{ route('contests.show', $contest) }}" class="btn btn-outline-secondary">Back to Contest</a>
        </div>
    </div>

    @if (!$exposure)
        <div class="alert alert-warning">This contest has no exposure yet. Add an exposure first.</div>
    @else
        <div class="card card-modern p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
                <div>
                    <h2 class="h5 mb-1">{{ $exposure->title }}</h2>
                    <p class="text-muted mb-0">Order {{ $exposure->order }} · {{ $exposure->is_final ? 'Final exposure' : 'Regular exposure' }}</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary">Top {{ $exposure->top_n_qualifiers ?: 'N/A' }}</span>
                </div>
            </div>
            <p class="mb-0 text-muted">Criteria weight is applied automatically when criteria are present.</p>
        </div>

        <div class="card card-modern p-4 mb-4">
            <form method="POST" action="{{ route('contests.scores.store', $contest) }}">
                @csrf
                <input type="hidden" name="exposure_id" value="{{ $exposure->id }}">
                <div class="mb-4">
                    <label class="form-label">Judge</label>
                    <select name="judge_id" class="form-select">
                        @foreach($contest->judges as $judge)
                            <option value="{{ $judge->id }}">{{ $judge->name }} ({{ $judge->access_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Contestant</th>
                                @if($exposure->criteria->isNotEmpty())
                                    @foreach($exposure->criteria as $criterion)
                                        <th>{{ $criterion->name }}<br><small class="text-muted">{{ $criterion->weight_percentage }}%</small></th>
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
                                                <input type="number" step="0.01" min="{{ $criterion->min_score }}" max="{{ $criterion->max_score }}" name="scores[{{ $contestant->id }}][{{ $criterion->id }}]" class="form-control" placeholder="{{ $criterion->min_score }}-{{ $criterion->max_score }}">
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

                <button class="btn btn-primary">Submit Scores</button>
            </form>
        </div>
    @endif
@endsection
