@extends('layout')
@section('signup')


{{-- Success Message --}}
@if(session('success'))
<div class="position-fixed top-50 start-50 translate-middle z-index-sticky" style="z-index: 1050; min-width: 300px;">
    <div class="alert alert-success alert-dismissible fade show text-center shadow-lg" role="alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

{{-- Error Messages --}}
@if($errors->any())
<div class="container mt-4">
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <strong>Oops! Something went wrong:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

<div class="item-details-page mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <div class="line-dec"></div>
                    <h2><em>Sign Up</em> for Account</h2>
                </div>
            </div>
            <div class="container d-flex justify-content-center align-items-center">
    <form id="contact" action="{{ url('register') }}" method="post" class="p-4 shadow rounded bg-dark text-white" style="width: 100%; max-width: 500px;">
        @csrf

        <h3 class="text-center mb-4">Create Your Account</h3>

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Your Name" required>
        </div>

        <div class="mb-3">
            <label for="mobile" class="form-label">Mobile Number</label>
            <input type="tel" name="mobile" id="mobile" class="form-control" placeholder="Enter Your Mobile Number"
                   maxlength="10" pattern="[0-9]{10}" title="Enter a valid 10-digit mobile number" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter Your Email"
                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Enter Your Password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Sign Up</button>
        <!-- After the Sign Up button -->


<div class="text-center" margin-top="20px">
    <span>Already have an account?</span>
    <a href="{{ url('login') }}" class="text-info">Login here</a>
</div>
    </form>
</div>
@endsection 

