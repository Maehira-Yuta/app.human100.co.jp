@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

    @php
        $photoPath = session('first_entry.foreigner_identification_photo_path');
        $photoUrl = $photoPath ? Storage::url($photoPath) : '';
    @endphp

    <main class="app-core">
        <section class="content-wrap bg-white first-entry-wrap">
            <header class="content-header">
                <a href="javascript:history.back();">←</a>
                <h2>本人確認</h2>
                <a></a>
            </header>

            <form method="POST" action="{{ route('first-entry.store', ['step' => 10]) }}">
                @csrf

                <div class="inner">
                    <div class="content">

                        <div class="confirm-image-wrap">
                            @if($photoUrl)
                                <img src="{{ $photoUrl }}" alt="アップロード済みの本人確認書類">
                            @else
                                <p class="text-danger mb-0">画像が見つかりません。もう一度アップロードしてください。</p>
                            @endif
                        </div>

                        <p class="main-label">下記項目を確認しチェックを入れてください</p>

                        <div class="confirm-check-wrap">
                            <div class="form-group">
                                <input type="checkbox" name="foreigner_identification_photo_check_clear" id="foreigner_identification_photo_check_clear" value="1" {{ old('foreigner_identification_photo_check_clear') ? 'checked' : '' }}>
                                <label for="identification_photo_check_clear">写真が鮮明に映っている</label>
                            </div>

                            <div class="form-group">
                                <input type="checkbox" name="foreigner_identification_photo_check_no_edit" id="foreigner_identification_photo_check_no_edit" value="1" {{ old('foreigner_identification_photo_check_no_edit') ? 'checked' : '' }}>
                                <label for="identification_photo_check_no_edit">手ブレ、光反射していない写真である</label>
                            </div>
                        </div>

                        @error('foreigner_identification_photo_check_clear')
                            <p class="text-danger mb-1">{{ $message }}</p>
                        @enderror

                        @error('foreigner_identification_photo_check_no_edit')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror

                    </div>
                </div>

                <footer class="content-footer py-3">
                    <div class="btn-wrap col">
                        <button type="submit" class="back" name="action" value="reupload">再アップロード</button>
                        <button type="submit" name="action" value="next">次へ</button>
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
                    var $content = $section.find('.content');

                    if(!$content.length) return;

                    var headerH  = $header.length ? Math.ceil($header.outerHeight(true)) : 0;
                    var menuH    = $menu.length ? Math.ceil($menu.outerHeight(true)) : 0;

                    if($cfooter.length){
                        $cfooter.css('bottom', menuH + 'px');
                    }

                    var cfooterH = $cfooter.length ? Math.ceil($cfooter.outerHeight(true)) : 0;

                    $content.css({
                        'padding-top': headerH + 'px',
                        'padding-bottom': (menuH + cfooterH + 26) + 'px',
                        'min-height': 'calc( 100vh - ' + (menuH + cfooterH) + 'px - 4rem )',
                    });
                }

                $(applyLayoutOffsets);
                $(window).on('pageshow load', applyLayoutOffsets);

                var t = null;
                $(window).on('resize orientationchange', function(){
                    clearTimeout(t);
                    t = setTimeout(applyLayoutOffsets, 50);
                });
            })(jQuery);
        </script>
    </main>

@endsection