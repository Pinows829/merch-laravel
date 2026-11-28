@extends('layouts.app')
@section('title', 'Add product')
@section('back', route('admin.inventory'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
<form class="form card" method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
  @csrf
  @if ($errors->any())
    <div class="err">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
  @endif

  <label>Product name</label>
  <input name="name" value="{{ old('name') }}" maxlength="40" required>

  <label>Price (₱)</label>
  <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>

  <label>Category</label>
  <select name="category">
    @foreach (['Shirts', 'Jackets', 'Accessories', 'Uniform'] as $c)
      <option @selected(old('category') == $c)>{{ $c }}</option>
    @endforeach
  </select>

  @if (auth()->user()->role == 'system_admin')
    <label>College</label>
    <select name="college_id">
      @foreach ($colleges as $c)
        <option value="{{ $c->id }}" @selected(old('college_id') == $c->id)>{{ $c->code }}</option>
      @endforeach
    </select>
  @endif

  <label>Photo (JPG, PNG or WEBP, up to 2 MB)</label>
  <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">

  <label>Sizes and stock</label>
  @foreach (['S', 'M', 'L', 'XL', 'One size'] as $s)
    <div class="row">
      <label style="width:90px">
        <input type="checkbox" name="sizes[]" value="{{ $s }}" style="width:auto"
               @checked(in_array($s, old('sizes', [])))> {{ $s }}
      </label>
      <input type="number" name="stock[{{ $s }}]" value="{{ old('stock')[$s] ?? 0 }}" min="0" style="width:90px">
    </div>
  @endforeach