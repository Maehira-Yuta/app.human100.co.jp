@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

@php
    $hasForeignerIdentification = !empty(session('first_entry.foreigner_identification_photo_path'));
    $buttonText = $hasForeignerIdentification ? '写真を変更' : '写真を選択';
    $fileName = session('first_entry.foreigner_identification_photo_name') ? 'アップロード画像：'.session('first_entry.foreigner_identification_photo_name') : '';

    $selectedTypes = old(
        'foreigner_identification_type',
        session('first_entry.foreigner_identification_type', [])
    );

    if (!is_array($selectedTypes)) {
        $selectedTypes = [$selectedTypes];
    }
@endphp

<main class="app-core">
    <section class="content-wrap bg-white first-entry-wrap">
        <header class="content-header">
            <a href="javascript:history.back();">←</a>
            <h2>本人確認</h2>
            <a></a>
        </header>

        <form method="POST" action="{{ route('first-entry.store', ['step' => 9]) }}" enctype="multipart/form-data">
            @csrf

            <div class="inner">
                <div class="content">

                    <p class="content-label mb-4 text-center">
                        外国籍の方（※特別永住者を除く）のみ<br>
                        ご入力ください。
                    </p>

                    <div class="notification mb-4 text-center">
                        <p>
                            外国籍の方は、在留資格証明書のご提示が必要です。<br>
                            長崎・宮崎オフィスは無人のため、<br>
                            隣県のオフィスへご持参をお願いいたします。
                        </p>
                    </div>

                    <p class="main-label">
                        該当するものにチェックをお願いします。
                    </p>

                    <div class="check-wrap">
                        @foreach(['永住者（就労制限なし）', '日本人の配偶者等（就労制限なし）', '定住者', '家族滞在', '留学', 'その他' ] as $item)
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="foreigner_identification_type[]"
                                    value="{{ $item }}"
                                    id="foreigner_identification_{{ $loop->index }}"
                                    {{ in_array($item, $selectedTypes, true) ? 'checked' : '' }}
                                >
                                <label class="form-check-label" for="foreigner_identification_{{ $loop->index }}">
                                    {{ $item }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    @error('foreigner_identification_type')
                        <p class="text-danger mb-1">{{ $message }}</p>
                    @enderror

                    @error('foreigner_identification_type.*')
                        <p class="text-danger mb-1">{{ $message }}</p>
                    @enderror

                    <div class="input-group d-flex flex-wrap gap-2 mt-4">
                        <input
                            type="text"
                            name="foreigner_identification_other_content"
                            class="form-control flex-1"
                            placeholder="※その他の内容を入力してください"
                            value="{{ old('foreigner_identification_other_content', session('first_entry.foreigner_identification_other_content')) }}"
                        >
                        @error('foreigner_identification_other_content')
                            <p class="text-danger mt-1 w-100">{{ $message }}</p>
                        @enderror
                    </div>

                    <p class="attention-label">
                        ※上記にチェックを付けていただいた方は、<br>
                        最寄りのオフィスにて在留カードの<br>
                        原本提示および写しのご提出をお願いいたします。
                    </p>

                    <p class="content-label">
                        【ご案内と補足】
                    </p>

                    <p>
                        当社では、雇用対策法第28条に基づき、外国籍の方（特別永住者を除く）を雇用する際には、在留資格および在留カードの確認・管理を実施しております。これは、就労制限の有無にかかわらず、すべての外国籍者が対象となる制度です。<br>
                        また、上記にチェックがない場合でも、氏名表記や登録情報等から国籍の確認が困難と判断される際には、ヒアリングを行い、必要に応じて「特別永住者証明書」「住民票（国籍記載あり）」「日本国パスポート」いずれかのご提示をお願いする場合がございます。これは制度上の義務に基づくものであり、差別的な意図は一切ございません。
                    </p>

                    <div class="input-group upload d-flex flex-wrap gap-2">
                        <label class="w-100 d-flex justify-content-between fw-bold mb-1">
                            写真アップロード<span class="required">必須</span>
                        </label>

                        <label for="foreigner_identification" class="photo-upload-box">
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

                            <input type="file" id="foreigner_identification" name="foreigner_identification" accept="image/*" hidden>
                        </label>

                        @error('foreigner_identification')
                            <p class="text-danger w-100 mb-0">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <footer class="content-footer py-3">
                <div class="btn-wrap col">
                    <button type="submit" name="action" value="next">本人確認書類をアップロード</button>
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

            $('#foreigner_identification').on('change', function(){
                var file = this.files && this.files[0] ? this.files[0] : null;
                updatePhotoUi(file ? file.name : '');
            });
        })(jQuery);
    </script>
</main>

@endsection