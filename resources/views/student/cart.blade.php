@extends('layouts.app')
@section('title', 'Your cart')
@section('back', route('home'))

@section('content')
@if (!$items)
  <p>Your cart is empty. <a href="{{ route('home') }}">Browse merchandise</a></p>
@else
  <table>
    <tr><th>Item</th><th>Qty</th><th>Price</th><th></th></tr>
    @foreach ($items as $i)
      <tr>
        <td>{{ $i['size']->product->name }} ({{ $i['size']->size }})</td>
        <td>{{ $i['qty'] }}</td>
        <td>₱{{ number_format($i['line']) }}</td>
        <td>
          <form method="post" action="{{ route('cart.remove') }}">
            @csrf
            <input type="hidden" name="size" value="{{ $i['size']->id }}">
            <button>Remove</button>
          </form>
        </td>
      </tr>
    @endforeach
    <tr><th colspan="2">Total</th><th colspan="2">₱{{ number_format($total) }}</th></tr>
  </table>

  <p>
    <a class="btn alt" href="{{ route('home') }}">Continue shopping</a>
    <a class="btn" href="{{ route('checkout') }}">Proceed to payment</a>
  </p>
@endif
@endsection