@extends('layouts.app')
@section('title', 'Stock alerts')
@section('back', route('admin.dashboard'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<p class="muted">Items at or below 15 in stock, as of {{ now()->format('d M Y') }}</p>

<table>
  <tr><th>Item</th><th>Size</th><th>Status</th><th>Stock</th></tr>
  @forelse ($sizes as $s)
    <tr>
      <td>{{ $s->product->name }}</td>
      <td>{{ $s->size }}</td>
      <td>@include('partials.badge', ['s' => $s->stock == 0 ? 'Out' : 'Low'])</td>
      <td>{{ $s->stock }}</td>
    </tr>
  @empty
    <tr><td colspan="4">Nothing needs restocking.</td></tr>
  @endforelse
</table>

<p><a class="btn" href="{{ route('admin.inventory') }}">Restock items</a></p>
@endsection