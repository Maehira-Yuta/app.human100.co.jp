<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>

  {{-- AdminLTE v4 (Bootstrap5) --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc6/dist/css/adminlte.min.css" crossorigin="anonymous">

  {{-- Icons (Font Awesome) --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css" crossorigin="anonymous">

  {{-- Bootstrap 5 --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
</head>

<body class="login-page bg-body-secondary">
<div class="login-box">

  <div class="login-logo">
    <a href="../index2.html"><b>Admin</b>LTE</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body login-card-body">
      <p class="login-box-msg">管理画面にログイン</p>

      @if ($errors->any())
        <div class="alert alert-danger">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf

        <div class="input-group mb-3">
          <input
            type="text"
            name="email"
            class="form-control"
            placeholder="メールアドレス"
            value="{{ old('email') }}"
            required
            autofocus
          >
          <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
        </div>

        <div class="input-group mb-3">
          <input
            type="password"
            name="password"
            class="form-control"
            placeholder="パスワード"
            required
          >
          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
        </div>

        <div class="row align-items-center">
          <div class="col-8">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
              <label class="form-check-label" for="remember">ログインを保持</label>
            </div>
          </div>

          <div class="col-4">
            <button type="submit" class="btn btn-primary w-100">ログイン</button>
          </div>
        </div>
      </form>

    </div>
  </div>
</div>

{{-- Bootstrap 5 --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

{{-- AdminLTE v4 --}}
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc6/dist/js/adminlte.min.js" crossorigin="anonymous"></script>
</body>
</html>
