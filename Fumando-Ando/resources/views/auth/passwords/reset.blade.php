@extends('layouts.master')

@section('content')
<link rel="stylesheet" type="text/css" href="/css/Profile.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1">

<div class="rectangle-container2" style="display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: Helvetica, sans-serif; color: white; text-align: center; padding: 20px;">
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 32px; color: white;">Reset Password</h1>
    <div class="card-body" style="width: 100%; max-width: 600px;">
        <form method="POST" action="{{ route('password.update') }}" id="resetPasswordForm">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="col-form-label text-md-end" style="font-weight: bold; color: white;">{{ __('Email Address') }}</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="col-form-label text-md-end" style="font-weight: bold; color: white;">{{ __('Password') }}</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password-confirm" class="col-form-label text-md-end" style="font-weight: bold; color: white;">{{ __('Confirm Password') }}</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>

            <div class="mb-0" style="text-align: center;">
                <button type="submit" class="btn btn-primary">
                    {{ __('Reset Password') }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('resetPasswordForm').addEventListener('submit', function(event) {
    event.preventDefault();
    var form = this;

    alert('Password reset successfully!');

    window.location.href = '/';
});
</script>

<style>
    @media (max-width: 600px) {
        .rectangle-container2 {
            padding: 20px;
        }

        .card-body {
            padding: 15px;
        }

        .btn {
            width: 100%;
        }

        label {
            text-align: left;
            width: 100%;
        }

        .invalid-feedback {
            text-align: left;
        }
    }
</style>
@endsection
