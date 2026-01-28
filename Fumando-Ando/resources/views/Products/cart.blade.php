@extends('layouts.master')
@section('title', 'Cart')

@section('content')
<div class="container"> 
  @if (count($products) > 0)
    <h2><span class="badge bg-primary">SHOPPING CART</span></h2>
    <div class="table-responsive bg-white p-3 rounded">
      <table class="table table-hover d-none d-md-table">
        <thead>
          <tr>
            <th scope="col">Image</th>
            <th scope="col">Product</th>
            <th scope="col">Price</th>
            <th scope="col">Quantity</th>
            <th scope="col">Subtotal</th>
            <th scope="col">Remove</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($products as $item)
            <tr>
              <td><img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" width="50"></td>
              <td>{{ $item->name }}</td>
              <td>
                @if ($type == 'Tobaccionist')
                  @if($offer)
                    <div style="text-decoration: line-through;">{{ $item->tobbaconistsPrice }}€</div>
                    {{ round(($item->tobbaconistsPrice * (1 - ($offer->discount) / 100)), 2) }}€
                  @else
                    {{ $item->tobbaconistsPrice }}€
                  @endif
                @else
                  @if($offer)
                    <div style="text-decoration: line-through;">{{ $item->privateCustPrice }}€</div>
                    {{ round(($item->privateCustPrice * (1 - ($offer->discount) / 100)), 2) }}€            
                  @else
                    {{ $item->privateCustPrice }}€
                  @endif
                @endif
              </td>
              <td>
                <form action="{{ route('cart') }}" method="POST" class="d-inline">
                  @csrf
                  <input type="hidden" name="id" value="{{ $item->id }}">
                  <input type="number" name="quantity" value="{{ $item->pivot->quantity }}" min="1" class="form-control d-inline" style="width: 60px;">
                  <button type="submit" class="btn btn-sm btn-primary">Update</button>
                </form>
              </td>
              <td>
                @if ($type == 'Tobaccionist')
                  @if ($offer)
                    {{ round(($item->tobbaconistsPrice * (1 - ($offer->discount) / 100)), 2) * $item->pivot->quantity }}€
                  @else
                    {{ $item->tobbaconistsPrice * $item->pivot->quantity }}€
                  @endif
                @else
                  @if ($offer)
                    {{ round(($item->privateCustPrice * (1 - ($offer->discount) / 100)), 2) * $item->pivot->quantity }}€
                  @else
                    {{ $item->privateCustPrice * $item->pivot->quantity }}€
                  @endif
                @endif
              </td>
              <td>
                <form action="/cart/{{ $item->id }}" method="POST" id="deleteForm">
                  @csrf
                  @method('DELETE')
                  <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(this.form)">Remove</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <!-- Mobile view -->
      <div class="d-block d-md-none">
        @foreach ($products as $item)
          <div class="card mb-3">
            <div class="card-body">
              <div class="d-flex justify-content-between">
                <div>
                  <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" width="50">
                </div>
                <div>
                  <h5 class="card-title">{{ $item->name }}</h5>
                  <p class="card-text">
                    Price: 
                    @if ($type == 'Tobaccionist')
                      @if($offer)
                        <span style="text-decoration: line-through;">{{ $item->tobbaconistsPrice }}€</span>
                        {{ round(($item->tobbaconistsPrice * (1 - ($offer->discount) / 100)), 2) }}€
                      @else
                        {{ $item->tobbaconistsPrice }}€
                      @endif
                    @else
                      @if($offer)
                        <span style="text-decoration: line-through;">{{ $item->privateCustPrice }}€</span>
                        {{ round(($item->privateCustPrice * (1 - ($offer->discount) / 100)), 2) }}€            
                      @else
                        {{ $item->privateCustPrice }}€
                      @endif
                    @endif
                  </p>
                  <p class="card-text">
                    Subtotal: 
                    @if ($type == 'Tobaccionist')
                      @if ($offer)
                        {{ round(($item->tobbaconistsPrice * (1 - ($offer->discount) / 100)), 2) * $item->pivot->quantity }}€
                      @else
                        {{ $item->tobbaconistsPrice * $item->pivot->quantity }}€
                      @endif
                    @else
                      @if ($offer)
                        {{ round(($item->privateCustPrice * (1 - ($offer->discount) / 100)), 2) * $item->pivot->quantity }}€
                      @else
                        {{ $item->privateCustPrice * $item->pivot->quantity }}€
                      @endif
                    @endif
                  </p>
                </div>
              </div>
              <div class="d-flex justify-content-between">
                <div>
                  <form action="{{ route('cart') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <input type="number" name="quantity" value="{{ $item->pivot->quantity }}" min="1" class="form-control d-inline" style="width: 60px;">
                    <button type="submit" class="btn btn-sm btn-primary mt-2">Update</button>
                  </form>
                </div>
                <div>
                  <form action="/cart/{{ $item->id }}" method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-sm btn-danger mt-2" onclick="confirmDelete(this.form)">Remove</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="row mt-2 bg-white p-3 rounded">
      <div class="col-lg-6 col-md-12 mt-2">
        <h3><strong>Total: {{ $totalPrice }}€</strong></h3>
      </div>
      <div class="col-lg-6 col-md-12 text-end mt-1">
        <a href="{{ route('checkout') }}" class="btn btn-primary">Purchase items</a>
      </div>
    </div>
  @else
    <p>Your shopping cart is empty!</p>
  @endif
</div>

<script>
    function confirmDelete(form) {
        if (confirm('Are you sure you want to remove this item?')) {
            form.submit();
        } else {
            // Cancel deletion
            return false;
        }
    }
</script>

@endsection
