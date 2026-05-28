@extends('layouts.demo_user')

@section('title', 'schedule')

@section('content')

    <main class="app-core">
        <section class="content-wrap bg-white schedule-wrap">
            <header class="content-header flex-wrap">
                @include('layouts.parts.schedule_tab_header')
            </header>
            <div class="scroll-wrap">
                <div class="content-main">
                    <div class="inner pt-0">
                        <div class="schedule-content">
                            <div class="schedule-list-wrap">
                                <div class="date">2月13日（金）</div>
                                <ul class="schedule-list">
                                    <li class="card">
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""></div>
                                        <div class="detail">
                                            <p class="msg">出発報告をしてください</p>
                                            <h2>〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                            <span>
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00(休憩60分)
                                            </span>
                                            <p>￥6,500</p>
                                        </div>
                                    </li>
                                    <li class="card">
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""></div>
                                        <div class="detail">
                                            <p class="msg">出発報告をしてください</p>
                                            <h2>〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                            <span>
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00(休憩60分)
                                            </span>
                                            <p>￥6,500</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="schedule-list-wrap">
                                <div class="date">2月13日（金）</div>
                                <ul class="schedule-list">
                                    <li class="card">
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""></div>
                                        <div class="detail">
                                            <p class="msg">出発報告をしてください</p>
                                            <h2>〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                            <span>
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00(休憩60分)
                                            </span>
                                            <p>￥6,500</p>
                                        </div>
                                    </li>
                                    <li class="card">
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""></div>
                                        <div class="detail">
                                            <p class="msg">出発報告をしてください</p>
                                            <h2>〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                            <span>
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00(休憩60分)
                                            </span>
                                            <p>￥6,500</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('layouts.parts.footer_menu')
        </section>

        @include('layouts.parts.footer_adjust_script')
        <script>
            (function($){
                function applyLayoutOffsets(){
                    var $section = $('.schedule-wrap');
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