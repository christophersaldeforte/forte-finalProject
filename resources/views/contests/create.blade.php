@extends('layouts.app')

@section('title', 'Create Contest')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card card-modern p-4">
                <div class="card-body">
                    <h1 class="h4 mb-3">Create Contest</h1>
                    <p class="text-muted">Add a new contest with the type, judges, and contestants you need.</p>

                    <form method="POST" action="{{ route('contests.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Contest Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Contest Type</label>
                                <select name="contest_type" class="form-select">
                                    <option value="single">Single</option>
                                    <option value="double">Double</option>
                                    <option value="group">Group</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Number of Judges</label>
                                <input type="number" name="number_of_judges" class="form-control" value="2" min="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Number of Contestants</label>
                                <input type="number" name="number_of_contestants" class="form-control" value="2" min="1" required>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Tabulator Name</label>
                            <input type="text" name="tabulator_name" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">Save Contest</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
