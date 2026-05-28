@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

    <main class="app-core">
        <section class="content-wrap bg-white first-entry-wrap">
            <header class="content-header">
                <a href="javascript:history.back();">←</a>
                <h2>携帯番号入力</h2>
                <a></a>
            </header>
            <form method="POST" action="{{ route('first-entry.store', ['step' => 4]) }}">
                @csrf

                <div class="inner">
                    <div class="content">
                        <p class="text-center mb-4">登録手続きを行いますので下記項目をご入力ください。</p>

                        <div class="input-group d-flex flex-wrap gap-2">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                お名前<span class="required">必須</span>
                            </label>
                            <input type="text" name="last_name" class="form-control flex-1" placeholder="姓"
                                value="{{ old('last_name', session('first_entry.last_name')) }}">
                            @error('last_name')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror

                            <input type="text" name="first_name" class="form-control flex-1" placeholder="名"
                                value="{{ old('first_name', session('first_entry.first_name')) }}">
                            @error('first_name')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                お名前【フリガナ】<span class="required">必須</span>
                            </label>
                            <input type="text" name="last_name_kana" class="form-control flex-1" placeholder="セイ"
                                value="{{ old('last_name_kana', session('first_entry.last_name_kana')) }}">
                            @error('last_name_kana')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror

                            <input type="text" name="first_name_kana" class="form-control flex-1" placeholder="メイ"
                                value="{{ old('first_name_kana', session('first_entry.first_name_kana')) }}">
                            @error('first_name_kana')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                性別<span class="required">必須</span>
                            </label>
                            <div class="select-wrap">
                                <select name="gender" class="form-control">
                                    <option value="">選択してください</option>
                                    <option value="男性" {{ old('gender', session('first_entry.gender')) === '男性' ? 'selected' : '' }}>男性</option>
                                    <option value="女性" {{ old('gender', session('first_entry.gender')) === '女性' ? 'selected' : '' }}>女性</option>
                                </select>
                            </div>
                            @error('gender')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                生年月日<span class="required">必須</span>
                            </label>
                            <input type="date" name="birthday" class="form-control flex-1"
                                value="{{ old('birthday', session('first_entry.birthday')) }}">
                            @error('birthday')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                血液型<span class="required">必須</span>
                            </label>
                            <div class="select-wrap">
                                <select name="blood_type" class="form-control">
                                    <option value="">選択してください</option>
                                    <option value="A" {{ old('blood_type', session('first_entry.blood_type')) === 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('blood_type', session('first_entry.blood_type')) === 'B' ? 'selected' : '' }}>B</option>
                                    <option value="O" {{ old('blood_type', session('first_entry.blood_type')) === 'O' ? 'selected' : '' }}>O</option>
                                    <option value="AB" {{ old('blood_type', session('first_entry.blood_type')) === 'AB' ? 'selected' : '' }}>AB</option>
                                </select>
                            </div>
                            @error('blood_type')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                所属<span class="required">必須</span>
                            </label>
                            <div class="select-wrap">
                                <select name="belonging" class="form-control">
                                    <option value="">選択してください</option>
                                    <option value="学生" {{ old('belonging', session('first_entry.belonging')) === '学生' ? 'selected' : '' }}>学生</option>
                                    <option value="その他" {{ old('belonging', session('first_entry.belonging')) === 'その他' ? 'selected' : '' }}>その他</option>
                                </select>
                            </div>
                            @error('belonging')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                <span class="notification">※学生を選択した方は学校名を入力してください</span>
                            </label>
                            <input type="text" name="school_name" class="form-control flex-1" placeholder="入力してください"
                                value="{{ old('school_name', session('first_entry.school_name')) }}">
                            @error('school_name')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-group d-flex flex-wrap gap-2 mt-4">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                <span class="notification">※その他を選択した方は入力してください</span>
                            </label>
                            <input type="text" name="other_belonging" class="form-control flex-1" placeholder="入力してください"
                                value="{{ old('other_belonging', session('first_entry.other_belonging')) }}">
                            @error('other_belonging')
                                <p class="text-danger mt-1 w-100">{{ $message }}</p>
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