@extends('layouts.app')
@section('title', 'Order management')
@section('back', route('admin.dashboard'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<table>
  <tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th></tr>
  @forelse ($orders as $o)
    <tr>
      <td>{{ $o->order_code }}</td>
      <td>{{ $o->user->name }}</td>
      <td>₱{{ number_format($o->total) }}</td>
      <td>{{ $o->payment_method }}<br><small class="muted">{{ $o->gcash_ref }}</small></td>
      <td>
        <form method="post" action="{{ route('admin.orders.update', $o->id) }}" class="row">
          @csrf
          <select name="status">
            @foreach ($statuses as $s)
              <option @selected($s == $o->status)>{{ $s }}</option>
            @endforeach
          </select>
          <button>Update</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="5">No orders yet.</td></tr>
  @endforelse
</table>
@endsection