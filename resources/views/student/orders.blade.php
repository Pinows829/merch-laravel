@extends('layouts.app')
@section('title', 'My orders')
@section('back', route('home'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
@if (session('placed'))
  <div class="ok">Order placed! Pick up at the college office, Mon–Fri 9am–4pm.</div>
@endif

@php $steps = ['Pending', 'Paid', 'Preparing', 'Ready for Pickup', 'Completed']; @endphp

@forelse ($orders as $o)
  @php $idx = array_search($o->status, $steps); @endphp
  <div class="card" style="margin-bottom:10px">
    <div class="row">
      <b>{{ $o->order_code }}</b>
      <span class="badge b-{{ preg_replace('/\W/', '', $o->status) }}">{{ $o->status }}</span>
      <span class="muted" style="margin-left:auto">{{ $o->created_at->format('d M Y') }}</span>
    </div>

    @foreach ($o->items as $item)
      <div>{{ $item->productSize->product->name }} ({{ $item->productSize->size }}) × {{ $item->quantity }}
        — ₱{{ number_format($item->unit_price * $item->quantity) }}</div>
    @endforeach

    <div><b>Total ₱{{ number_format($o->total) }}</b> · {{ $o->payment_method }}</div>

    <div class="muted">
      @foreach ($steps as $k => $s)
        {{ $idx !== false && $k <= $idx ? '✓' : '○' }} {{ $s }} &nbsp;
      @endforeach
    </div>
  </div>
@empty
  <p>No orders yet.</p>
@endforelse
@endsection