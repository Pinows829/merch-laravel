@extends('layouts.app')
@section('title', $college->code . ' Merchandise')
@section('back', route('home'))

@section('content')
<div class="tabs">
  @foreach (['' => 'All', 'Shirts' => 'Shirts', 'Jackets' => 'Jackets', 'Accessories' => 'Accessories'] as $key => $label)
    <a class="btn {{ $cat === $key ? '' : 'alt' }}"
       href="{{ route('college', ['college' => $college, 'cat' => $key]) }}">{{ $label }}</a>
  @endforeach
</div>

<div class="grid">
  @forelse ($products as $p)
    @include('partials.product-card', ['product' => $p])
  @empty
    <p class="muted">No products in this category.</p>
  @endforelse
</div>
@endsection