@extends('layouts.app')
@section('title', 'Checkout')
@section('back', route('cart'))

@section('content')
@if ($errors->any())
  <div class="err">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
@endif

<div class="card">
  <h2>Order summary</h2>
  @foreach ($items as $i)
    <div class="row">
      <span>{{ $i['size']->product->name }} ({{ $i['size']->size }}) × {{ $i['qty'] }}</span>
      <b style="margin-left:auto">₱{{ number_format($i['line']) }}</b>
    </div>
  @endforeach
  <h3>Total ₱{{ number_format($total) }}</h3>

  <form method="post" action="{{ route('checkout') }}">
    @csrf
    <label>Payment method</label>
    <select name="payment_method" id="pm">
      <option @selected(old('payment_method') == 'GCash')>GCash</option>
      <option @selected(old('payment_method') == 'Cash on Pickup')>Cash on Pickup</option>
    </select>

    <div id="refbox">
      <label>GCash reference number</label>
      <input name="gcash_ref" value="{{ old('gcash_ref') }}">
    </div>

    <button class="full">Place order</button>
  </form>
</div>

<script>
  const pm = document.getElementById('pm');
  const box = document.getElementById('refbox');
  function toggle() { box.hidden = pm.value !== 'GCash'; }   // show the reference box only for GCash
  pm.addEventListener('change', toggle);
  toggle();
</script>
@endsection