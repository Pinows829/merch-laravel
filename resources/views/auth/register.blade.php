@extends('layouts.app')
@section('title', 'Create account')

@section('content')
<form class="form card" method="post" action="{{ route('register') }}">
  @csrf
  <h2>Register</h2>
  @if ($errors->any())
    <div class="err">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
  @endif

  <label>Full name</label>
  <input name="name" value="{{ old('name') }}" required>

  <label>Student ID</label>
  <input name="student_id" value="{{ old('student_id') }}" placeholder="23-1234-567" required>

  <label>School email</label>
  <input type="email" name="email" value="{{ old('email') }}" placeholder="name@school.edu.ph" required>

  <label>College</label>
  <select name="college_id" required>
    <option value="">Select your college</option>
    @foreach ($colleges as $c)
      <option value="{{ $c->id }}" @selected(old('college_id') == $c->id)>{{ $c->code }} — {{ $c->name }}</option>
    @endforeach
  </select>

  <label>Password</label>
  <input type="password" name="password" placeholder="At least 8 characters" required>

  <button class="full">Create account</button>
  <p class="muted">Already registered? <a href="{{ route('login') }}">Log in</a></p>
</form>
@endsection
