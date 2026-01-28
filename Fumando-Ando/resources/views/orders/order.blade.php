@extends('layouts.master')
@section('title', 'Order')
@section('content')

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pedido</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
</head>

<div class="container">

    <div class="row card order-list">
        <div class="card-header">
            <h5 class="card-title">Order #<?php echo $order["id"] ?></h5>
        
        <ul class="list-group">
            @foreach ($orderLines as $product)
                <li class="list-group-item d-flex align-items-center">
                    <a href="/product/<?php echo $product['product_id'] ?>">
                        <img src="<?php echo $product['image'] ?>" alt="<?php echo $product['name'] ?>"
                             style="width: 50px; height: auto;" class="flex-shrink-0 mr-3">
                    </a>
                    <div class="flex-grow-1">
                        <h5 class="mb-2"><?php echo $product['name'] ?></h5>
                    </div>
                    <div class="d-flex justify-content-end">
                        <h4>
                            <span class="badge badge-dark mr-2"> Qty. <?php echo $product['quantity'] ?></span>
                        </h4>
                        <h3>
                            <span class="badge badge-primary"> <?php echo $product['price'] ?>€ </span>
                        </h3>
                    </div>
                </li>
            @endforeach
            <li class="list-group-item d-flex justify-content-end fw-bold">
                <span class="flex-grow-1">Total:</span>
                <span class="fs-5">
                    @php
                        echo $order->price."€";
                    @endphp
                </span>
            </li>

        </ul>
    </div>

    <div class="row mt-2 mb-2">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Order Summary</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Order ID: <span class="fw-bold"> #<?php echo $order["id"] ?></span></li>
                        <li class="list-group-item">Order Date: <span class="fw-bold"> <?php echo $order->created_at->format('d/m/Y') ?> </span></li>
                        <li class="list-group-item">Delivery Status:

                            @if ($order['status'] == 'DELIVERED')
                                <span class="fw-bold text-success">
                                    Delivered on <?php echo $order['delivered_on'] ?>
                                </span>
                            @elseif ($order['status'] == 'PENDING')
                                <span class="fw-bold text-danger">
                                    Arriving before <?php echo $order->created_at->addDays(7)->format('d/m/Y') ?>
                                </span>
                            @endif

                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Shipping Address</h5>
                </div>
                <div class="card-body">
                    <p>
                        <?php echo $order['address'] ?>
                    </p>
                </div>
                @if ($order->status != 'PENDING' && Auth::user()->type==='Tobaccionist' && $order->price>0)
                <div class="card-footer text-end">
                    <form action="/orders/repeat/{{ $order->id }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Repeat order</button>
                    </form>
                </div>
                @elseif ($order->repeat != 'no')
                <div class="card-footer text-end">
                    Order repeats {{ $order->repeat }}
                </div>

                @endif
            </div>
        </div>
    </div>
</div>
@endsection