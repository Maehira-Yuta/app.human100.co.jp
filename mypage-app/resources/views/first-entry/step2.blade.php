@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

    <main class="app-core">
        <section class="content-wrap bg-white first-entry-wrap">
            <header class="content-header">
                <a href="javascript:history.back();">←</a>
                <h2>認証コード入力</h2>
                <a></a>
            </header>
            <form method="POST" action="{{ route('first-entry.store', ['step' => 2]) }}">
                @csrf
                <div class="inner">
                    <div class="content">
                        <h3 class="text-center fs-5 py-3">SMSで認証コードが送られました。</h3>
                        <p class="text-center">認証コードを入力し、送信ボタンを押してください。</p>
                        <div class="py-3">
                            <input
                                type="text"
                                name="sms_code"
                                class="form-control tel"
                                placeholder="認証コード"
                                inputmode="numeric"
                                value="{{ old('sms_code') }}"
                            >

                            @error('sms_code')
                                <p class="text-center text-danger pt-2">{{ $message }}</p>
                            @enderror
                            @if (session('status'))
                                <p class="text-center text-main pt-2">{{ session('status') }}</p>
                            @endif
                            @if (app()->environment('local'))
                                <p class="text-center text-danger pt-2">
                                    開発用コード: {{ session('first_entry.sms_code') }}
                                </p>
                            @endif
                            <p class="text-center py-2"><i class="hgi hgi-stroke hgi-help-circle"></i>SMSが届いていませんか？</p>
                            <p class="text-center"><a href="{{ route('first-entry.resend') }}" class="text-main">認証コードを再送する</a></p>
                        </div>
                    </div>
                </div>
                <footer class="content-footer py-3">
                    <div class="submit-wrap">
                        <input type="submit" value="次へ">
                    </div>
                </footer>
            </form>
            <footer class="menu-wrap-" style="display: none;">
                <a href="" class="active"><img src="img/icon-nav1.svg"><img src="img/icon-nav1-ac.svg" class="ac">検索</a>
                <a href=""><img src="img/icon-nav2.svg"><img src="img/icon-nav2-ac.svg" class="ac">お気に入り</a>
                <a href=""><img src="img/icon-nav3.svg"><img src="img/icon-nav3-ac.svg" class="ac">スケジュール</a>
                <a href="">
                    <img src="img/icon-nav4.svg">
                    <img src="img/icon-nav4-ac.svg" class="ac">
                    メッセージ
                    <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger">
                        99+
                        <span class="visually-hidden">unread messages</span>
                    </span>
                </a>
                <a href=""><img src="img/icon-nav5.svg"><img src="img/icon-nav5-ac.svg" class="ac">Myページ</a>
            </footer>
        </section>
        <script>
            (function($){
                function applyLayoutOffsets(){
                    var $section = $('.first-entry-wrap');
                    if(!$section.length) return;

                    var $header  = $section.find('header.content-header');
                    var $menu    = $section.find('footer.menu-wrap');
                    var $cfooter = $section.find('footer.content-footer');
                    var $content   = $section.find('.content');

                    if(!$content.length) return;

                    var headerH  = $header.length  ? Math.ceil($header.outerHeight(true))  : 0;
                    var menuH    = $menu.length    ? Math.ceil($menu.outerHeight(true))    : 0;

                    // 先に content-footer を menu 分だけ持ち上げる（sticky / fixed どちらでもOK）
                    if($cfooter.length){
                    $cfooter.css('bottom', menuH + 'px');
                    }

                    // content-footer 自身の高さを取得（bottom反映後の見え方に合わせたいのでここで測る）
                    var cfooterH = $cfooter.length ? Math.ceil($cfooter.outerHeight(true)) : 0;

                    // inner の上下余白
                    // 上：header分
                    // 下：menu分 + content-footer分（本文が両方に踏まれない）
                    $content.css({
                    'padding-top': headerH + 'px',
                    //   'margin-bottom': (menuH + cfooterH) + 'px'
                    'padding-bottom': (menuH + cfooterH) + 'px',
                    'min-height': 'calc( 100vh - ' + (menuH + cfooterH) + 'px - 4rem )',
                    });
                }

                $(applyLayoutOffsets);
                $(window).on('pageshow load', applyLayoutOffsets);

                var t=null;
                $(window).on('resize orientationchange', function(){
                    clearTimeout(t);
                    t=setTimeout(applyLayoutOffsets, 50);
                });
            })(jQuery);

        </script>
    </main>

@endsection