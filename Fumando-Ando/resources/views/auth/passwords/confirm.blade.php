@extends('layouts.master')

@section('content')
<link rel="stylesheet" type="text/css" href="/css/Profile.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1">

<div class="rectangle-container2" style="display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: Helvetica, sans-serif; color: white; text-align: center; padding: 20px;">
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 32px; color: white;">Confirm Password</h1>

    <div class="card" style="width: 100%; max-width: 600px;">
        <div class="card-header" style="font-weight: bold; color: white; background-color: #343a40;">{{ __('Confirm Password') }}</div>

        <div class="card-body">
            {{ __('Please confirm your password before continuing.') }}

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="mb-3">
                    <label for="password" style="font-weight: bold; color: white;" class="col-form-label text-md-end">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-0" style="text-align: center;">
                    <button type="submit" class="btn btn-primary">
                        {{ __('Confirm Password') }}
                    </button>

                    @if (Route::has('password.request'))
                        <a class="btn btn-link" href="{{ route('password.request') }}" style="color: white;">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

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

        .card-header {
            text-align: center;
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
