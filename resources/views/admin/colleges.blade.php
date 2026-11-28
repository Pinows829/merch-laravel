@extends('layouts.app')
@section('title', 'Manage colleges')
@section('back', route('admin.dashboard'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
@if ($errors->any())
  <div class="err">{{ $errors->first() }}</div>
@endif

@foreach ($colleges as $c)
  <form method="post" action="{{ route('admin.colleges.save') }}" class="card row" style="margin-bottom:8px">
    @csrf
    <input type="hidden" name="id" value="{{ $c->id }}">
    <input name="code" value="{{ $c->code }}" maxlength="10" style="width:90px" required>
    <input name="name" value="{{ $c->name }}" required>
    <span class="muted" style="white-space:nowrap">{{ $c->products_count }} products · {{ $c->students_count }} students</span>
    <button>Save</button>
  </form>
@endforeach

<h2>Add a college</h2>
<form method="post" action="{{ route('admin.colleges.save') }}" class="card">
  @csrf
  <label>Code (e.g. CBA)</label>
  <input name="code" maxlength="10" required>
  <label>College name</label>
  <input name="name" required>
  <button>Add college</button>
</form>
@endsection