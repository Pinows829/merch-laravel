@extends('layouts.app')
@section('title', 'Product photos')
@section('back', route('admin.inventory'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
@if ($errors->any())
  <div class="err">{{ $errors->first() }}</div>
@endif

<table>
  <tr><th style="width:110px">Photo</th><th>Product</th><th>Upload new photo</th></tr>
  @foreach ($products as $p)
    <tr>
      <td>
        @if ($p->image)
          <img class="ph-img" src="{{ asset('assets/images/' . $p->image) }}" alt="{{ $p->name }}">
        @else
          <div class="ph">No photo</div>
        @endif
      </td>
      <td>{{ $p->name }}</td>
      <td>
        <form method="post" action="{{ route('admin.photos.update', $p->id) }}" enctype="multipart/form-data" class="row">
          @csrf
          <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
          <button>Upload</button>
        </form>
      </td>
    </tr>
  @endforeach
</table>
@endsection