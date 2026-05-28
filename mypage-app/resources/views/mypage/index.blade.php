@extends('layouts.demo_user')

@section('title', 'mypage')

@section('content')

{{-- <pre>
    @dump(Auth::user())
</pre> --}}

    <main class="app-core">
        <section class="content-wrap bg-white mypage-wrap">
            <header class="content-header">
                <a href="javascript:history.back();">←</a>
                <h2>Myページ</h2>
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit">ログアウト</button>
                </form>
            </header>
            <div class="inner">
                <div class="content">
                    <div class="staff-info">
                        <div class="staff">
                            <div class="thumb">
                                <img src="{{ asset('img/staff_thumb.png') }}" alt="">
                            </div>
                            <div class="name">
                                <p>
                                    山田　太郎
                                    <span>スタッフコード：012345</span>
                                </p>
                            </div>
                            <div class="other">
                                <p>
                                    ペナルティ<br>
                                    ポイント<br>
                                    <span class="num">5</span><span>P</span>
                                </p>
                                <p>
                                    過去の利用<br>
                                    停止回数<br>
                                    <span class="num">1</span><span>回</span>
                                </p>
                            </div>
                        </div>
                        <div class="schedule">
                            <a href="">
                                2026年2月の勤務予定
                            </a>
                            <ul>
                                <li>
                                    勤務予定<br>
                                    <span class="num">5</span><span>件</span>
                                </li>
                                <li>
                                    応募中<br>
                                    <span class="num">3</span><span>件</span>
                                </li>
                                <li>
                                    勤務完了<br>
                                    <span class="num">10</span><span>件</span>
                                </li>
                            </ul>
                        </div>
                        <div class="salary">
                            <a href="">
                                2026年2月の給与総額<br>
                                <span class="num">110,000</span><span>円</span>
                            </a>
                        </div>
                        <div class="menu">
                            <ul>
                                <li><a href=""><img src="{{ asset('img/icon_mypage_menu_01.svg') }}" alt="給与明細">給与明細</a></li>
                                <li><a href=""><img src="{{ asset('img/icon_mypage_menu_02.svg') }}" alt="スタッフマニュアル">スタッフマニュアル</a></li>
                                <li><a href=""><img src="{{ asset('img/icon_mypage_menu_03.svg') }}" alt="資格・免許登録">資格・免許登録</a></li>
                                <li><a href=""><img src="{{ asset('img/icon_mypage_menu_04.svg') }}" alt="プロフィール設定">プロフィール設定</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="support">
                        <p>サポート</p>
                        <ul>
                            <li><a href="">給与制度</a></li>
                            <li><a href="">源泉徴収票</a></li>
                            <li><a href="">扶養控除等（異動）申告書</a></li>
                            <li><a href="">年末調整</a></li>
                            <li><a href="">各種証明書の発行</a></li>
                            <li><a href="">障害者雇用情報把握に関する協力のお願い</a></li>
                            <li><a href="">ご意見・ご要望</a></li>
                        </ul>
                        <p>通知設定</p>
                        <ul>
                            <li><a href="">プッシュ通知設定</a></li>
                            <li><a href="">お知らせメール設定</a></li>
                        </ul>
                        <p>その他</p>
                        <ul>
                            <li><a href="">よくある質問</a></li>
                            <li><a href="">アプリの不具合を報告</a></li>
                            <li><a href="">プライバシーポリシー</a></li>
                            <li><a href="">利用規約</a></li>
                            <li><a href="">登録解除申請</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            @include('layouts.parts.footer_menu')
        </section>
        <script>
            (function($){
                function applyLayoutOffsets(){
                    var $section = $('.mypage-wrap');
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