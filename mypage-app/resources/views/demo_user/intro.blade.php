@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

<main class="app-core">
    <section class="content-wrap bg-white intro-wrap">
        <div class="inner">
            <ul class="intro-slider">
                <li>
                    <div class="thumb"><img src="{{asset('img/intro1.webp')}}" alt=""></div>
                    <h3>ヒューマン・クリエイトでは<br>幅広い職種のお仕事を<br>365日いつでも紹介中♪</h3>
                    <p>自分のライフスタイルに合わせて空いた時間や<br>気が向いたときに、気軽に働けます！</p>
                </li>
                <li>
                    <div class="thumb"><img src="{{asset('img/intro2.webp')}}" alt=""></div>
                    <h3>九州全県・山口フロアの<br>お仕事多数</h3>
                    <p>ヒューマン・クリエイトは北九州・福岡を中心に<br>山口・九州全域の地域に密着した求人が多数！<br>他では見つからない高時給・レアなお仕事が見つかります！</p>
                </li>
                <li>
                    <div class="thumb"><img src="{{asset('img/intro3.webp')}}" alt=""></div>
                    <h3>日払い・週払いOK</h3>
                    <p>給料のお支払い方法は月振込が基本ですが、<br>福利厚生として、週払い・日払いにも対応しています！<br>働いた翌日に給料GETも可能なので、<br>急な出費にも対応できます！</p>
                </li>
                <li class="bg-grad entry">
                    <div class="logo"><img src="{{asset('img/logo.svg')}}" alt=""></div>
                    <p><a href="" target="_blank">利用規約</a>と<a href="" target="_blank">個人情報保護方針</a>に<br>同意の上、登録へ進む。</p>
                    <div class="btn-wrap"><a href="first-entry.html">簡単登録をはじめる</a></div>
                </li>
            </ul>
            <div class="intro-slider-next-btn">
                <button></button>
            </div>
        </div>
    </section>
    <script>
        $(function(){
            const $url = 'https://google.com';
            const $slider = $(".intro-slider");
            const $count = $slider.children("li").length-1;
            console.log($count);
            let $buttonMode = 0;
            if ($slider.hasClass("slick-initialized")) {
                $slider.slick("unslick");
            }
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
            $(window).on("resize", function(){
                $slider.slick("setPosition");
            });

            // $slider.on('afterChange', function(event, slick, currentSlide, nextSlide){
            $slider.on('beforeChange', function(event, slick, currentSlide, nextSlide){
                // console.log("currentSlide::"+currentSlide);
                if($count === nextSlide ) {
                    // $buttonMode = 1;
                    $('.intro-slider-next-btn button').hide();
                } else {
                    $('.intro-slider-next-btn button').show();
                    // $buttonMode = 0;
                }
                // console.log("buttonMode::"+$buttonMode);
            });
            $('.intro-slider-next-btn button').click(function(){
                // console.log($buttonMode);
                // console.log($slider.slick('slickCurrentSlide'));
                if($buttonMode == 0) {
                    $slider.slick('slickNext');
                } else {
                    // console.log('遷移');
                    // location.href=$url;
                }
            });
        });
    </script>

    <div class="container login" style="display: none;">
        <div class="text-center mb-5">
            <h1 class="text-white fw-bold display-4 ls-wide">LOGIN</h1>
        </div>
        <form action="" method="post">
            <div class="mb-3">
                <div class="input-group">
                    <i class="hgi hgi-stroke hgi-passport left"></i>
                    <input type="text"
                            name="userid"
                            autocomplete="username"
                            class="form-control"
                            placeholder="ID"
                            aria-label="ID">
                </div>
            </div>

            <div class="mb-2">
                <div class="input-group">
                    <input type="password"
                            name="password"
                            autocomplete="current-password"
                            class="form-control"
                            placeholder="パスワード">
                </div>
                <div class="text-danger text-center fw-bold mt-2 small">
                    パスワードは必須です
                </div>
            </div>

            <div class="row mt-4 mb-5 text-center text-white small">
                <div class="col-12 mb-2">
                    <div class="form-check d-inline-block">
                        <input class="form-check-input" type="checkbox" id="rememberMe">
                        <label class="form-check-label opacity-75" for="rememberMe">
                            次回から入力を省略
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <a href="#" class="text-white text-decoration-underline opacity-75">パスワードを忘れた方</a>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button class="btn btn-teal btn-lg rounded-pill shadow fw-bold text-white py-3" type="submit">
                    ログイン
                </button>
            </div>

        </form>

        <div class="position-absolute bottom-0 end-0 p-2">
            </div>

        <div class="text-center mt-5 text-white opacity-50 small font-montserrat">
            Copyright © human create. All Rights Reserved.
        </div>

    </div>

</main>

@endsection