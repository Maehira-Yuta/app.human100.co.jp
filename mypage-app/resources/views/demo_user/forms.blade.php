@extends('layouts.demo_user')

@section('title', 'demo forms')

@section('content')

    <main class="app-core">
        <section class="content-wrap bg-white first-entry-wrap">
            <header class="content-header">
                <a href="javascript:history.back();">←</a>
                <h2>個人情報入力</h2>
                <a></a>
            </header>
            <div class="scroll-wrap">
                <form>
                    <div class="content-main">
                        <div class="inner">
                            <p class="text-center t_green">該当するものにチェックをお願いします。</p>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <label><span class="req"></span></label>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" name="国籍[]" type="checkbox" value="永住者（就労制限なし）" id="国籍1">
                                        <label class="form-check-label" for="国籍1">
                                            永住者（就労制限なし）
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" name="国籍[]" type="checkbox" value="日本人の配偶者等（就労制限なし）" id="国籍2">
                                        <label class="form-check-label" for="国籍2">
                                            日本人の配偶者等（就労制限なし）
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" name="国籍[]" type="checkbox" value="その他" id="国籍3">
                                        <label class="form-check-label" for="国籍3">
                                            その他
                                        </label>
                                    </div>
                                </div>
                            </div>


                            <p class="text-center t_green">該当するものにチェックをお願いします。</p>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <label><span class="req"></span></label>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" name="身分証明書[]" type="radio" value="保険証" id="身分証明書1">
                                        <label class="form-check-label" for="身分証明書1">
                                            保険証
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" name="身分証明書[]" type="radio" value="マイナンバーカード" id="身分証明書2">
                                        <label class="form-check-label" for="身分証明書2">
                                            マイナンバーカード
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" name="身分証明書[]" type="radio" value="パスポート" id="身分証明書3">
                                        <label class="form-check-label" for="身分証明書3">
                                            パスポート
                                        </label>
                                    </div>
                                </div>
                            </div>


                            <div class="row mb-3">
                                <div class="col-12">
                                    <label>生年月日<small>※16歳未満の方はご登録できません。</small><span class="req"></span></label>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="birthday" class="form-control" placeholder="生年月日">
                                </div>
                            </div>
                            <script>
                                $(function(){
                                    flatpickr($("input[name=birthday]"), {
                                        locale: "ja"
                                    });
                                });
                            </script>

                            <div class="row mb-3">
                                <div class="col-12">
                                    <label>写真アップロード<span class="req"></span></label>
                                </div>
                                <div class="col-12">
                                    <div class="image-select">
                                        <div class="icon-file-select"><img src="img/icon-file-select2.svg" alt=""></div>
                                        <img class="thumb">
                                        <input type="file" accept="image/*">
                                        <button>写真を選択</button>
                                    </div>
                                </div>
                            </div>
                            <script>
                                $(function () {

                                    $('.image-select').each(function () {
                                        const $wrap		= $(this);
                                        const $thumb	= $wrap.find('img.thumb');
                                        const $btn		= $wrap.find('button');
                                        const $icon		= $wrap.find('.icon-file-select');

                                        // ×ボタン（無ければ注入）
                                        let $clear = $wrap.find('.thumb-clear');
                                        if (!$clear.length) {
                                            $clear = $('<button type="button" class="thumb-clear" aria-label="削除">×</button>');
                                            $thumb.after($clear);
                                        }

                                        let lastObjectUrl = null;

                                        function revokeThumbUrl() {
                                            if (lastObjectUrl) {
                                                try { URL.revokeObjectURL(lastObjectUrl); } catch (e) {}
                                                lastObjectUrl = null;
                                            }
                                        }

                                        function setHasImage(has) {
                                            if (has) {
                                                $thumb.show().css({'display':'block'});
                                                $clear.show();
                                                $icon.hide();
                                                $btn.hide();	// サムネ中はボタン消す
                                            } else {
                                                revokeThumbUrl();
                                                $thumb.attr('src', '').hide();
                                                $clear.hide();
                                                $icon.show();
                                                $btn.show();
                                            }
                                        }

                                        // 初期
                                        setHasImage(false);

                                        // 完全新規inputを生成して差し替える
                                        function rebuildInput() {
                                            const $old = $wrap.find('input[type="file"]');

                                            const accept	= $old.attr('accept');
                                            const multiple	= $old.prop('multiple');
                                            const capture	= $old.attr('capture');
                                            const name		= $old.attr('name');

                                            const $neo = $('<input type="file">');
                                            if (accept)		$neo.attr('accept', accept);
                                            if (capture)	$neo.attr('capture', capture);
                                            if (name)		$neo.attr('name', name);
                                            if (multiple)	$neo.prop('multiple', true);

                                            $old.replaceWith($neo);
                                            return $neo;
                                        }

                                        // pickerを開く
                                        function openPickerFresh() {
                                            const $neo = rebuildInput();

                                            requestAnimationFrame(function () {
                                                $neo.trigger('click');
                                            });
                                        }

                                        // ボタンで選択
                                        $btn.on('click', function (e) {
                                            e.preventDefault();
                                            openPickerFresh();
                                        });

                                        // サムネクリックでも再選択
                                        $thumb.on('click', function (e) {
                                            e.preventDefault();
                                            openPickerFresh();
                                        });

                                        $wrap.on('change', 'input[type="file"]', function () {
                                            const file = this.files && this.files[0];

                                            if (!file) {
                                                setHasImage(false);
                                                return;
                                            }

                                            if (!/^image\//.test(file.type)) {
                                                setHasImage(false);
                                                return;
                                            }

                                            revokeThumbUrl();
                                            lastObjectUrl = URL.createObjectURL(file);

                                            $thumb.attr('src', lastObjectUrl);
                                            setHasImage(true);
                                        });

                                        // ×で削除（選択解除）
                                        $clear.on('click', function (e) {
                                            e.preventDefault();
                                            setHasImage(false);
                                            rebuildInput();
                                        });

                                    });

                                });
                            </script>

                            <p class="text-center t_green py-3">下記項目を確認しチェックを入れてください</p>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <div class="form-check plane">
                                        <input class="form-check-input" name="画像チェック[]" type="checkbox" value="写真が鮮明に写っている" id="画像チェック1">
                                        <label class="form-check-label" for="画像チェック1">
                                            写真が鮮明に写っている
                                        </label>
                                    </div>
                                    <div class="form-check plane">
                                        <input class="form-check-input" name="画像チェック[]" type="checkbox" value="手ブレ、光反射していない写真である" id="画像チェック2">
                                        <label class="form-check-label" for="画像チェック2">
                                            手ブレ、光反射していない写真である
                                        </label>
                                    </div>
                                </div>
                            </div>


                            <hr class="my-3">
                            
                            <p class="fs-5 lh-sm">
                                ③世帯での年収が500万円以上ありますか？また、あなたは主たる生計者ではありませんか？
                            </p>
                            <p class="mt-2 lh-sm">
                                <small>
                                    ※世帯とは…住居及び生計を共にしている人の集まりのこと。<br>
                                    ※主たる生計者とは…その世帯で一番収入の多い人のこと。
                                </small>
                            </p>
                            <div class="row my-3">
                                <div class="col-6">
                                    <div class="form-check toggle">
                                        <input class="form-check-input" name="世帯収入[]" type="radio" value="はい" id="世帯収入1">
                                        <label class="form-check-label" for="世帯収入1">
                                            はい
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check toggle">
                                        <input class="form-check-input" name="世帯収入[]" type="radio" value="いいえ" id="世帯収入2">
                                        <label class="form-check-label" for="世帯収入2">
                                            いいえ
                                        </label>
                                    </div>
                                </div>
                            </div>


                            <div class="row mb-3">
                                <div class="col-12">
                                    <label>性別</label>
                                    <div class="req"></div>
                                </div>
                                <div class="col-12">
                                    <select name="" class="form-select has-error">
                                        <option>性別</option>
                                        <option value="1">男性</option>
                                        <option value="2">女性</option>
                                    </select>
                                    <p class="text-danger">必須です</p>
                                </div>
                            </div>
                            <p class="text-center pb-3">登録手続きを行いますので下記項目をご入力ください。</p>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <label>お名前</label>
                                    <div class="req"></div>
                                </div>
                                <div class="col-6">
                                    <input type="text" name="姓" class="form-control has-error" placeholder="姓">
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" placeholder="名">
                                </div>
                                <div class="col-6">
                                    <p class="text-danger">必須です</p>
                                </div>
                                <div class="col-6">
                                </div>
                            </div>

                            
                            <p class="text-center pb-3">登録手続きを行いますので下記項目をご入力ください。</p>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <label>お名前</label>
                                    <div class="req"></div>
                                </div>
                                <div class="col-6">
                                    <input type="text" name="姓" class="form-control has-error" placeholder="姓">
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" placeholder="名">
                                </div>
                                <div class="col-6">
                                    <p class="text-danger">必須です</p>
                                </div>
                                <div class="col-6">
                                </div>
                            </div>


                            <p class="text-center pb-3">登録手続きを行いますので下記項目をご入力ください。</p>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <label>お名前</label>
                                    <div class="req"></div>
                                </div>
                                <div class="col-6">
                                    <input type="text" name="姓" class="form-control has-error" placeholder="姓">
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" placeholder="名">
                                </div>
                                <div class="col-6">
                                    <p class="text-danger">必須です</p>
                                </div>
                                <div class="col-6">
                                </div>
                            </div>

                        </div>

                    </div>
                    <footer class="content-footer py-3">
                        <div class="btn-wrap"><button class="arrow-next">次へ</button></div>
                    </footer>
                </form>
            </div>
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
                    let $header = $('.content-header');
                    let $footer = $('.content-footer');
                    let $menu = $('.menu-wrap');
                    let $scroll = $('.scroll-wrap');
                    let $content = $('.content-main');

                    let headerH  = $header.length  ? Math.ceil($header.outerHeight(true))  : 0;
                    let menuH    = $menu.length    ? Math.ceil($menu.outerHeight(true))    : 0;
                    let footerH    = $footer.length    ? Math.ceil($footer.outerHeight(true))    : 0;

                    $scroll.css({
                        'min-height':'calc(100vh - '+menuH+'px)',
                        'padding-top':headerH +'px',
                        'padding-bottom':footerH +'px',
                    });
                    $content.css({
                        'padding-bottom':menuH+'px',
                    });
                    
                    $footer.css({
                        'bottom':menuH +'px',
                    });

                    // content-footer 自身の高さを取得（bottom反映後の見え方に合わせたいのでここで測る）
                    // var cfooterH = $cfooter.length ? Math.ceil($cfooter.outerHeight(true)) : 0;

                    // inner の上下余白
                    // 上：header分
                    // 下：menu分 + content-footer分（本文が両方に踏まれない）
                    // $content.css({
                    // 'padding-top': headerH + 'px',
                    // //   'margin-bottom': (menuH + cfooterH) + 'px'
                    // 'padding-bottom': (menuH + cfooterH) + 'px',
                    // 'min-height': 'calc( 100vh - ' + (menuH + cfooterH) + 'px - 4rem )',
                    // });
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