@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

@php
    $hasLicense = !empty(session('first_entry.license_photo_path'));
    $buttonText = $hasLicense ? '写真を変更' : '写真を選択';
    $fileName = session('first_entry.license_photo_name') ? 'アップロード画像：'.session('first_entry.license_photo_name') : '';
@endphp

    <main class="app-core">
        <section class="content-wrap bg-white first-entry-wrap">
            <header class="content-header">
                <a href="javascript:history.back();">←</a>
                <h2>携帯番号入力</h2>
                <a></a>
            </header>
            <form method="POST" action="{{ route('first-entry.store', ['step' => 11]) }}">
                @csrf

                <div class="inner">
                    <div class="content">
                        <p class="text-center mb-4">登録手続きを行いますので下記項目をご入力ください。</p>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                普通自動車免許<span class="required">必須</span>
                            </label>
                            <div class="select-wrap">
                                <select name="car_license" class="form-control">
                                    <option value="">選択してください</option>
                                    <option value="サンプル１" {{ old('car_license', session('first_entry.car_license')) === 'サンプル１' ? 'selected' : '' }}>サンプル１</option>
                                    <option value="サンプル２" {{ old('car_license', session('first_entry.car_license')) === 'サンプル２' ? 'selected' : '' }}>サンプル２</option>
                                    <option value="サンプル３" {{ old('car_license', session('first_entry.car_license')) === 'サンプル３' ? 'selected' : '' }}>サンプル３</option>
                                </select>
                            </div>
                            @error('blood_type')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-2">
                            <input type="text" name="license_update_date" class="form-control flex-1" placeholder="次回更新日を入力してください"
                                value="{{ old('license_update_date', session('first_entry.license_update_date')) }}">
                            @error('license_update_date')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                その他運転免許<span class="required">必須</span>
                            </label>
                            <div class="select-wrap">
                                <select name="other_car_license" class="form-control">
                                    <option value="">選択してください</option>
                                    <option value="サンプル１" {{ old('other_car_license', session('first_entry.other_car_license')) === 'サンプル１' ? 'selected' : '' }}>サンプル１</option>
                                    <option value="サンプル２" {{ old('other_car_license', session('first_entry.other_car_license')) === 'サンプル２' ? 'selected' : '' }}>サンプル２</option>
                                    <option value="サンプル３" {{ old('other_car_license', session('first_entry.other_car_license')) === 'サンプル３' ? 'selected' : '' }}>サンプル３</option>
                                </select>
                            </div>
                            @error('other_car_license')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                その他保有資格<span class="required">必須</span>
                            </label>
                            <div class="select-wrap">
                                <select name="other_license" class="form-control">
                                    <option value="">選択してください</option>
                                    <option value="サンプル１" {{ old('other_license', session('first_entry.other_license')) === 'サンプル１' ? 'selected' : '' }}>サンプル１</option>
                                    <option value="サンプル２" {{ old('other_license', session('first_entry.other_license')) === 'サンプル２' ? 'selected' : '' }}>サンプル２</option>
                                    <option value="サンプル３" {{ old('other_license', session('first_entry.other_license')) === 'サンプル３' ? 'selected' : '' }}>サンプル３</option>
                                </select>
                            </div>
                            @error('other_license')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                語学力<span class="required">必須</span>
                            </label>
                            <div class="select-wrap">
                                <select name="language_skills" class="form-control">
                                    <option value="">選択してください</option>
                                    <option value="サンプル１" {{ old('language_skills', session('first_entry.language_skills')) === 'サンプル１' ? 'selected' : '' }}>サンプル１</option>
                                    <option value="サンプル２" {{ old('language_skills', session('first_entry.language_skills')) === 'サンプル２' ? 'selected' : '' }}>サンプル２</option>
                                    <option value="サンプル３" {{ old('language_skills', session('first_entry.language_skills')) === 'サンプル３' ? 'selected' : '' }}>サンプル３</option>
                                </select>
                            </div>
                            @error('language_skills')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- 画像アップロード -->
                        <div class="input-group upload d-flex flex-wrap gap-2">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                写真アップロード<span class="required">必須</span>
                            </label>

                            <label for="identification" class="photo-upload-box">
                                <div class="photo-upload-icon">
                                    <img src="{{ asset('img/upload_icon.png') }}" alt="">
                                </div>

                                <div class="photo-upload-button" id="photoUploadButton">
                                    <img src="{{ asset('img/upload_icon_arrow.png') }}" alt="">
                                    <span id="photoUploadButtonText">{{ $buttonText }}</span>
                                </div>

                                <p id="photoFileName" class="photo-file-name w-100 text-center mb-0">
                                    {{ $fileName }}
                                </p>

                                <input type="file" id="license" name="license" accept="image/*" hidden>
                            </label>

                            @error('license')
                                <p class="text-danger w-100 mb-0">{{ $message }}</p>
                            @enderror
                        </div>
                        
                    </div>
                </div>

                <footer class="content-footer py-3">
                    <div class="btn-wrap">
                        <button type="submit">次へ</button>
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
                    'padding-bottom': (menuH + cfooterH + 26) + 'px',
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