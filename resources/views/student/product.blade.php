@extends('layouts.app')
@section('title', $product->name)
@section('back', $product->college_id ? route('college', $product->college_id) : route('home'))

@section('content')
@php $firstInStock = $product->sizes->firstWhere('stock', '>', 0)?->id; @endphp

<div class="card detail">
  @if ($product->image)
    <img class="ph-img" src="{{ asset('assets/images/' . $product->image) }}" alt="{{ $product->name }}">
  @else
    <div class="ph">No photo</div>
  @endif

  <h2>{{ $product->name }}</h2>
  @if ($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
  <b>₱{{ number_format($product->price) }}</b>
  <p>{{ $product->description }}</p>

  <form method="post" action="{{ url('/cart/add') }}">
    @csrf
    <label>Size</label>
    <div class="chips">
      @foreach ($product->sizes as $s)
        <label>
          <input type="radio" name="size" value="{{ $s->id }}"
                 @disabled($s->stock < 1) @checked($s->id === $firstInStock)>
          <span>{{ $s->size }} ({{ $s->stock }} left)</span>
        </label>
      @endforeach
    </div>

    <label>Quantity</label>
    <input type="number" name="qty" value="1" min="1" max="20">

    <button class="full">Add to cart</button>
  </form>
</div>
@endsection