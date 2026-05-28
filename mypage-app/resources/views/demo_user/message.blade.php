@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

        <main class="app-core">
            <section class="content-wrap bg-white message-wrap">
                <header class="content-header flex-wrap">
                    @include('layouts.parts.tab_header')
                    <div class="date d-flex justify-content-center align-items-center">1月30日　(金)</div>
                </header>
                <div class="scroll-wrap">
                    <div class="content-main">
                        <div class="inner pt-0">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="contact-tab-pane" role="tabpanel" aria-labelledby="contact-tab" tabindex="0">
                                    <ul>
                                        <li>
                                            <span>14:20</span>
                                            <p>
                                                お世話になっております。<br>
                                                電車の遅延で、5分ほど遅れて到着しそうです。<br>
                                                問題ないでしょうか？
                                            </p>
                                        </li>
                                        <li class="partner">
                                            <span>14:20</span>
                                            <p>
                                                ご連絡ありがとうございます。<br>
                                                ヒューマンクリエイト事務局です。<br>
                                                <br>
                                                お気をつけてお越しください。<br>
                                                到着されましたら、スタッフまでお声がけください。
                                            </p>
                                            <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                        </li>
                                        <li>
                                            <span>14:20</span>
                                            <p>
                                                お世話になっております。<br>
                                                電車の遅延で、5分ほど遅れて到着しそうです。<br>
                                                問題ないでしょうか？
                                            </p>
                                        </li>
                                        <li class="partner">
                                            <span>14:20</span>
                                            <p>
                                                ご連絡ありがとうございます。<br>
                                                ヒューマンクリエイト事務局です。<br>
                                                <br>
                                                お気をつけてお越しください。<br>
                                                到着されましたら、スタッフまでお声がけください。
                                            </p>
                                            <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                        </li>
                                        <li>
                                            <span>14:20</span>
                                            <p>
                                                お世話になっております。<br>
                                                電車の遅延で、5分ほど遅れて到着しそうです。<br>
                                                問題ないでしょうか？
                                            </p>
                                        </li>
                                        <li class="partner">
                                            <span>14:20</span>
                                            <p>
                                                ご連絡ありがとうございます。<br>
                                                ヒューマンクリエイト事務局です。<br>
                                                <br>
                                                お気をつけてお越しください。<br>
                                                到着されましたら、スタッフまでお声がけください。
                                            </p>
                                            <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                        </li>
                                        <li>
                                            <span>14:20</span>
                                            <p>
                                                お世話になっております。<br>
                                                電車の遅延で、5分ほど遅れて到着しそうです。<br>
                                                問題ないでしょうか？
                                            </p>
                                        </li>
                                        <li class="partner">
                                            <span>14:20</span>
                                            <p>
                                                ご連絡ありがとうございます。<br>
                                                ヒューマンクリエイト事務局です。<br>
                                                <br>
                                                お気をつけてお越しください。<br>
                                                到着されましたら、スタッフまでお声がけください。
                                            </p>
                                            <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                        </li>
                                        <li>
                                            <span>14:20</span>
                                            <p>
                                                お世話になっております。<br>
                                                電車の遅延で、5分ほど遅れて到着しそうです。<br>
                                                問題ないでしょうか？
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="notification-tab-pane" role="tabpanel" aria-labelledby="notification-tab" tabindex="0">
                                    <ul>
                                        <li class="partner">
                                            <span>14:20</span>
                                            <p>
                                                ご連絡ありがとうございます。<br>
                                                ヒューマンクリエイト事務局です。<br>
                                                <br>
                                                お気をつけてお越しください。<br>
                                                到着されましたら、スタッフまでお声がけください。
                                            </p>
                                            <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                        </li>
                                        <li class="partner">
                                            <span>14:20</span>
                                            <p>
                                                ご連絡ありがとうございます。<br>
                                                ヒューマンクリエイト事務局です。<br>
                                                <br>
                                                お気をつけてお越しください。<br>
                                                到着されましたら、スタッフまでお声がけください。
                                            </p>
                                            <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                        </li>
                                        <li class="partner">
                                            <span>14:20</span>
                                            <p>
                                                ご連絡ありがとうございます。<br>
                                                ヒューマンクリエイト事務局です。<br>
                                                <br>
                                                お気をつけてお越しください。<br>
                                                到着されましたら、スタッフまでお声がけください。
                                            </p>
                                            <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                        </li>
                                        <li class="partner">
                                            <span>14:20</span>
                                            <p>
                                                ご連絡ありがとうございます。<br>
                                                ヒューマンクリエイト事務局です。<br>
                                                <br>
                                                お気をつけてお越しください。<br>
                                                到着されましたら、スタッフまでお声がけください。
                                            </p>
                                            <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <script>
                            window.addEventListener('load', () => {
                            const el = document.querySelector('.content-main');
                            if (el) {
                                el.scrollTop = el.scrollHeight;
                            }
                            });
                        </script>

                        <footer class="content-footer py-3">
                            <form>
                                <div class="form-check">
                                    <input class="message-input" name="message_footer[]" type="text" placeholder="メッセージを入力" id="message_footer">
                                    <input type="submit" value="送信">
                                </div>
                            </form>
                        </footer>
                    </div>
                </div>
                @include('layouts.parts.footer_menu')
            </section>

            @include('layouts.parts.footer_adjust_script')
            <script>
                $(function () {
                    function updateContentMainClass() {
                        const $content = $('.content-main');
                        $content.removeClass('contact notification');

                        if ($('#contact-tab').hasClass('active')) {
                            $content.addClass('contact');
                        }
                        if ($('#notification-tab').hasClass('active')) {
                            $content.addClass('notification');
                        }
                    }
                    updateContentMainClass();
                    $('button[data-bs-toggle="tab"], a[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
                        updateContentMainClass();
                        applyLayoutOffsets();
                    });

                });
            </script>
        </main>

@endsection