@extends('layouts.app')
@section('title', $sys ? 'System administrator' : 'College admin dashboard')
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<div class="stats">
  <div class="card"><b>{{ $products }}</b>Products</div>
  <div class="card"><b>{{ $pending }}</b>Pending orders</div>
  <div class="card"><b>₱{{ number_format($sales) }}</b>Sales (paid)</div>
  <div class="card"><b>{{ $low }}</b>Low stock</div>
  @if ($sys)<div class="card"><b>{{ $users }}</b>Users</div>@endif
</div>

<h2>Recent orders</h2>
<table>
  @forelse ($recent as $o)
    <tr>
      <td>{{ $o->order_code }}</td>
      <td>{{ $o->user->name }}</td>
      <td>₱{{ number_format($o->total) }}</td>
      <td>@include('partials.badge', ['s' => $o->status])</td>
    </tr>
  @empty
    <tr><td>No orders yet.</td></tr>
  @endforelse
</table>

@if ($sys)
  <h2>Orders by status</h2>
  <div class="card">
    @forelse ($byStatus as $status => $count)
      {{ $status }}: <b>{{ $count }}</b><br>
    @empty
      No orders yet.
    @endforelse
  </div>
@endif

@if ($sys)
  <h2>Management</h2>
  <p>
    <a class="btn alt" href="{{ route('admin.colleges') }}">Colleges</a>
    <a class="btn alt" href="{{ route('admin.users') }}">Users</a>
    <a class="btn alt" href="{{ route('admin.orders') }}">Orders</a>
    <a class="btn alt" href="{{ route('admin.reports') }}">Reports</a>
  </p>
@else
  <p>
    <a class="btn alt" href="{{ route('admin.inventory') }}">Inventory</a>
    <a class="btn" href="{{ route('admin.orders') }}">Manage orders</a>
    <a class="btn alt" href="{{ route('admin.reports.stock') }}">Stock alerts</a>
    <a class="btn alt" href="{{ route('admin.reports') }}">Reports</a>
  </p>
@endif
@endsection     