@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

    <main class="app-core">
        <section class="content-wrap bg-white first-entry-wrap">
            <header class="content-header">
                <a href="javascript:history.back();">←</a>
                <h2>勤務エリア選択</h2>
                <a></a>
            </header>
            <form method="POST" action="{{ route('first-entry.store', ['step' => 3]) }}">
                @csrf

                <div class="inner">
                    <div class="content">
                        <div class="select-wrap">
                            <select name="work_area" id="" class="form-control">
                                <option value="福岡">福岡</option>
                                <option value="大分">大分</option>
                                <option value="佐賀">佐賀</option>
                                <option value="長崎">長崎</option>
                                <option value="熊本">熊本</option>
                                <option value="宮崎">宮崎</option>
                                <option value="鹿児島">鹿児島</option>
                                <option value="山口">山口</option>
                            </select>
                        </div>
                        <p class="text-center mt-2">※勤務希望エリアはあとから追加、変更が可能です。</p>
                        <div class="text-center row justify-content-center my-2">
                            <img src="{{ asset('img/first_entry_map_oita.webp') }}" alt="大分県" class="col-6">
                        </div>
                        <div>
                            <p class="fw-bold">【最寄りのオフィス】</p>
                            <p class="pt-2">
                                ヒューマン・クリエイト　北九州本社<br>
                                〒803-0812 北九州市小倉北区室町2丁目10-4<br>
                                TEL:050-0000-0000
                            </p>
                            <p class="mt-2">お電話でもお仕事紹介をさせていただく場合がございますので、電話番号の登録をお願いいたします。</p>
                        </div>
                    </div>
                </div>
                <footer class="content-footer py-3">
                    <div class="btn-wrap"><button type="submit">次へ</button></div>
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