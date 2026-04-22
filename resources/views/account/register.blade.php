@extends('account.master')
@section('title', 'Register')
@section('content')
    <div class="register-box">
        <div class="register-logo">
            <a href="#"><b>Admin</b>LTE</a>
        </div>

        <div class="card">
            <div class="card-body register-card-body">
                <p class="register-box-msg">Register a new membership</p>

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf

                    <div class="input-group mb-3">
                        <input type="text" name="name" class="form-control"
                               placeholder="Full Name" value="{{ old('name') }}" required>
                        <div class="input-group-text"><span class="bi bi-person"></span></div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control"
                               placeholder="Email" value="{{ old('email') }}" required>
                        <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control"
                               placeholder="Password" required>
                        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    </div>

                    <div class="row justify-content-center mb-3">
                        <div class="col-6">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Sign Up</button>
                            </div>
                        </div>
                    </div>
                </form>

                <p class="mb-0 text-center">
                    <a href="{{ route('login') }}" class="btn btn-warning btn-sm">I Already Have an Account</a>
                </p>
            </div>
        </div>
    </div>
@endsection