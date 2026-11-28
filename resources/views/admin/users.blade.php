@extends('layouts.app')
@section('title', 'Manage users')
@section('back', route('admin.dashboard'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">@endpush

@section('content')
@if (session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
@if ($errors->any())<div class="err">{{ $errors->first() }}</div>@endif

<p>
  @foreach (['' => 'All', 'student' => 'Students', 'college_admin' => 'College admins', 'system_admin' => 'System admins'] as $key => $label)
    <a class="btn {{ $role === $key ? '' : 'alt' }}" href="{{ route('admin.users', ['role' => $key]) }}">{{ $label }}</a>
  @endforeach
</p>

<table>
  <tr><th>Name</th><th>Email / Student ID</th><th>Role</th><th>College</th><th>New password</th></tr>
  @foreach ($users as $u)
    <tr>
      <td>{{ $u->name }}</td>
      <td>{{ $u->email }}<br><small class="muted">{{ $u->student_id }}</small></td>
      <td>{{ str_replace('_', ' ', $u->role) }}</td>
      <td>{{ $u->college?->code }}</td>
      <td>
        <form method="post" action="{{ route('admin.users.reset', $u) }}" class="row">
          @csrf
          <input type="password" name="password" placeholder="8+ characters" style="width:140px" required>
          <button>Reset</button>
        </form>
      </td>
    </tr>
  @endforeach
</table>

<h2>Create a college admin</h2>
<form method="post" action="{{ route('admin.users.create') }}" class="card">
  @csrf
  <label>Full name</label><input name="name" value="{{ old('name') }}" required>
  <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
  <label>College</label>
  <select name="college_id">
    @foreach ($colleges as $c)
      <option value="{{ $c->id }}">{{ $c->code }}</option>
    @endforeach
  </select>
  <label>Password (at least 8 characters)</label><input type="password" name="password" required>
  <button>Create account</button>
</form>
@endsection