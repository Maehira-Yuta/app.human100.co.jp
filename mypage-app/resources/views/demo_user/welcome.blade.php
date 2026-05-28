@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

<main class="app-core">
    <section class="content-wrap bg-grad welcome-wrap">
        <div class="scroll-wrap">
            <div class="content-main">
                <div class="logo"><img src="{{ asset('img/logo.svg') }}" alt="HUMAN CREATE"></div>
                <div class="welcome-content">
                    <div class="inner">
                        <p class="text-center fs-3 t_green">WELCOME!</p>
                        <p class="text-center">お仕事の紹介などするので、下記のボタンをおして、<br>アプリをインストールしてください。</p>

                        <h3 class="text-center fs-6 mt-3 mb-2">iPhone | ホーム画面追加方法</h3>
                        <div class="install-wrap">
                            <div class="install-inner">
                                <div class="item">
                                    <div class="thumb">
                                        <img src="{{ asset('img/install1.webp') }}">
                                    </div>
                                    <div class="text">
                                        画面右下の「…」タップし、一番上の「共有」をタップ
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="thumb">
                                        <img src="{{ asset('img/install1.webp') }}">
                                    </div>
                                    <div class="text">
                                        「その他」をタップ
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="thumb">
                                        <img src="{{ asset('img/install1.webp') }}">
                                    </div>
                                    <div class="text">
                                        「ホーム画面に追加」をタップ
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="thumb">
                                        <img src="{{ asset('img/install1.webp') }}">
                                    </div>
                                    <div class="text">
                                        右上の「追加」をタップ
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h3 class="text-center fs-6 mt-5 mb-3">iOS以外の方</h3>
                        <div class="btn-wrap">
                            <button class="icon-install">アプリをインストールする</button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

@endsection