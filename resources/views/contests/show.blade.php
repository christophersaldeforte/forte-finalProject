@extends('layouts.app')

@section('title', $contest->name)

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $contest->name }}</h1>
            <p class="text-muted mb-1">{{ $contest->typeLabel() }} · {{ $contest->number_of_judges }} judge(s) · {{ $contest->number_of_contestants }} contestant(s)</p>
            @if($contest->tabulator_name)
                <p class="text-muted">Tabulator: {{ $contest->tabulator_name }}</p>
            @endif
        </div>
        <div class="text-end">
            <a href="{{ route('contests.tabulate', $contest) }}" class="btn btn-primary">Tabulate</a>
            <a href="{{ route('judge.login') }}" class="btn btn-outline-secondary">Judge Portal</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card card-modern p-4 mb-4">
                <h2 class="h5 mb-3">Exposures</h2>

                @forelse($contest->exposures as $exposure)
                    <div class="mb-3 p-3 rounded-4 border">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                            <div>
                                <h3 class="h6 mb-1">{{ $exposure->title }}</h3>
                                <div class="text-muted">Order: {{ $exposure->order }} · {{ $exposure->is_final ? 'Final exposure' : 'Regular exposure' }}</div>
                            </div>
                            <span class="badge bg-primary">Top {{ $exposure->top_n_qualifiers ?: 'N/A' }}</span>
                        </div>

                        <div class="mb-3">
                            <strong>Criteria</strong>
                            @if($exposure->criteria->isEmpty())
                                <p class="text-muted mb-0">No criteria defined yet.</p>
                            @else
                                <ul class="list-unstyled mb-0">
                                    @foreach($exposure->criteria as $criterion)
                                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom border-dashed">
                                            <span>{{ $criterion->name }}</span>
                                            <span class="text-muted small">Weight {{ $criterion->weight_percentage }}% · {{ $criterion->min_score }}–{{ $criterion->max_score }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('exposures.criteria.store', $exposure) }}" class="row g-2">
                            @csrf
                            <div class="col-sm-5">
                                <input type="text" name="name" class="form-control form-control-sm" placeholder="Criterion name" required>
                            </div>
                            <div class="col-sm-2">
                                <input type="number" step="0.01" name="weight_percentage" class="form-control form-control-sm" placeholder="Weight %" value="100">
                            </div>
                            <div class="col-sm-2">
                                <input type="number" step="0.01" name="min_score" class="form-control form-control-sm" placeholder="Min" value="0">
                            </div>
                            <div class="col-sm-2">
                                <input type="number" step="0.01" name="max_score" class="form-control form-control-sm" placeholder="Max" value="100">
                            </div>
                            <div class="col-sm-1 d-grid">
                                <button class="btn btn-sm btn-outline-primary">Add</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <div class="alert alert-info">No exposures yet. Add an exposure to start building scoring criteria.</div>
                @endforelse

                <div class="mt-4 border-top pt-4">
                    <h3 class="h6 mb-3">Add Exposure</h3>
                    <form method="POST" action="{{ route('contests.exposures.store', $contest) }}" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <input type="text" name="title" class="form-control" placeholder="Exposure title" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="order" class="form-control" value="1" min="1" placeholder="Order">
                        </div>
                        <div class="col-md-2">
                            <select name="is_final" class="form-select">
                                <option value="0">Regular</option>
                                <option value="1">Final</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" step="0.01" name="carry_over_percentage" class="form-control" value="0" placeholder="Carry over %">
                        </div>
                        <div class="col-12 col-md-2">
                            <button class="btn btn-primary w-100">Add Exposure</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card card-modern p-4 mb-4">
                <h2 class="h5 mb-3">Contestants</h2>
                @if($contest->contestants->isEmpty())
                    <div class="alert alert-secondary">No contestants added yet.</div>
                @else
                    <div class="row g-3">
                        @foreach($contest->contestants as $contestant)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3">
                                    <strong>{{ $contestant->displayName() }}</strong>
                                    <p class="mb-0 text-muted">Number: {{ $contestant->number }} · {{ $contestant->gender ?: 'Gender not set' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-4 border-top pt-4">
                    <h3 class="h6 mb-3">Add Contestant</h3>
                    <form method="POST" action="{{ route('contests.contestants.store', $contest) }}" class="row g-3">
                        @csrf
                        <div class="col-md-2">
                            <input type="number" name="number" class="form-control" placeholder="No." required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="name" class="form-control" placeholder="Name" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="second_name" class="form-control" placeholder="Second name">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button class="btn btn-secondary">Add Contestant</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card card-modern p-4 mb-4">
                <h2 class="h5 mb-3">Judges</h2>
                @if($contest->judges->isEmpty())
                    <div class="alert alert-secondary">No judges added yet.</div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($contest->judges as $judge)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong>{{ $judge->name }}</strong>
                                    <div class="small text-muted">Access code: {{ $judge->access_code }}</div>
                                </div>
                                <span class="badge bg-primary">Judge</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-4 border-top pt-4">
                    <h3 class="h6 mb-3">Add Judge</h3>
                    <form method="POST" action="{{ route('contests.judges.store', $contest) }}" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Judge name" required>
                        </div>
                        <div class="col-md-6 d-flex gap-2">
                            <input type="text" name="access_code" class="form-control" placeholder="Access code" required>
                            <button class="btn btn-success">Add</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card card-modern p-4">
                <h2 class="h5 mb-3">Quick Actions</h2>
                <div class="d-grid gap-2">
                    <a href="{{ route('contests.tabulate', $contest) }}" class="btn btn-outline-primary">Open Tabulation</a>
                    <a href="{{ route('judge.login') }}" class="btn btn-outline-secondary">Judge Portal</a>
                </div>
            </div>
        </div>
    </div>
@endsection
