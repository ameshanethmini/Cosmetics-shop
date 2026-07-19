@extends('layouts.app')

@section('content')
<div class="container-fluid home-px py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h4 class="font-weight-bold mb-4 text-center"><i class="fas fa-sign-in-alt text-danger mr-2"></i>Sign In</h4>
                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block btn-lg rounded-pill">Sign In</button>
                    </form>
                    <p class="text-center text-muted small mt-4 mb-0">
                        Don't have an account? <a href="{{ route('register') }}" class="text-danger font-weight-bold">Register</a>
                    </p>
                    <p class="text-center small mt-2">
                        <a href="{{ route('admin.login') }}" class="text-muted">Admin login →</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
