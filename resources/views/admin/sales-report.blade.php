@extends('layouts.app')
@section('title', 'Sales by college')
@section('back', route('admin.reports'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<form class="row noprint" method="get" action="{{ route('admin.reports.sales') }}">
  <label>From</label><input type="date" name="from" value="{{ $from }}" style="width:auto">
  <label>To</label><input type="date" name="to" value="{{ $to }}" style="width:auto">
  <button>Filter</button>
</form>

<p class="muted">{{ \Carbon\Carbon::parse($from)->format('d M Y') }} – {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</p>

<table>
  <tr><th>Order</th><th>Item</th><th>Qty</th><th>Amount</th></tr>

  @forelse ($groups as $college => $lines)
    <tr class="subtotal"><td colspan="4">{{ $college }}</td></tr>
    @foreach ($lines as $r)
      <tr>
        <td>{{ $r->order_code }}</td>
        <td>{{ $r->item }}</td>
        <td>{{ $r->qty }}</td>
        <td>₱{{ number_format($r->amount) }}</td>
      </tr>
    @endforeach
    <tr class="subtotal"><td colspan="3">Subtotal</td><td>₱{{ number_format($lines->sum('amount')) }}</td></tr>
  @empty
    <tr><td colspan="4">No paid orders in this date range.</td></tr>
  @endforelse

  <tr class="grand"><th colspan="3">GRAND TOTAL</th><th>₱{{ number_format($grand) }}</th></tr>
</table>

<p class="noprint">
  <a class="btn" href="{{ route('admin.reports.sales', ['from' => $from, 'to' => $to, 'export' => 1]) }}">Export (CSV)</a>
  <button class="btn alt" onclick="window.print()">Print</button>
</p>
@endsection