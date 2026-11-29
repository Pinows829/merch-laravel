@extends('layouts.app')
@section('title', 'Sales by college')
@section('back', route('admin.reports'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<div class="report-page">
  <header class="report-header">
    <div>
      <p class="dashboard-eyebrow">CTUKolek! · Reports</p>
      <h1>Sales by college</h1>
      <p class="muted">Review item sales for a selected date range.</p>
    </div>
  </header>

  <nav class="report-nav" aria-label="Reports">
    <a class="btn alt" href="{{ route('admin.reports') }}">Sales overview</a>
    <a class="btn" href="{{ route('admin.reports.sales') }}" aria-current="page">Sales by college</a>
    <a class="btn alt" href="{{ route('admin.reports.stock') }}">Stock alerts</a>
  </nav>

  <section class="card report-filter-card">
    <form class="report-filter" method="get" action="{{ route('admin.reports.sales') }}">
      <label>From<input type="date" name="from" value="{{ $from }}" required></label>
      <label>To<input type="date" name="to" value="{{ $to }}" required></label>
      <button>Apply dates</button>
    </form>
    @error('to')<p class="err report-error">{{ $message }}</p>@enderror
  </section>

  <section class="report-metrics" aria-label="Sales summary">
    <article class="card report-metric"><span>Total sales</span><b>₱{{ number_format($grand, 2) }}</b></article>
    <article class="card report-metric"><span>Colleges represented</span><b>{{ $groups->count() }}</b></article>
    <article class="card report-metric"><span>Items sold</span><b>{{ $groups->flatten(1)->sum('qty') }}</b></article>
  </section>

  <section class="report-section">
    <div class="section-heading">
      <div><p class="dashboard-eyebrow">{{ \Carbon\Carbon::parse($from)->format('d M Y') }} – {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</p><h2>Sales detail</h2></div>
      <div class="report-actions noprint">
        <a class="btn" href="{{ route('admin.reports.sales', ['from' => $from, 'to' => $to, 'export' => 1]) }}">Export CSV</a>
        <button class="btn alt" type="button" onclick="window.print()">Print</button>
      </div>
    </div>

    <div class="report-table-wrap">
      <table>
        <thead><tr><th>Order</th><th>Item</th><th>Qty</th><th class="numeric">Amount</th></tr></thead>
        <tbody>
          @forelse ($groups as $college => $lines)
            <tr class="subtotal"><th colspan="4">{{ $college }}</th></tr>
            @foreach ($lines as $r)
              <tr>
                <td>{{ $r->order_code }}</td>
                <td>{{ $r->item }}</td>
                <td>{{ $r->qty }}</td>
                <td class="numeric">₱{{ number_format($r->amount, 2) }}</td>
              </tr>
            @endforeach
            <tr class="subtotal"><td colspan="3">College subtotal</td><td class="numeric">₱{{ number_format($lines->sum('amount'), 2) }}</td></tr>
          @empty
            <tr><td class="empty-state" colspan="4">No sales found for this date range.</td></tr>
          @endforelse
          <tr class="grand"><th colspan="3">Grand total</th><th class="numeric">₱{{ number_format($grand, 2) }}</th></tr>
        </tbody>
      </table>
    </div>
  </section>
</div>
@endsection
