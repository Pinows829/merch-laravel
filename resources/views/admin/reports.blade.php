@extends('layouts.app')
@section('title', 'Reports overview')
@section('back', route('admin.dashboard'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<div class="report-page">
  <header class="report-header">
    <div>
      <p class="dashboard-eyebrow">CTUKolek! · Reports</p>
      <h1>Sales overview</h1>
      <p class="muted">Monthly sales from paid and in-progress orders over the past six months.</p>
    </div>
  </header>

  <nav class="report-nav" aria-label="Reports">
    <a class="btn" href="{{ route('admin.reports') }}" aria-current="page">Sales overview</a>
    <a class="btn alt" href="{{ route('admin.reports.sales') }}">Sales by college</a>
    <a class="btn alt" href="{{ route('admin.reports.stock') }}">Stock alerts</a>
  </nav>

  <section class="report-metrics" aria-label="Six-month summary">
    <article class="card report-metric"><span>Sales in period</span><b>₱{{ number_format($periodTotal, 2) }}</b></article>
    <article class="card report-metric"><span>Months with sales</span><b>{{ $activeMonths }} <small>of 6</small></b></article>
    <article class="card report-metric"><span>Top sales month</span><b class="metric-label">{{ $bestMonth?->label ?? '—' }}</b></article>
  </section>

  <section class="card report-chart-card">
    <div class="section-heading">
      <div><p class="dashboard-eyebrow">Monthly trend</p><h2>Sales by month</h2></div>
      <span class="muted">{{ $data->first()->label }} – {{ $data->last()->label }}</span>
    </div>

    @if ($periodTotal <= 0)
      <div class="empty-state">No paid orders were recorded during this period.</div>
    @endif

    <div class="chart" role="img" aria-label="Monthly sales chart for the past six months">
      @foreach ($data as $d)
        <div class="chart-col">
          <span class="chart-value">₱{{ number_format($d->total, 0) }}</span>
          <div class="bar-track"><i style="height:{{ $d->total > 0 ? max(4, round($d->total / $max * 100)) : 0 }}%"></i></div>
          <small>{{ $d->label }}</small>
        </div>
      @endforeach
    </div>
  </section>
</div>
@endsection
