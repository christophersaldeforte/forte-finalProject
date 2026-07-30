@extends('layouts.app')

@section('title', 'Judge Login')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-6">
            <div class="card card-modern p-4">
                <h1 class="h4 mb-3">Judge Portal</h1>
                <p class="text-muted">Enter your judge access code to open the scoring page.</p>

                <form method="POST" action="{{ route('judge.login.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Access Code</label>
                        <input type="text" name="access_code" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
@endsection
