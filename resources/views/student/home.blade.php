@extends('layouts.app')
@section('title', 'Shop')

@section('content')
<section class="student-welcome">
  <p class="welcome-kicker">CTUKolek! · Student Portal</p>
  <h1>Welcome, ka-Techno <span>{{ auth()->user()->name }}</span>!</h1>
  <p>Find something from your college to wear with pride.</p>
</section>

<form method="get" action="{{ route('home') }}">
  <input name="q" value="{{ $q }}" placeholder="Search for products...">
</form>

@if ($q === '')
  <h2>Browse by college</h2>
  <div class="grid college-grid">
    @foreach ($colleges as $c)
      <a class="card btn alt college-tile" data-college="{{ $c->code }}" href="{{ route('college', $c) }}">
        <span class="college-code">{{ $c->code }}</span>
        <span class="college-name">{{ $c->name }}</span>
      </a>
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
