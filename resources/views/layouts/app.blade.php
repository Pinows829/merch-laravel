<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') | CTUKolek!</title>
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
  @stack('css')
</head>
<body>
<header class="bar"><div class="wrap bar-in">
  @hasSection('back')<a class="back-link" href="@yield('back')">‹ Back</a>@endif
  <a class="brand" href="{{ url('/') }}">CTUKolek!</a>
  <span class="bar-page-title">@yield('title')</span>
  <nav>
    @auth
      @if (auth()->user()->role == 'student')
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('orders') }}">My orders</a>
        <a href="{{ route('cart') }}">Cart ({{ array_sum(session('cart', [])) }})</a>
      @else
          <a href="{{ route('admin.dashboard') }}">Dashboard</a>
          <a href="{{ route('admin.inventory') }}">Inventory</a>
          <a href="{{ route('admin.orders') }}">Orders</a>
          <a href="{{ route('admin.reports') }}">Reports</a>
          @if (auth()->user()->role == 'system_admin')
          <a href="{{ route('admin.colleges') }}">Colleges</a>
          <a href="{{ route('admin.users') }}">Users</a>
          @endif   
      @endif
      <form method="post" action="{{ route('logout') }}">@csrf<button>Log out</button></form>
    @endauth
  </nav>
</div></header>
<main class="wrap {{ auth()->check() && auth()->user()->role !== 'student' ? 'admin-shell' : '' }}">
  @yield('content')
</main>
</body>
</html>
