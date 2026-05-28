@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

    <main class="app-core">
        <section class="content-wrap bg-white first-entry-wrap">
            <header class="content-header">
                <a href="javascript:history.back();">←</a>
                <h2>本人確認</h2>
                <a></a>
            </header>

            @php
                $hasPhoto = !empty(session('first_entry.photo_path'));
                $buttonText = $hasPhoto ? '写真を変更' : '写真を選択';
                $fileName = session('first_entry.photo_name') ? 'アップロード画像：'.session('first_entry.photo_name') : '';
            @endphp

            <form method="POST" action="{{ route('first-entry.store', ['step' => 5]) }}" enctype="multipart/form-data">
                @csrf

                <div class="inner">
                    <div class="content">
                        <p class="content-label text-center">顔写真登録</p>
                        <p class="text-center mb-4">
                            ヒューマン・クリエイトで働くには本人確認のため、<br>
                            顔写真の登録が必要です。<br>
                            下記注意事項を確認したうえで、<br>
                            顔写真をアップロードしてください。
                        </p>

                        <p class="content-label">＜顔写真撮影時の注意事項＞</p>

                        <ul>
                            <li>
                                ・直近三ヶ月以内に撮影されていること<br>
                                ※撮影時と髪型、髪色など外見が大幅に変わっている場合は不可
                            </li>
                            <li>・一人で映っている写真で、上半身のみが写っていること</li>
                            <li>・正面を向き、帽子やサングラスをつけていないこと</li>
                            <li>・背景はできるだけ一色で、影がなるべくないこと</li>
                            <li>・白黒でなくカラーで撮影されていること</li>
                            <li>・加工等がされていないもの</li>
                        </ul>

                        <div class="input-group upload d-flex flex-wrap gap-2">
                            <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                                写真アップロード<span class="required">必須</span>
                            </label>

                            <label for="photo" class="photo-upload-box">
                                <div class="photo-upload-icon">
                                    <img src="{{ asset('img/upload_icon.png') }}" alt="画像アップロード">
                                </div>

                                <div class="photo-upload-button" id="photoUploadButton">
                                    <img src="{{ asset('img/upload_icon_arrow.png') }}" alt="{{ $buttonText }}">
                                    <span id="photoUploadButtonText">{{ $buttonText }}</span>
                                </div>

                                <p id="photoFileName" class="photo-file-name w-100 mb-0 text-center">
                                    {{ $fileName }}
                                </p>

                                <input type="file" id="photo" name="photo" accept="image/*" hidden>
                            </label>

                            @error('photo')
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
                        'min-height': 'calc(100vh - ' + (menuH + cfooterH) + 'px - 4rem)',
                    });
                }

                function updatePhotoUi(fileName){
                    if(fileName){
                        $('#photoFileName').text(fileName);
                        $('#photoUploadButtonText').text('写真を変更');
                        $('#photoUploadButton img').attr('alt', '写真を変更');
                    } else {
                        $('#photoFileName').text('未選択');
                        $('#photoUploadButtonText').text('写真を選択');
                        $('#photoUploadButton img').attr('alt', '写真を選択');
                    }
                }

                $(applyLayoutOffsets);
                $(window).on('pageshow load', applyLayoutOffsets);

                var t = null;
                $(window).on('resize orientationchange', function(){
                    clearTimeout(t);
                    t = setTimeout(applyLayoutOffsets, 50);
                });

                $('#photo').on('change', function(){
                    var file = this.files && this.files[0] ? this.files[0] : null;
                    updatePhotoUi(file ? file.name : '');
                });
            })(jQuery);
        </script>
    </main>

@endsection