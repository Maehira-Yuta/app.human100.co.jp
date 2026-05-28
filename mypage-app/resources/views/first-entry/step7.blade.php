@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

@php
    $hasIdentification = !empty(session('first_entry.identification_photo_path'));
    $buttonText = $hasIdentification ? '写真を変更' : '写真を選択';
    $fileName = session('first_entry.identification_photo_name') ? 'アップロード画像：'.session('first_entry.identification_photo_name') : '';
@endphp

<main class="app-core">
    <section class="content-wrap bg-white first-entry-wrap">
        <header class="content-header">
            <a href="javascript:history.back();">←</a>
            <h2>本人確認</h2>
            <a></a>
        </header>

        <form method="POST" action="{{ route('first-entry.store', ['step' => 7]) }}" enctype="multipart/form-data">
            @csrf

            <div class="inner">
                <div class="content">

                    <p class="text-center mb-3">
                        続けて、本人確認書類の登録が必要です。<br>
                        本人確認方法をお選びください。
                    </p>

                    <p class="content-label small mb-4">
                        ※普通自動車免許をお持ちの方は運転免許証を選択してください。<br>
                        ※その他を選択した場合、登録できない場合があります。
                    </p>

                    <!-- ラジオ -->
                    <div class="radio-wrap">

                        @foreach(['運転免許証','学生証','保険証','マイナンバーカード','パスポート','その他'] as $item)
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="identification_type"
                                    value="{{ $item }}"
                                    id="identification_{{ $loop->index }}"
                                    {{ old('identification_type', session('first_entry.identification_type')) === $item ? 'checked' : '' }}
                                >
                                <label class="form-check-label" for="identification_{{ $loop->index }}">
                                    {{ $item }}
                                </label>
                            </div>
                        @endforeach

                    </div>

                    @error('identification_type')
                        <p class="text-danger mb-3">{{ $message }}</p>
                    @enderror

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

                            <input type="file" id="identification" name="identification" accept="image/*" hidden>
                        </label>

                        @error('identification')
                            <p class="text-danger w-100 mb-0">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <footer class="content-footer py-3">
                <div class="btn-wrap col">
                    <button type="submit" name="action" value="reupload" class="back">再アップロード</button>
                    <button type="submit" name="action" value="next">次へ</button>
                </div>
            </footer>

        </form>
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

            $('#identification').on('change', function(){
                var file = this.files && this.files[0] ? this.files[0] : null;
                updatePhotoUi(file ? file.name : '');
            });
        })(jQuery);
    </script>

</main>

@endsection