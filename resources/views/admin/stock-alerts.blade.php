@extends('layouts.app')
@section('title', 'Stock alerts')
@section('back', route('admin.dashboard'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
@php
  $outOfStock = $sizes->where('stock', 0)->count();
  $lowStock = $sizes->where('stock', '>', 0)->count();
  $isSystemAdmin = auth()->user()->role === 'system_admin';
@endphp

<div class="report-page">
  <header class="report-header">
    <div>
      <p class="dashboard-eyebrow">CTUKolek! · Reports</p>
      <h1>Stock alerts</h1>
      <p class="muted">Products and sizes with 15 or fewer units in stock, as of {{ now()->format('d M Y') }}.</p>
    </div>
  </header>

  <nav class="report-nav" aria-label="Reports">
    <a class="btn alt" href="{{ route('admin.reports') }}">Sales overview</a>
    <a class="btn alt" href="{{ route('admin.reports.sales') }}">Sales by college</a>
    <a class="btn" href="{{ route('admin.reports.stock') }}" aria-current="page">Stock alerts</a>
  </nav>

  <section class="report-metrics" aria-label="Stock summary">
    <article class="card report-metric"><span>Items needing attention</span><b>{{ $sizes->count() }}</b></article>
    <article class="card report-metric"><span>Out of stock</span><b>{{ $outOfStock }}</b></article>
    <article class="card report-metric"><span>Low stock (1–15)</span><b>{{ $lowStock }}</b></article>
  </section>

  <section class="report-section">
    <div class="section-heading">
      <div><p class="dashboard-eyebrow">Inventory</p><h2>Items to restock</h2></div>
      <a class="btn" href="{{ route('admin.inventory') }}">Open inventory</a>
    </div>

    <div class="report-table-wrap">
      <table>
        <thead>
          <tr>
            @if ($isSystemAdmin)<th>College</th>@endif
            <th>Product</th><th>Size</th><th>Status</th><th class="numeric">In stock</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($sizes as $s)
            <tr>
              @if ($isSystemAdmin)<td>{{ $s->product->college?->code ?? 'General' }}</td>@endif
              <td><strong>{{ $s->product->name }}</strong></td>
              <td>{{ $s->size }}</td>
              <td>@include('partials.badge', ['s' => $s->stock == 0 ? 'Out' : 'Low'])</td>
              <td class="numeric">{{ $s->stock }}</td>
            </tr>
          @empty
            <tr><td class="empty-state" colspan="{{ $isSystemAdmin ? 5 : 4 }}">All products are above the 15-unit alert threshold.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>
@endsection
