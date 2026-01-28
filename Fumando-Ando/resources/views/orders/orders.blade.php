@extends('layouts.master')
@section('title', 'Orders')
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
    @if(Auth::user()->type === 'Admin')
        <h2><span class="badge bg-primary">ALL ORDERS</span></h2>
    @else
        <h2><span class="badge bg-primary">MY ORDERS</span></h2>
    @endif

    @if ($orders->isEmpty())
        <div class="alert alert-info" role="alert">
            You have no orders yet.
        </div>
    @else
        @if(session('success'))
            <script>
                alert("{{ session('success') }}");
                "{{ session()->forget('success') }}";
            </script>
        @endif

        @if (Auth::user()->type === 'Admin')
        <!-- Filters -->
        <div class="mb-3 p-3 bg-light rounded">
            <form action="/orders" method="GET">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="filterUser" class="form-label">User</label>
                        <!-- input del buscador por nombre -->
                        <input type="text" name="user" class="form-control" placeholder="Search by name or email">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="filterDateFrom" class="form-label">Order Date From</label>
                        <!-- input del buscador por fecha DESDE -->
                        <input type="date" name="dateFrom" id="filterDateFrom" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="filterDateTo" class="form-label">Order Date To</label>
                        <!-- input del buscador por fecha HASTA -->
                        <input type="date" name="dateTo" id="filterDateTo" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="filterStatus" class="form-label">Status</label>
                        <!-- input del buscador por estado -->
                        <select id="filterStatus" name="status" class="form-select">
                            <option value="">Select Status</option>
                            <option value="DELIVERED">DELIVERED</option>
                            <option value="PENDING">PENDING</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button type="submit" class="btn btn-primary mt-4">Filter</button>
                    </div>
                </div>
            </form>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-light table-striped table-bordered" id="ordersTable">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Order Info</th>
                        @if (Auth::user()->type === 'Admin')
                            <th scope="col">User</th>
                        @endif
                        <th scope="col">Status</th>
                        <th scope="col">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr class="order-row">
                            <td class="py-3 align-middle order-created-at" data-created-at="{{ $order->created_at }}">
                                <a href="/orders/{{ $order->id }}" class="text-decoration-none text-dark">
                                    <h5 class="mb-0">OrderID: {{ $order->id }}</h5>
                                </a>
                                @if (Auth::user()->type === 'Admin')
                                    <small class="text-muted">Ordered on {{ $order->created_at->format("d/m/Y") }}</small>
                                @endif
                                @foreach ($orderLines as $orderLine)
                                    @if ($orderLine->order_id == $order->id)
                                        <p class="mb-0">{{ $orderLine->name }}</p>
                                    @endif
                                @endforeach
                            </td>
                            @if (Auth::user()->type === 'Admin')
                                <td class="py-3 align-middle order-user" data-user="{{ $order->name }}">
                                    {{ $order->name }}<br><small class="text-muted">({{ $order->email }})</small>
                                </td>
                            @endif
                            <td class="py-3 align-middle order-status" data-status="{{ $order->status }}">
                                @if ($order->status == 'PENDING')
                                    <span class="badge bg-warning fs-6">
                                        Expected delivery<br>{{ $order->expected_delivery_date }}
                                    </span>
                                @elseif ($order->status == 'DELIVERED')
                                    <span class="badge bg-success fs-6">
                                        Delivered on<br>{{ $order->delivered_on }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 align-middle">
                                <span class="badge bg-dark fs-5 order-price">{{ $order->price }}€</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Mobile view -->
    @foreach ($orders as $order)
        <div class="product-card card mb-3">
            <div class="row g-0">
                <div class="col-md-8">
                    <div class="card-body">
                        <a href="/orders/{{ $order->id }}" class="text-decoration-none text-dark">
                            <h5 class="mb-0">OrderID: {{ $order->id }}</h5>
                        </a>
                        @if (Auth::user()->type === 'Admin')
                            <p class="card-text"><strong>Ordered on:</strong> {{ $order->created_at->format("d/m/Y") }}</p>
                        @endif
                        @foreach ($orderLines as $orderLine)
                            @if ($orderLine->order_id == $order->id)
                                <p class="mb-0">{{ $orderLine->name }}</p>
                            @endif
                        @endforeach
                        <div class="card-text">
                        <strong>User: </strong><small class="text-muted">{{ $order->name }}<br>({{ $order->email }})</small>
                        </div>
                        @if ($order->status == 'PENDING')
                            <span class="badge bg-warning fs-6">
                                Expected delivery<br>{{ $order->expected_delivery_date }}
                            </span>
                        @elseif ($order->status == 'DELIVERED')
                            <span class="badge bg-success fs-6">
                                Delivered on<br>{{ $order->delivered_on }}
                            </span>
                        @endif
                        <p class="card-text"><strong>Total:</strong> {{ $order['price'] }}€</p>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="row mt-4">
        @if ($recommendedProduct != null)
            <div class="col-md-4 offset-md-8">
                <div class="card">
                    <img src="{{ asset($recommendedProduct->image) }}" class="card-img-top" alt="{{ $recommendedProduct->name }}">
                    <div class="card-body">
                        <h5 class="card-title">RECOMMENDED PRODUCT</h5>
                        <h6>{{ $recommendedProduct->name }}</h6>
                        <p class="card-text">
                            <?php
                            $description = $recommendedProduct->description;
                            $firstPeriodPosition = strpos($description, '.');

                            if ($firstPeriodPosition !== false) {
                                echo substr($description, 0, $firstPeriodPosition + 1); // Include the period
                            } else {
                                echo $description;
                            }
                            ?>
                        </p>
                        <a href="/product/{{ $recommendedProduct->id }}" class="btn btn-primary">BUY</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
