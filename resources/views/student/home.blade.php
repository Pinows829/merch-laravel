@extends('layouts.app')
@section('title', 'College Merchandise')

@section('content')
<form method="get" action="{{ route('home') }}">
  <input name="q" value="{{ $q }}" placeholder="Search for products...">
</form>

@if ($q === '')
  <h2>Browse by college</h2>
  <div class="grid">
    @foreach ($colleges as $c)
      <a class="card btn alt" href="{{ route('college', $c) }}">{{ $c->code }}</a>
    @endforeach
  </div>
@endif

<h2>{{ $q === '' ? 'Featured merchandise' : 'Search results' }}</h2>
<div class="grid">
  @forelse ($products as $p)
    @include('partials.product-card', ['product' => $p])
  @empty
    <p class="muted">No products found.</p>
  @endforelse
</div>
@endsection