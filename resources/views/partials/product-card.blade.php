<div class="card">
  @if ($product->image)
    <img class="ph-img" src="{{ asset('assets/images/' . $product->image) }}" alt="{{ $product->name }}">
  @else
    <div class="ph">No photo</div>
  @endif

  <b>{{ $product->name }}</b>
  <div>₱{{ number_format($product->price) }}</div>
  <a class="btn" href="{{ route('product', $product) }}">View</a>
</div>