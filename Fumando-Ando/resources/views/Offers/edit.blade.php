


@extends('layouts.master')
@section('title', 'Nueva Oferta')
@section('content')

<style>
    .rectangle-container {
        width: 30%; /* Ancho del rectángulo */
        margin: 0 auto; /* Centrar horizontalmente */
        background-color: #785616; /* Color del rectángulo */
        padding: 20px; /* Espaciado dentro del rectángulo */
        border: 2px solid #FFFFFF; /* Borde del rectángulo */
        border-radius: 10px; /* Radio de borde */
    }

    .title {
        font-size: 24px;
        color: #FFFFFF; /* Color del texto del título */
        text-align: center;
        margin-bottom: 20px; /* Espaciado inferior */
    }

    .form-container {
        text-align: center; /* Centrar el formulario */
    }

    .form-input {
        margin-bottom: 20px; /* Espaciado entre cada campo de entrada */
    }

    .submit-button {
        display: inline-block;
        background-color: #FFFFFF; /* Color de fondo del botón */
        color: #785616; /* Color del texto del botón */
        padding: 10px 20px; /* Espaciado dentro del botón */
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        /*margin-top: 10px;*/
    }

    .submit-button:hover {
        background-color: #CCCCCC; /* Cambiar color de fondo al pasar el mouse */
    }
</style>

<div class="rectangle-container">
    <h1 class="title">Edit offer</h1>

    <div class="form-container">
        <form action="{{ route('Offers.update', $offer->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-input">
                <label for="discount">Discount (%):</label>
                <input type="number" name="discount" id="discount" value="{{ $offer->discount }}" required>
                @error('discount')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-input">
                <label for="boughtProdNeeded">Bought Products Needed:</label>
                <input type="number" name="boughtProdNeeded" id="boughtProdNeeded" value="{{ $offer->boughtProdNeeded }}" required>
                @error('boughtProdNeeded')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="submit-button">Update Offer</button>
        </form>
    </div>
</div>
@endsection