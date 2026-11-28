@extends('layouts.app')
@section('title', 'College Merchandise')

@section('content')
<form class="form card" method="post" action="{{ route('login') }}">
  @csrf
  <h2>Welcome back</h2>
  @if (session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
  @error('login')<div class="err">{{ $message }}</div>@enderror

  <label>Student ID / Email</label>
  <input name="login" value="{{ old('login') }}" required>

  <label>Password</label>
  <input type="password" name="password" required>

  <button class="full">Log in</button>
  <p class="muted">No account? <a href="{{ route('register') }}">Register</a></p>
</form>
@endsection