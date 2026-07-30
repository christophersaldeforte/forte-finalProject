@extends('layouts.app')

@section('title', 'Contests')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Contests</h1>
            <p class="text-muted mb-0">Manage your contests, exposures, judges, and contestants from a clean dashboard.</p>
        </div>
        <a href="{{ route('contests.create') }}" class="btn btn-primary btn-lg">Create Contest</a>
    </div>

    <div class="row g-4">
        @forelse($contests as $contest)
            <div class="col-12 col-lg-6">
                <div class="card card-modern overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h2 class="h5 mb-1">{{ $contest->name }}</h2>
                                <div class="text-muted">{{ $contest->typeLabel() }}</div>
                            </div>
                            <span class="badge badge-soft">{{ $contest->number_of_contestants }} contestants</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-primary">{{ $contest->number_of_judges }} judge(s)</span>
                            @if($contest->tabulator_name)
                                <span class="badge bg-secondary">Tabulator: {{ $contest->tabulator_name }}</span>
                            @endif
                        </div>

                        <p class="mb-4 text-muted">Created at {{ $contest->created_at->format('M d, Y') }}</p>

                        <a href="{{ route('contests.show', $contest) }}" class="btn btn-outline-primary">Open contest</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-modern text-center py-5">
                    <div class="card-body">
                        <h3 class="h5">No contests yet</h3>
                        <p class="text-muted mb-3">Start by creating a contest and adding exposures, judges, and contestants.</p>
                        <a href="{{ route('contests.create') }}" class="btn btn-primary">Create first contest</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
