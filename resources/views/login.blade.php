@extends('layout')

@section('login')
<div class="item-details-page">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="row">

            <div class="col-lg-12 p-0 mt-5">
                <div class="section-heading mb-0">
                    <div class="line-dec"></div>
                    <h2>Login To Your <em>Account</em></h2>
                </div>
            </div>

            {{-- Alert message for failed login --}}
            @if(session('failed'))
            <div class="col-lg-12 mt-4">
                <div class="alert alert-danger alert-dismissible fade show text-center shadow-sm" role="alert">
                    <strong>Oops!</strong> {{ session('failed') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
            @endif

            <div class="col-lg-12">
                <form id="contact" action="{{ url('loggedin') }}" method="post" class="login-form p-0 pt-5 pb-5">
                    @csrf
                    <div class="row justify-content-center">
                        <div class="col-md-10 mb-3">
                            <fieldset>
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" placeholder="Enter Your Email" autocomplete="on" required class="form">
                            </fieldset>
                        </div>

                        <div class="col-md-10 mb-3">
                            <fieldset>
                                <label for="password">Password</label>
                                <input type="password" name="password" id="password" placeholder="Enter Your Password" autocomplete="on" required>
                            </fieldset>
                        </div>

                        <div class="col-lg-10">
                            <fieldset>
                                <button type="submit" id="form-submit" class="orange-button">Login Now</button>
                            </fieldset>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
