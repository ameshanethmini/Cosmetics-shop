@extends('layouts.app')

@section('content')
<div class="container-fluid px-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center py-5">
            <h1 class="display-1 font-weight-bold text-danger mb-2">404</h1>
            <h4 class="font-weight-bold mb-3">Page Not Found</h4>
            <p class="text-muted mb-4">The page you are looking for might have been removed or does not exist.</p>
            <a href="{{ route('home') }}" class="btn btn-danger rounded-pill px-5 py-2 font-weight-bold mr-2"><i class="fas fa-home mr-2"></i>Go Home</a>
            <a href="{{ route('shop') }}" class="btn btn-outline-danger rounded-pill px-5 py-2 font-weight-bold">Shop Now</a>
        </div>
    </div>
</div>
@endsection
