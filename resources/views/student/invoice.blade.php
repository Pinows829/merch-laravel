@extends('layouts.app')
@section('title', 'Order invoice')
@section('back', route('orders'))

@section('content')
<div class="invoice-actions noprint">
  <p class="muted">Print this invoice or choose “Save as PDF” in your browser’s print dialog.</p>
  <button type="button" onclick="window.print()">Print / Save as PDF</button>
</div>

<article class="card invoice-sheet">
  <header class="invoice-header">
    <div>
      <div class="invoice-brand">CTUKolek!</div>
      <p class="invoice-subtitle">Campus merchandise order</p>
    </div>
    <div class="invoice-number">
      <span>Order invoice</span>
      <strong>{{ $order->order_code }}</strong>
    </div>
  </header>

  <div class="invoice-details">
    <section>
      <h2>Buyer</h2>
      <strong>{{ $order->user->name }}</strong>
      @if ($order->user->student_id)<div>Student ID: {{ $order->user->student_id }}</div>@endif
      <div>{{ $order->user->email }}</div>
      @if ($order->user->college)<div>{{ $order->user->college->name }}</div>@endif
    </section>
    <section>
      <h2>Order details</h2>
      <div><span>Order date</span><strong>{{ $order->created_at->format('d M Y') }}</strong></div>
      <div><span>Payment method</span><strong>{{ $order->payment_method }}</strong></div>
      @if ($order->gcash_ref)<div><span>GCash reference</span><strong>{{ $order->gcash_ref }}</strong></div>@endif
      <div><span>Order status</span><span class="badge b-{{ preg_replace('/\W/', '', $order->status) }}">{{ $order->status }}</span></div>
    </section>
  </div>

  <div class="invoice-table-wrap">
    <table class="invoice-items">
      <thead>
        <tr><th>Item</th><th>Size</th><th class="invoice-number-cell">Qty</th><th class="invoice-number-cell">Unit price</th><th class="invoice-number-cell">Amount</th></tr>
      </thead>
      <tbody>
        @foreach ($order->items as $item)
          <tr>
            <td>{{ $item->productSize->product->name }}</td>
            <td>{{ $item->productSize->size }}</td>
            <td class="invoice-number-cell">{{ $item->quantity }}</td>
            <td class="invoice-number-cell">₱{{ number_format($item->unit_price, 2) }}</td>
            <td class="invoice-number-cell">₱{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr><th colspan="4">Order total</th><th class="invoice-number-cell">₱{{ number_format($order->total, 2) }}</th></tr>
      </tfoot>
    </table>
  </div>

  <footer class="invoice-footer">
    <p>This invoice summarizes the order details recorded in CTUKolek!. Order status is shown above; this document alone does not confirm payment.</p>
    <span>Generated {{ now()->format('d M Y, g:i A') }}</span>
  </footer>
</article>
@endsection
