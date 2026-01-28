@extends('layouts.master')

@section('title', 'Contact Us')

@section('content')
<link rel="prefetch" href="Products.Products">
<link rel="stylesheet" href="/css/Profile.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />

<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
    .user-img {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        object-fit: cover;
    }
    .team-member {
        text-align: center;
        margin-bottom: 2rem;
    }
    .team-member img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 1rem;
        cursor: pointer; /* Añadir cursor pointer para indicar que es clicable */
    }
    .team-member h3 {
        margin-bottom: 0.5rem;
    }
    .team-member p {
        font-size: 1rem;
    }
    .logo-container {
        display: flex;
        justify-content: center;
        width: 100%;
    }
    .logo {
        max-width: 80%; /* Ajusta el tamaño de la imagen según sea necesario */
    }
    .rectangle-container2 {
        padding: 20px;
    }
    @media (max-width: 768px) {
        .team-member img {
            width: 100px;
            height: 100px;
        }
        .team-member h3 {
            font-size: 1.2rem;
        }
        .team-member p {
            font-size: 0.9rem;
        }
    }
    @media (max-width: 576px) {
        .team-member img {
            width: 75px;
            height: 75px;
        }
        .team-member h3 {
            font-size: 1rem;
        }
        .team-member p {
            font-size: 0.8rem;
        }
        .rectangle-container2 {
            padding: 10px;
        }
        .logo {
            max-width: 100%;
        }
    }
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

    /* Estilo para el textarea del mensaje */
    textarea[name="message"] {
        height: 200px; /* Ajusta el tamaño según sea necesario */
        resize: none; /* Evita que el usuario cambie el tamaño del textarea */
    }

</style>

<div class="rectangle-container2" style="display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: Helvetica, sans-serif; color: white; text-align: center;">
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 32px; color: white;">CONTACT US</h1>

    <div class="logo-container">
        <img src="/imgs/Logo.png" alt="Logo" class="logo img-fluid">
    </div>

    <form method="POST" action="{{ route('contact') }}" enctype="multipart/form-data" style="width: 100%; max-width: 600px;">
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
            <label for="message" style="font-weight: bold; color: white;">Message</label>
            <textarea class="form-control" name="message" placeholder="Message" required>{{ old('message') }}</textarea>
            @error('message')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">SEND</button>
    </form>

    <br><br>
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

</script>

@endsection
