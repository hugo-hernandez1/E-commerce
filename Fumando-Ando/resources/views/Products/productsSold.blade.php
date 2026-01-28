@extends('layouts.master')
@section('title', 'Products Sold')
@section('content')

<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <style>
    .content-background {
        background-color: rgba(255, 255, 255, 0.9);
        padding: 20px;
        border-radius: 10px;
    }
    @media (max-width: 768px) {
        .table-responsive {
            display: none;
        }
        .product-card {
            display: block;
        }
    }
    @media (min-width: 769px) {
        .product-card {
            display: none;
        }
    }
  </style>
</head>

<div class="container mt-4">
    <div class="content-background">
        <h2 class="text-center mb-4">All Products Sold</h2>
        <div class="table-responsive">
            <table class="table table-hover table-striped table-bordered" id="ordersTable">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Image</th>
                        <th scope="col">Product</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Price</th>
                        <th scope="col">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="img-thumbnail" style="width: 50px; height: auto;">
                            </td>
                            <td>{{ $product['name'] }}</td>
                            <td>{{ $product['quantity'] }}</td>
                            <td>{{ $product['price'] }}€</td>
                            <td>{{ $product['price'] * $product['quantity'] }}€</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Mobile view -->
        @foreach ($products as $product)
            <div class="product-card card mb-3">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ asset($product['image']) }}" class="img-fluid rounded-start" alt="{{ $product['name'] }}">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product['name'] }}</h5>
                            <p class="card-text"><strong>Quantity:</strong> {{ $product['quantity'] }}</p>
                            <p class="card-text"><strong>Price:</strong> {{ $product['price'] }}€</p>
                            <p class="card-text"><strong>Total:</strong> {{ $product['price'] * $product['quantity'] }}€</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        
        <div class="d-flex justify-content-center mt-4">
            {{ $products->withPath(url()->current())->links() }}
        </div>
    </div>
</div>

@endsection
