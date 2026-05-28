@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

        <main class="app-core">
            <section class="content-wrap bg-white demo-mypage-wrap">
                <header class="content-header">
                    @include('layouts.parts.mypage_jobsearch_header')
                </header>
                <div class="scroll-wrap">
                    <div class="content-main">
                        <div class="inner">
                            <div class="banner-area">
                                <ul class="demo-mypage-slider">
                                    <li><a href=""><img src="{{ asset('img/mypage_banner_01.png') }}" alt=""></a></li>
                                    <li><a href=""><img src="{{ asset('img/mypage_banner_01.png') }}" alt=""></a></li>
                                    <li><a href=""><img src="{{ asset('img/mypage_banner_01.png') }}" alt=""></a></li>
                                </ul>
                            </div>
                            <script>
                                $(function() {
                                    const $slider = $(".mypage-slider");
                                    $slider.slick({
                                        dots: true,
                                        arrows:false,
                                        infinite: false,
                                        speed: 500,
                                        slidesToScroll: 1,
                                        slidesToShow: 1,
                                        autoplay: false,
                                        pauseOnHover: false,
                                        adaptiveHeight: false,
                                    });
                                });
                            </script>

                            <div class="job-list-wrap">
                                <div class="date d-flex justify-content-between align-items-center mb-3">
                                    <p>2026年1月9日</p>
                                    <label class="toggle">
                                        この日の新しい仕事の通知
                                        <input type="checkbox" class="toggle__input" />
                                        <span class="toggle__btn" aria-hidden="true">
                                            <span class="toggle__text toggle__text--off">OFF</span>
                                            <span class="toggle__text toggle__text--on">ON</span>
                                        </span>
                                    </label>
                                </div>
                                <ul class="d-flex flex-wrap gap-2">
                                    <li>
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""><span class="job-label">即確定</span></div>
                                        <h2 class="my-2">〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                        <p class="sub-info_01 mb-2">
                                            <span class="time d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00
                                            </span>
                                            <span class="place d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-map-pinpoint-01 me-1"></i>
                                                福岡市
                                            </span>
                                        </p>
                                        <p class="sub-info_02 d-flex justify-content-between align-items-center pb-3">
                                            <span class="type">派遣</span>
                                            <span class="price">￥1,500</span>
                                        </p>
                                    </li>
                                    <li>
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""><span class="job-label pink">選考有</span></div>
                                        <h2 class="my-2">〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                        <p class="sub-info_01 mb-2">
                                            <span class="time d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00
                                            </span>
                                            <span class="place d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-map-pinpoint-01 me-1"></i>
                                                福岡市
                                            </span>
                                        </p>
                                        <p class="sub-info_02 d-flex justify-content-between align-items-center pb-3">
                                            <span class="type">派遣</span>
                                            <span class="price">￥1,500</span>
                                        </p>
                                    </li>
                                    <li>
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""><span class="job-label pink">選考有</span></div>
                                        <h2 class="my-2">〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                        <p class="sub-info_01 mb-2">
                                            <span class="time d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00
                                            </span>
                                            <span class="place d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-map-pinpoint-01 me-1"></i>
                                                福岡市
                                            </span>
                                        </p>
                                        <p class="sub-info_02 d-flex justify-content-between align-items-center pb-3">
                                            <span class="type">派遣</span>
                                            <span class="price">￥1,500</span>
                                        </p>
                                    </li>
                                    <li>
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""><span class="job-label">即確定</span></div>
                                        <h2 class="my-2">〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                        <p class="sub-info_01 mb-2">
                                            <span class="time d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00
                                            </span>
                                            <span class="place d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-map-pinpoint-01 me-1"></i>
                                                福岡市
                                            </span>
                                        </p>
                                        <p class="sub-info_02 d-flex justify-content-between align-items-center pb-3">
                                            <span class="type">派遣</span>
                                            <span class="price">￥1,500</span>
                                        </p>
                                    </li>
                                    <li>
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""><span class="job-label">即確定</span></div>
                                        <h2 class="my-2">〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                        <p class="sub-info_01 mb-2">
                                            <span class="time d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00
                                            </span>
                                            <span class="place d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-map-pinpoint-01 me-1"></i>
                                                福岡市
                                            </span>
                                        </p>
                                        <p class="sub-info_02 d-flex justify-content-between align-items-center pb-3">
                                            <span class="type">派遣</span>
                                            <span class="price">￥1,500</span>
                                        </p>
                                    </li>
                                    <li>
                                        <div class="thumb"><img src="{{ asset('img/job_01.png') }}" alt=""><span class="job-label pink">選考有</span></div>
                                        <h2 class="my-2">〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                        <p class="sub-info_01 mb-2">
                                            <span class="time d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                12:00~15:00
                                            </span>
                                            <span class="place d-flex align-items-center">
                                                <i class="hgi hgi-stroke hgi-map-pinpoint-01 me-1"></i>
                                                福岡市
                                            </span>
                                        </p>
                                        <p class="sub-info_02 d-flex justify-content-between align-items-center pb-3">
                                            <span class="type">派遣</span>
                                            <span class="price">￥1,500</span>
                                        </p>
                                    </li>
                                </ul>
                            </div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">ログアウト</button>
                            </form>
                        </div>

                    </div>
                </div>
                @include('layouts.parts.footer_menu')
            </section>

            @include('layouts.parts.footer_adjust_script')
        </main>

@endsection