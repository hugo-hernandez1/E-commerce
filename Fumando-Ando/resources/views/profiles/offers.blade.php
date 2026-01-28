@extends('layouts.master')
@section('title', 'Offers')
@section('content')

<style>
    .rectangle-container {
        width: 35%; 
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
                {{ $offer->discount }}% discount in 
                @foreach ($offer->categories as $category)
                    {{ $category->name }} <!-- Mostrar el nombre de la categoría -->
                @endforeach
            </li>
        @endforeach
    </ul>

</div>
@endsection
