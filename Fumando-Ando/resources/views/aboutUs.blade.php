@extends('layouts.master')

@section('title', 'About Us')

@section('content')
<link rel="prefetch" href="Products.Products">
<link rel="stylesheet" href="/css/Profile.css">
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
</style>

<div class="rectangle-container2" style="display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: Helvetica, sans-serif; color: white; text-align: center;">
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 32px; color: white;">About Fumando Ando</h1>

    <!-- Contenedor para centrar la imagen del logo -->
    <div class="logo-container">
        <img src="/imgs/Logo.png" alt="Logo" class="logo img-fluid">
    </div>
    <br><br>
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 20px; color: white;">WHAT IS FUMANDO ANDO?</h1>
    <!-- Descripción del proyecto -->
    <p style="font-size: 20px; color: white; font-family: Helvetica, sans-serif; text-align: justify;">
        We are a group of students from the University of Alicante who have developed a secure web platform named Fumando Ando for the sale of cigarettes and the rental of various types of cigarette vending machines. Our goal is to innovate in the market by providing a modern and efficient solution for acquiring tobacco products. The website is designed to ensure a safe and easy shopping experience, tailored to the needs of our customers. With this initiative, we aim to revolutionize the way consumers access tobacco products and vending machine rental services, offering a convenient and reliable alternative.
    </p>

    <br><br>
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 20px; color: white;">WHO ARE FUMANDO ANDO?</h1>
    <!-- Sección de About Us -->
    <div class="row">
        <!-- Miembro 1 -->
        <div class="col-md-6 col-lg-3 team-member">
            <img src="/imgs/hugo.jpeg" alt="Hugo Hernández" class="img-fluid" data-toggle="modal" data-target="#memberModal1">
            <h3>Hugo Hernández</h3>
            <p>Developer</p>
            <p style="text-align: justify;">"Programming in Laravel is like smoking a fine cigar: every ARTISANal command and well-wrapped package offers a robust and enjoyable development experience, perfect for those who appreciate quality and precision."</p>
        </div>
        <!-- Miembro 2 -->
        <div class="col-md-6 col-lg-3 team-member">
            <img src="/imgs/mauri.jpeg" alt="Mauricio González" class="img-fluid" data-toggle="modal" data-target="#memberModal2">
            <h3>Mauricio González</h3>
            <p>Developer</p>
            <p style="text-align: justify;">"Coding with elegance is like enjoying the deep, rich aroma of a fine cigar, each line a note in a symphony of digital creation."</p>
        </div>
        <!-- Miembro 3 -->
        <div class="col-md-6 col-lg-3 team-member">
            <img src="/imgs/adri.jpeg" alt="Adrián Romero" class="img-fluid" data-toggle="modal" data-target="#memberModal3">
            <h3>Adrián Romero</h3>
            <p>Developer</p>
            <p style="text-align: justify;">"With lines of intricate code sprawling before me like a labyrinth, cigars alight, their smoke swirling in lazy spirals, as I hum the timeless melody of 'Smoke on the Water' under the soft glow of the monitor's light in this nocturnal symphony of coding."</p>
        </div>
        <!-- Miembro 4 -->
        <div class="col-md-6 col-lg-3 team-member">
            <img src="/imgs/nico.jpeg" alt="Nicolás Martín" class="img-fluid" data-toggle="modal" data-target="#memberModal4">
            <h3>Nicolás Martín</h3>
            <p>Developer</p>
            <p style="text-align: justify;">"Programming in Laravel is like enjoying a good cigar: each well-written line of code and each executed command is savored slowly, leaving a sense of satisfaction and mastery."</p>
        </div>
    </div>
    <h1 class="mb-4" style="font-weight: bold; text-transform: uppercase; font-size: 20px; color: white;">OUR OFFICIAL PLAYLIST</h1>

    <iframe style="border-radius:12px" src="https://open.spotify.com/embed/playlist/3MBJq07GcoiEfhYci48edb?utm_source=generator&theme=0" width="100%" height="352" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>

</div>

<!-- Modal 1 -->
<div class="modal fade" id="memberModal1" tabindex="-1" aria-labelledby="memberModalLabel1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="memberModalLabel1">Hugo Hernández</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="/imgs/hugo.jpeg" alt="Hugo Hernández" class="img-fluid">
                <p class="mt-3" style="text-align: justify;">"Programming in Laravel is like smoking a fine cigar: every ARTISANal command and well-wrapped package offers a robust and enjoyable development experience, perfect for those who appreciate quality and precision."</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2 -->
<div class="modal fade" id="memberModal2" tabindex="-1" aria-labelledby="memberModalLabel2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="memberModalLabel2">Mauricio González</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="/imgs/mauri.jpeg" alt="Mauricio González" class="img-fluid">
                <p class="mt-3" style="text-align: justify;">"Coding with elegance is like enjoying the deep, rich aroma of a fine cigar, each line a note in a symphony of digital creation."</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal 3 -->
<div class="modal fade" id="memberModal3" tabindex="-1" aria-labelledby="memberModalLabel3" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="memberModalLabel3">Adrián Romero</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="/imgs/adri.jpeg" alt="Adrián Romero" class="img-fluid">
                <p class="mt-3" style="text-align: justify;">"With lines of intricate code sprawling before me like a labyrinth, cigars alight, their smoke swirling in lazy spirals, as I hum the timeless melody of 'Smoke on the Water' under the soft glow of the monitor's light in this nocturnal symphony of coding."</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal 4 -->
<div class="modal fade" id="memberModal4" tabindex="-1" aria-labelledby="memberModalLabel4" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="memberModalLabel4">Nicolás Martín</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="/imgs/nico.jpeg" alt="Nicolás Martín" class="img-fluid">
                <p class="mt-3" style="text-align: justify;">"Programming in Laravel is like enjoying a good cigar: each well-written line of code and each executed command is savored slowly, leaving a sense of satisfaction and mastery.".</p>
            </div>
        </div>
    </div>

</div>




@endsection
