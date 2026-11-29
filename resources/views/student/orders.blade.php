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

    <div class="order-progress" aria-label="Order progress">
      @foreach ($steps as $k => $s)
        @php
          $stepState = $idx === false || $k > $idx ? 'is-next' : ($k === $idx ? 'is-current' : 'is-complete');
        @endphp
        <span class="order-step stage-{{ preg_replace('/\W/', '', $s) }} {{ $stepState }}">
          <span aria-hidden="true">{{ $stepState === 'is-next' ? '○' : '✓' }}</span> {{ $s }}
        </span>
      @endforeach
    </div>

    <div class="invoice-action">
      <a class="btn alt" href="{{ route('orders.invoice', $o) }}" target="_blank" rel="noopener">Generate invoice</a>
    </div>
  </div>
@empty
  <p>No orders yet.</p>
@endforelse
@endsection
