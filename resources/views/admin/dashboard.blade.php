@extends('layouts.app')
@section('title', $sys ? 'System administrator' : 'College admin dashboard')
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<div class="dashboard">
  <section class="dashboard-intro">
    <div>
      <p class="dashboard-eyebrow">CTUKolek! · Administration</p>
      <h1>Dashboard overview</h1>
      <p class="muted">A quick view of merchandise, orders, and stock activity.</p>
    </div>
    <a class="btn" href="{{ route('admin.orders') }}">Review orders</a>
  </section>

  <section class="stats" aria-label="Key metrics">
    <article class="card stat-card"><b>{{ $products }}</b><span>Products</span></article>
    <article class="card stat-card"><b>{{ $pending }}</b><span>Pending orders</span></article>
    <article class="card stat-card"><b>₱{{ number_format($sales) }}</b><span>Sales to date</span></article>
    <article class="card stat-card"><b>{{ $low }}</b><span>Low-stock items</span></article>
    @if ($sys)<article class="card stat-card"><b>{{ $users }}</b><span>Registered users</span></article>@endif
  </section>

  @if ($sys)
    <section class="dashboard-section">
      <div class="section-heading">
        <div><p class="dashboard-eyebrow">Order activity</p><h2>Orders by status</h2></div>
        <a href="{{ route('admin.orders') }}">Open order management <span aria-hidden="true">→</span></a>
      </div>
      @if (count($byStatus))
        <div class="status-summary">
          @foreach ($byStatus as $status => $count)
            <div class="card status-card">
              <span class="badge b-{{ preg_replace('/\W/', '', $status) }}">{{ $status }}</span>
              <b>{{ $count }}</b>
              <span class="muted">{{ (int) $count === 1 ? 'order' : 'orders' }}</span>
            </div>
          @endforeach
        </div>
      @else
        <div class="card empty-state">No order activity yet.</div>
      @endif
    </section>
  @endif

  <section class="dashboard-section">
    <div class="section-heading">
      <div><p class="dashboard-eyebrow">Latest activity</p><h2>Recent orders</h2></div>
      <a href="{{ route('admin.orders') }}">View all orders <span aria-hidden="true">→</span></a>
    </div>
    <div class="dashboard-table-wrap">
      <table>
        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
          @forelse ($recent as $o)
            <tr>
              <td><strong>{{ $o->order_code }}</strong><small class="table-subtext">{{ $o->created_at->format('d M Y') }}</small></td>
              <td>{{ $o->user->name }}</td>
              <td>₱{{ number_format($o->total) }}</td>
              <td>@include('partials.badge', ['s' => $o->status])</td>
            </tr>
          @empty
            <tr><td class="empty-state" colspan="4">No orders yet. New orders will appear here.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <section class="dashboard-section">
    <div class="section-heading">
      <div><p class="dashboard-eyebrow">Shortcuts</p><h2>Management</h2></div>
    </div>
    <div class="admin-links">
      @if ($sys)
        <a class="card admin-link" href="{{ route('admin.inventory') }}"><span><b>Inventory</b><small>Update products and stock</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
        <a class="card admin-link" href="{{ route('admin.photos') }}"><span><b>Product photos</b><small>Upload merchandise images</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
        <a class="card admin-link" href="{{ route('admin.colleges') }}"><span><b>Colleges</b><small>Manage college listings</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
        <a class="card admin-link" href="{{ route('admin.users') }}"><span><b>Users</b><small>View accounts and roles</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
      @else
        <a class="card admin-link" href="{{ route('admin.inventory') }}"><span><b>Inventory</b><small>Update products and stock</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
        <a class="card admin-link" href="{{ route('admin.photos') }}"><span><b>Product photos</b><small>Upload merchandise images</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
        <a class="card admin-link" href="{{ route('admin.orders') }}"><span><b>Orders</b><small>Review and update orders</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
        <a class="card admin-link" href="{{ route('admin.reports.stock') }}"><span><b>Stock alerts</b><small>See items that need restocking</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
      @endif
      <a class="card admin-link" href="{{ route('admin.reports') }}"><span><b>Reports</b><small>Review sales and distribution</small></span><span class="link-arrow" aria-hidden="true">→</span></a>
    </div>
  </section>
</div>
@endsection
