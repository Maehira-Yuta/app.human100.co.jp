@extends('layouts.demo_user')

@section('title', 'login')

@section('content')

<main class="app-core">
    <section class="content-wrap login-wrap">
        <div class="container login">
            <div class="text-center mb-5">
                <h1 class="text-white fw-bold display-4 ls-wide">LOGIN</h1>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="post">
                @csrf

                <div class="mb-3">
                    <div class="input-group">
                        <i class="hgi hgi-stroke hgi-passport left"></i>
                        <input
                            type="text"
                            name="userid"
                            value="{{ old('userid') }}"
                            autocomplete="username"
                            class="form-control"
                            placeholder="ID"
                            aria-label="ID"
                            required
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <div class="input-group">
                        <i class="hgi hgi-stroke hgi-passport left"></i>
                        <input
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            class="form-control"
                            placeholder="パスワード"
                            required
                        >
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-teal btn-lg rounded-pill shadow fw-bold text-white py-3" type="submit">
                        ログイン
                    </button>
                </div>
            </form>

        </div>
    </section>
</main>

@endsection