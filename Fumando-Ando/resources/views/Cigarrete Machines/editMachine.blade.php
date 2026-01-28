@extends('layouts.master')
@section('title', 'Editar Modelo de Máquina Expendedora')
@section('content')
<head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/showProd.css">
    <style>
        .rectangle-container2 {
            background-color: #785616; /* Rellenar con el color marrón deseado */
            padding: 20px;
            border-radius: 10px;
            max-width: 900px;
            margin: 0 auto;
        }
        .image-placeholder-3 {
            width: 100%;
            border-radius: 10px;
        }
        @media (max-width: 768px) {
            .rectangle-container2 {
                padding: 15px;
            }
            .image-placeholder-3 {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="rectangle-container2">
        <form action="{{ route('CigarreteMachine.Update', $model->id) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <img id="imagen-preview" class="img-fluid image-placeholder-3" alt="Previsualización de la foto" src="{{ asset($model->image) }}">
                        <div class="mt-2">
                            <label for="image" style="color:white;">Change Image:</label>
                            <input type="file" id="image" name="image" class="form-control-file">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="nombre" style="color:white;">Name:</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $model->name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="descripcion" style="color:white;">Description:</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" required>{{ $model->description }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="max_capacity_prods" style="color:white;">Max. Num. Prods:</label>
                            <input type="number" class="form-control" id="max_capacity_prods" name="max_capacity_prods" value="{{ $model->max_capacity_prods }}" required>
                        </div>
                        <div class="form-group">
                            <label for="price" style="color:white;">Rent Price:</label>
                            <input type="text" class="form-control" id="price" name="price" value="{{ $model->rent_price }}" required>
                        </div>

                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between mt-3">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="/cigarrette_machines_model/{{ $model->id }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
@endsection
