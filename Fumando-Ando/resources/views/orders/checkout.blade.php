@extends('layouts.master')
@section('title', 'Cart')

@section('content')

<div class="container">
    @if(session('error'))
        <script>
            alert("{{ session('error') }}");
            "{{ session()->forget('error') }}";
        </script>
    @endif
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body">
                    @if ($type == 'machine')
                    <h5 class="card-title fw-bold">Order for your machine</h5>
                    @else
                    <h5 class="card-title fw-bold">Review your order details</h5>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">Image</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>
                                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" width="50" class="img-fluid">
                                        </td>
                                        <td>
                                            <p>{{ $product->name }}</p>
                                        </td>
                                        <td>
                                            @if ($type == 'machine')
                                            <p>{{ $product->quantity }}</p>
                                            @else
                                            <p>{{ $product->pivot->quantity }}</p>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($type == 'Tobaccionist')
                                                @if($offer)
                                                    <div style="text-decoration: line-through;">{{ $product->tobbaconistsPrice }}€</div>
                                                    {{ round(($product->tobbaconistsPrice*(1-($offer->discount)/100)),2) }}€
                                                @else
                                                    {{ $product->tobbaconistsPrice }}€
                                                @endif
                                            @elseif ($type == 'machine')
                                                {{ 0 }}€
                                            @else
                                                @if($offer)
                                                    <div style="text-decoration: line-through;">{{ $product->privateCustPrice }}€</div>
                                                    {{ round(($product->privateCustPrice*(1-($offer->discount)/100)),2) }}€
                                                @else
                                                    {{ $product->privateCustPrice }}€
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No products in your cart!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="d-flex justify-content-end fw-bold">Total Price: {{ $totalPrice }}€</p>

                    <hr>

                    <form action="{{ route('checkout') }}" method="POST">
                    @if ($type != 'machine')
                    <h4>Delivery Options</h4>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="delivery_option" id="ultraFastDelivery" value="ULTRAFAST" checked>
                        <label class="form-check-label" for="ultraFastDelivery">
                            ULTRA FAST DELIVERY: ({{ Carbon\Carbon::today()->format('d-m-Y') }}) 4,99€
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="delivery_option" id="fastDelivery" value="FAST">
                        <label class="form-check-label" for="fastDelivery">
                            FAST DELIVERY: ({{ Carbon\Carbon::tomorrow()->format('d-m-Y') }}) 2,99€
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="delivery_option" id="normalDelivery" value="normal">
                        <label class="form-check-label" for="normalDelivery">
                            NORMAL DELIVERY: ({{ Carbon\Carbon::now()->addDays(3)->format('d-m-Y') }}) FREE
                        </label>
                    </div>

                    <hr>

                    @if (Auth::user()->type == 'Tobaccionist')

                        <h4>Order Repetition</h4>

                        <select class="form-select" aria-label="Order Repetition" name="repetition">
                            <option selected value="no">No</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    @endif
                    @else
                    <input type="hidden" name="delivery_option" value="normal">
                    @endif

                    <br>

                    @csrf
                    <input type="hidden" name="total_price" value="{{ $totalPrice }}">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="d-flex justify-content-end">  
                        @php
                            $val = ($type == 'machine') ? 'Order now' : 'Proceed to checkout';
                        @endphp
                        <input class="btn btn-primary me-2" type="submit" value="{{ $val }}">  
                        <a href="{{ route('cart') }}" class="btn btn-danger">Go back</a>
                    </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
