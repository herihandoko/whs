@extends('layouts.auth')

@section('content')
<div class="auth-wrapper auth-basic px-2">
    <div class="auth-inner my-2">
        <!-- Login basic -->
        <div class="card mb-0">
            <div class="card-body">
                <a href="javascript:void(0);" class="brand-logo">
                    <img src="{{ asset('app-assets/images/logo/logo-runa.svg') }}" alt="Logo" height="60">
                </a>

                <h4 class="card-title mb-1">Welcome to WMS! 👋</h4>
                <p class="card-text mb-2">Please sign-in to your account</p>

                <form class="auth-login-form mt-2" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-1">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" aria-describedby="email" tabindex="1" autofocus autocomplete="username" />
                        @error('email')
                        <span class="error invalid-feedback" style="display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-1">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password">Password</label>
                            @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">
                                {{-- <small>Forgot Password?</small> --}}
                            </a>
                            @endif
                        </div>
                        <div class="input-group input-group-merge form-password-toggle @error('password') is-invalid @enderror">
                            <input type="password" class="form-control form-control-merge @error('password') is-invalid @enderror" id="password" name="password" tabindex="2" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" autocomplete="current-password" />
                            <span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span>
                        </div>
                        @error('password')
                        <span class="error invalid-feedback" style="display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" tabindex="3" {{ old('remember') ? 'checked' : '' }} />
                            <label class="form-check-label" for="remember"> Remember Me </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" tabindex="4">Sign in</button>
                </form>

                @if (Route::has('register'))
                <p class="text-center mt-2">
                    <span>New on our platform?</span>
                    <a href="{{ route('register') }}">
                        <span>Create an account</span>
                    </a>
                </p>
                @endif
            </div>
        </div>
        <!-- /Login basic -->
    </div>
</div>
@endsection
