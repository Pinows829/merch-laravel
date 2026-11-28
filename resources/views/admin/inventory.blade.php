@extends('layouts.app')
@section('title', 'Inventory management')
@section('back', route('admin.dashboard'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<p>
  <a class="btn" href="{{ route('admin.products.create') }}">Add new product</a>
  <a class="btn alt" href="{{ route('admin.photos') }}">Manage photos</a>
</p>

<table>
  <tr><th>Item</th><th>Size</th><th>Stock</th><th>Status</th><th>Update</th></tr>
  @foreach ($sizes as $s)
    <tr>
      <td>{{ $s->product->name }}</td>
      <td>{{ $s->size }}</td>
      <td>{{ $s->stock }}</td>
      <td>
        @if ($s->stock == 0) @include('partials.badge', ['s' => 'Out'])
        @elseif ($s->stock <= 15) @include('partials.badge', ['s' => 'Low'])
        @else OK @endif
      </td>
      <td>
        <form method="post" action="{{ route('admin.inventory.update', $s->id) }}" class="row">
          @csrf
          <input type="number" name="stock" value="{{ $s->stock }}" min="0" style="width:80px">
          <button>Save</button>
        </form>
      </td>
    </tr>
  @endforeach
</table>
@endsection