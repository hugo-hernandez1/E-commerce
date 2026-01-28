@extends('layouts.master')
@section('title', 'Offers')
@section('content')

<style>
    .rectangle-container {
        width: 75%; 
        margin: 0 auto; 
        background-color: #785616; 
        padding: 20px; 
        border: 2px solid #FFFFFF; 
        border-radius: 10px; 
        /*opacity: 60%;*/
    }

    .title {
        font-size: 24px;
        color: #FFFFFF; /* Color del texto del título */
        text-align: center;
        margin-bottom: 20px; /* Espaciado inferior */
    }

    .offers-list {
        list-style: none; /* Eliminar los puntos de la lista */
        padding: 0;
        margin: 0;
        text-align: center;
    }

    .offer-item {
        font-size: 16px;
        color: #FFFFFF; /* Color del texto de las ofertas */
        margin-bottom: 10px; /* Espaciado entre cada oferta */
    }

    .add-offer-button {
        display: block;
        width: 100%; /* Ancho completo */
        text-align: center;
        margin-top: 20px; /* Espaciado superior */
    }
</style>

<div class="rectangle-container">
    <h1 class="title">Offers</h1>

    <ul class="offers-list">
    @foreach ($offers as $offer)
    <li class="offer-item">
        <a style="color: #FFFFFF;" href="{{ route('Offers.getUsers', $offer->id) }}"> <!-- Enlace a la vista de detalles de la oferta -->
            {{ $offer->discount }}% discount when {{ $offer->boughtProdNeeded}} products are bought
           
        </a>
        <form action="{{ route('offers.destroy', $offer->id) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>

        <form action="{{ route('Offers.edit', $offer->id) }}" method="GET" style="display: inline;">
            @csrf
            <button type="submit" class="edit-button">Edit</button>
        </form>

    </li>
@endforeach
    </ul>

    <a href="{{ route('Offers.create') }}" class="btn btn-primary add-offer-button">Add new offer</a>
</div>
@endsection
