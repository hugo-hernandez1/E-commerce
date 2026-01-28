@extends('layouts.master')

@section('title', 'Register')

@section('content')
<link rel="stylesheet" href="/css/Profile.css">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Include intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />

<div class="rectangle-container2" style="display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: Helvetica, sans-serif; color: white; text-align: center; padding: 20px;">
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 32px; color: white;">Register</h1>
    
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" style="width: 100%; max-width: 600px;">
        @csrf

        <div class="form-group mb-3">
            <label for="name" style="font-weight: bold; color: white;">Full Name</label>
            <input class="form-control" name="name" type="text" placeholder="Full Name" value="{{ old('name') }}" required autocomplete="name" autofocus>
            @error('name')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="email" style="font-weight: bold; color: white;">Email Address</label>
            <input class="form-control" name="email" type="email" placeholder="Email Address" value="{{ old('email') }}" required autocomplete="email">
            @error('email')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="phone" style="font-weight: bold; color: white;">Phone</label>
            <div class="input-group">
                <input class="form-control" id="phone" name="phone_number" type="tel" placeholder="Phone Number" value="{{ old('phone_number') }}" required>
                <input type="hidden" name="country_code" id="country_code" value="{{ old('country_code') }}">
            </div>
            @error('phone_number')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="address" style="font-weight: bold; color: white;">Address</label>
            <input class="form-control" name="address" type="text" placeholder="Address" value="{{ old('address') }}" required>
            @error('address')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password" style="font-weight: bold; color: white;">Password</label>
            <input class="form-control" name="password" type="password" placeholder="Password" required autocomplete="new-password">
            @error('password')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password_confirmation" style="font-weight: bold; color: white;">Confirm Password</label>
            <input class="form-control" name="password_confirmation" type="password" placeholder="Confirm Password" required autocomplete="new-password">
        </div>

        <div class="form-group mb-3">
            <label for="image" style="font-weight: bold; color: white;">Profile Image</label>
            <input type="file" class="form-control" name="image" accept="image/png, image/jpeg" onchange="previewImage(event)">
            <img id="image-preview" class="img-fluid mt-3" style="display: none;" alt="Image preview">
            @error('image')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="type" style="font-weight: bold; color: white;">Type</label>
            <select class="form-control" name="type">
                <option value="PrivateCustomer">Private Customer</option>
                <option value="Tobaccionist">Tobaccionist</option>
            </select>
            @error('type')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>

    <div class="text-center mt-4">
        <a class="small" href="{{ route('login') }}" style="color: white;">Already have an account? Login here!</a>
    </div>
</div>

<!-- Include intl-tel-input JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script>
    const phoneInputField = document.querySelector("#phone");
    const countryCodeInput = document.querySelector("#country_code");
    const phoneInput = window.intlTelInput(phoneInputField, {
        initialCountry: "auto",
        separateDialCode: true,
        geoIpLookup: function(callback) {
            fetch('https://ipinfo.io/json', { headers: { 'Accept': 'application/json' }})
                .then((resp) => resp.json())
                .then((resp) => {
                    const countryCode = (resp && resp.country) ? resp.country : "us";
                    callback(countryCode);
                });
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    });

    phoneInputField.addEventListener('countrychange', function() {
        const selectedCountryData = phoneInput.getSelectedCountryData();
        countryCodeInput.value = selectedCountryData.dialCode;
    });

    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const imagePreview = document.getElementById('image-preview');
            imagePreview.src = reader.result;
            imagePreview.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<style>
    @media (max-width: 600px) {
        .rectangle-container2 {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .btn {
            width: 100%;
        }

        img#image-preview {
            max-width: 100%;
            height: auto;
        }
    }

    .error-message {
        color: #ff0000;
        font-weight: bold; 
        margin-top: 5px;
        display: block;
        font-size: 1rem; 
    }

    
    .iti__country-list {
        color: black !important;
    }

    /* Ensure phone input is the same size as other inputs */
    .iti {
        width: 100%;
    }

    
    .iti__selected-flag {
        width: auto;
    }

    .iti__selected-flag .iti__flag {
        margin-right: 10px;
    }

    .iti__flag-container {
        width: auto;
    }

    .iti--allow-dropdown input {
        padding-left: 60px; 
    }

    .input-group {
        display: flex;
        align-items: center;
    }

    .input-group .form-control {
        flex: 1;
    }

    .input-group .country-code-input {
        max-width: 120px;
        margin-right: 10px;
    }
    .iti__selected-dial-code {
        color: black !important;
    }
</style>
@endsection
