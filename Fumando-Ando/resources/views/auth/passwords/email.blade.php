@extends('layouts.master')

@section('content')
<link rel="stylesheet" type="text/css" href="/css/Profile.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1">

<div class="rectangle-container2" style="display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: Helvetica, sans-serif; color: white; text-align: center; padding: 20px;">
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 32px; color: white;">Reset Password</h1>
    <div class="user" style="width: 100%; max-width: 600px;">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="col-form-label text-md-end" style="font-weight: bold; color: white;">{{ __('Email Address') }}</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-0" style="text-align: center;">
                <button type="submit" class="btn btn-primary">
                    {{ __('Send Password Reset Link') }}
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    @media (max-width: 600px) {
        .rectangle-container2 {
            padding: 20px;
        }

        .user {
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

        .alert {
            text-align: left;
        }
    }
</style>
@endsection
