@extends('layouts.app')
@section('title', 'Sales & distribution reports')
@section('back', route('admin.dashboard'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<div class="card">
  <b>Monthly sales</b>
  @if ($data->isEmpty())
    <p class="muted">No paid orders yet. Mark an order as Paid first.</p>
  @endif
  <div class="chart">
    @foreach ($data as $d)
      <div class="col">
        <div class="fill"><i style="height:{{ round($d->total / $max * 100) }}%"></i></div>
        <small>{{ $d->label }}<br>₱{{ number_format($d->total) }}</small>
      </div>
    @endforeach
  </div>
</div>

<p>
  <a class="btn alt" href="{{ route('admin.reports.sales') }}">Sales by college</a>
  <a class="btn alt" href="{{ route('admin.reports.stock') }}">Stock alerts</a>
</p>
@endsection