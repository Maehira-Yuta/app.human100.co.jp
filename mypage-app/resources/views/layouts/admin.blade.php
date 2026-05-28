<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @vite(['resources/js/app.js'])
  <title>@yield('title', 'Admin')</title>

  @vite(['resources/css/scss/admin.scss', 'resources/js/admin.js'])
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<svg xmlns="http://www.w3.org/2000/svg" style="display:none;">
  <symbol id="icon_clip" viewBox="0 0 24 24">
    <path d="M16.5 6.5l-7.8 7.8a3 3 0 104.2 4.2l8.2-8.2a5 5 0 00-7.1-7.1L5.8 11.4a7 7 0 109.9 9.9l6.3-6.3a1 1 0 10-1.4-1.4l-6.3 6.3a5 5 0 11-7.1-7.1l8.2-8.2a3 3 0 114.2 4.2l-8.2 8.2a1 1 0 01-1.4-1.4l7.8-7.8a1 1 0 10-1.4-1.4z"/>
  </symbol>
</svg>

<div class="app-wrapper">

  {{-- Header --}}
  <nav class="app-header navbar navbar-expand bg-dark" data-bs-theme="dark">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
            <i class="fa-solid fa-bars"></i>
          </a>
        </li>
        <li class="nav-item d-none d-md-block">
          <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-secondary" type="submit">Logout</button>
          </form>
        </li>
      </ul>
    </div>
  </nav>

  {{-- Sidebar --}}
  <aside class="app-sidebar bg-dark" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="{{ route('admin.dashboard') }}" class="brand-link">
        <span class="brand-text fw-light">{{ config('app.name', 'Admin') }}</span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" role="menu">
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
              <i class="nav-icon fa-solid fa-gauge"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="" class="nav-link">
              <i class="nav-icon fa-solid fa-users"></i>
              <p>点呼</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="" class="nav-link">
              <i class="nav-icon fa-solid fa-users"></i>
              <p>CMS</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.message.index') }}" class="nav-link">
              <i class="nav-icon fa-solid fa-users"></i>
              <p>チャット</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="" class="nav-link">
              <i class="nav-icon fa-solid fa-users"></i>
              <p>通知</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="" class="nav-link">
              <i class="nav-icon fa-solid fa-users"></i>
              <p>運用メンバー</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  {{-- Main --}}
  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6">
            <h3 class="mb-0">@yield('page_title', 'Dashboard')</h3>
          </div>
        </div>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </div>
  </main>

  <footer class="app-footer">
    <strong>&copy; {{ date('Y') }} {{ config('app.name', 'Admin') }}</strong>
  </footer>

</div>

@stack('scripts')
</body>
</html>
