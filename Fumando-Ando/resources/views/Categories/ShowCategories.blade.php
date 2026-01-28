@extends('layouts.master')
@section('title', 'Categorías')
@section('content')

<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
</head>

<br>

<div class="row justify-content-center">
<div class="col-auto">
<h2><span class="badge bg-primary">All categories</span></h2>

<div class="table-responsive-lg">
    <table class="table-light table-hover">
        <thead>
            <tr>
                <th scope="col" style="color: black; font-size:40px ">Name</th>
                <th colspan="2" scope="col" style="color: black; font-size:40px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>    
                        <a href="/products?cat{{$category->id}}={{$category->id}}">
                            <h5  style="color: black; font-size:30px">{{ $category->name }}</h5>
                        </a>
                    </td>
                    <td>
                        <form action="/categories/{{ $category->id }}" method="POST" onsubmit="return confirmUpdate({{$category->id}})" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="nuevoNombre{{$category->id}}" id="nuevoNombre{{$category->id}}" value="">
                            <button type="submit" class="btn btn-primary" style="font-size:30px">Edit</button>
                        </form>
                    </td>
                    <td>
                        <form action="/categories/{{ $category->id }}" method="POST" onsubmit="return confirmDelete()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:30px">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<form action="/categories" method="POST" onsubmit="return getNombre()" enctype="multipart/form-data">
    @csrf
    <button type="submit" class="btn btn-success">Add Category</button>
    <input type="hidden" name="nombre" id="nombre" value="">
</form>
</div>
</div>

<script>

    window.onload = function() {
        var successMessage = "{{ session('success') }}";
        var errorMessage = "{{ session('error') }}";
        if (successMessage) {
            alert(successMessage);
            "{{ session()->forget('success') }}";
        }
        if (errorMessage) {
            alert(errorMessage);
            "{{ session()->forget('error') }}";
        }
    }

    function getNombre() {
        var nombre = prompt("Please, enter the name of the category:");
        if (nombre != null) {
            document.getElementById("nombre").value = nombre;
            return true;
        } else {
            return false;
        }
    }

    function confirmDelete() {
        return confirm("Are you sure you want to delete this category?");
    }

    function confirmUpdate(categoryId) {
        var nuevoNombre = prompt("Please, add the new name of the category:");
        if (nuevoNombre != null) {
            document.getElementById("nuevoNombre" + categoryId).value = nuevoNombre;
            return true;
        } else {
            return false;
        }
    }



</script>


@endsection