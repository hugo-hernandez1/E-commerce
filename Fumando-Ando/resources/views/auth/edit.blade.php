@extends('layouts.master')

@section('title', 'Edit Profile')

@section('content')
<link rel="stylesheet" href="/css/addProd.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<meta name="viewport" content="width=device-width, initial-scale=1">

<div class="rectangle-container2" style="display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: Helvetica, sans-serif; color: white; text-align: center; padding: 20px;">
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 32px; color: white;">Edit Profile</h1>
    <form method="POST" action="{{ route('user.update') }}" enctype="multipart/form-data" style="width: 100%; max-width: 600px;">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" style="font-weight: bold; color: white;">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" style="font-weight: bold; color: white;">Email</label>
            <input type="text" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" disabled>        
        </div>

        <div class="mb-3">
            <label for="address" style="font-weight: bold; color: white;">Address</label>
            <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $user->address) }}" required>
        </div>

        <div class="mb-3">
            <label for="phone" style="font-weight: bold; color: white;">Phone</label>
            <div class="input-group">
                <input class="form-control" id="phone" name="phone_number" type="tel" placeholder="Phone Number" value="{{ old('phone_number', explode('-', $user->phone)[1] ?? '') }}" required>
                <input type="hidden" name="country_code" id="country_code" value="{{ old('country_code', explode('-', $user->phone)[0] ?? '') }}">
            </div>
            <p>Insert the phone number without spaces (XXXXXXXXX)</p>
            @error('phone_number')
                <span class="text-danger error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image" style="font-weight: bold; color: white;">Profile Image</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage();">
            <p>(Leave empty if you don't want to change the image)</p>
            <div class="mb-3">
                <img id="image-preview" src="{{ $user->image ? asset($user->image) : '' }}" style="width: 150px; height: 150px; display: {{ $user->image ? 'block' : 'none' }};">
            </div>
        </div>

        <div class="mb-3">
            <label for="type" style="font-weight: bold; color: white;">Type</label>
            <select class="form-control" id="type" name="type">

                <option value="PrivateCustomer" @if ($user->type == 'PrivateCustomer') selected @endif>Private Customer</option>
                <option value="Tobaccionist" @if ($user->type == 'Tobaccionist') selected @endif>Tobaccionist</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>

    <form method="POST" action="{{ route('user.delete') }}" style="width: 100%; max-width: 600px; margin-top: 20px;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure? This action cannot be undone.');">Delete Profile</button>
    </form>
</div>

<!-- Include intl-tel-input JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInputField = document.querySelector("#phone");
        const countryCodeInput = document.querySelector("#country_code");
        const phone = "{{ old('phone', $user->phone) }}";

        const phoneInput = window.intlTelInput(phoneInputField, {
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

        if (phone) {
            const dialCode = phone.split('-')[0];
            const number = phone.split('-')[1];

            phoneInput.setNumber("+" + dialCode + number);

            countryCodeInput.value = dialCode;
        }

        phoneInputField.addEventListener('countrychange', function() {
            const selectedCountryData = phoneInput.getSelectedCountryData();
            countryCodeInput.value = selectedCountryData.dialCode;
        });

        function previewImage() {
            const file = document.querySelector('#image').files[0];
            const reader = new FileReader();

            reader.addEventListener("load", function () {
                document.querySelector('#image-preview').src = reader.result;
                document.querySelector('#image-preview').style.display = 'block';
            }, false);

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    });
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

        label {
            text-align: left;
            width: 100%;
        }

        p {
            text-align: left;
            width: 100%;
        }
    }

    .error-message {
        color: #ff0000;
        font-weight: bold; 
        margin-top: 5px;
        display: block;
        font-size: 1rem; 
    }

    /* Custom style for the dropdown */
    .iti__country-list {
        color: black !important;
    }

    /* Ensure phone input is the same size as other inputs */
    .iti {
        width: 100%;
    }

    /* Style for the dropdown input text */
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
        padding-left: 60px; /* Adjust to ensure proper alignment */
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
