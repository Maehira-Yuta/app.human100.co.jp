@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

        <button type="button" id="enablePushBtn">
            通知を許可する
        </button>

        <main class="app-core">
            <section class="content-wrap bg-white message-wrap">
                <header class="content-header flex-wrap">
                    @include('layouts.parts.message_tab_header')
                    <div class="date d-flex justify-content-center align-items-center">1月30日　(金)</div>
                </header>
                <div class="scroll-wrap">
                    <div class="content-main">
                        <div class="inner pt-0">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active">
                                    <ul id="messageList">
                                        @foreach($messages as $msg)
                                            <li class="{{ $msg->sender_type === 'admin' ? 'partner' : '' }}">
                                                <span>{{ optional($msg->sent_at)->format('Y/m/d H:i') }}</span>

                                                <div>
                                                    {!! nl2br(e($msg->body)) !!}
                                                    @if($msg->file_path)
                                                        <div class="chat-file-box">
                                                            @if(Str::startsWith($msg->file_mime, 'image/'))
                                                                <div
                                                                    class="chat-file-preview js-file-preview"
                                                                    data-url="{{ asset('storage/' . $msg->file_path) }}"
                                                                    data-mime="{{ $msg->file_mime }}"
                                                                    data-name="{{ e($msg->file_name) }}"
                                                                >
                                                                    <img src="{{ asset('storage/' . $msg->file_path) }}" alt="{{ e($msg->file_name) }}">
                                                                </div>
                                                            @elseif($msg->file_mime === 'application/pdf')
                                                                <div
                                                                    class="chat-file-preview chat-file-preview-pdf js-file-preview"
                                                                    data-url="{{ asset('storage/' . $msg->file_path) }}"
                                                                    data-mime="{{ $msg->file_mime }}"
                                                                    data-name="{{ e($msg->file_name) }}"
                                                                >
                                                                    PDF
                                                                </div>
                                                            @else
                                                                <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank">
                                                                    📎 {{ $msg->file_name }}
                                                                </a>
                                                            @endif

                                                            <div class="chat-file-name">{{ $msg->file_name }}</div>
                                                        </div>
                                                    @endif
                                                </div>


                                                @if($msg->sender_type === 'admin')
                                                    <img src="{{ asset('img/message_icon.png') }}" alt="human create">
                                                @endif
                                            </li>
                                        @endforeach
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

                        @if($tab === 'contact')
                        <footer class="content-footer py-3">
                            <form id="messageForm" method="POST" action="{{ route('message.send') }}">
                                @csrf

                                <input type="hidden" name="tab" value="{{ request('tab', 'contact') }}">

                                <div class="form-check">
                                    <input id="messageInput" class="message-input"
                                        name="message"
                                        type="text"
                                        placeholder="メッセージを入力"
                                        value="">
                                    <input type="submit" value="送信">
                                </div>
                            </form>
                        </footer>
                        @endif
                    </div>
                </div>
                @include('layouts.parts.footer_menu')
                <div id="chat-file-modal" class="chat-file-modal">
                    <div class="chat-file-modal-bg"></div>

                    <div class="chat-file-modal-content">
                        <button type="button" id="chat-file-modal-close" class="chat-file-modal-close">×</button>
                        <div id="chat-file-modal-body"></div>
                    </div>
                </div>
            </section>


            @include('layouts.parts.footer_adjust_script')
            <script>
                $(function () {


                    async function initPushNotification() {

                        alert(
                            'permission=' + Notification.permission +
                            '\nSW=' + ('serviceWorker' in navigator) +
                            '\nPush=' + ('PushManager' in window) +
                            '\nstandalone=' + window.navigator.standalone
                        );

                        if (!('serviceWorker' in navigator)) {
                            console.log('Service Worker 非対応');
                            return;
                        }

                        if (!('PushManager' in window)) {
                            console.log('Push API 非対応');
                            return;
                        }

                        try {

                            // Service Worker登録
                            const registration = await navigator.serviceWorker.register('/sw.js');

                            console.log('SW REGISTERED', registration);

                            // 通知許可
                            const permission = await Notification.requestPermission();

                            if (permission !== 'granted') {
                                console.log('通知拒否');
                                return;
                            }

                            // 既存購読確認
                            let subscription = await registration.pushManager.getSubscription();

                            if (!subscription) {
                                subscription = await registration.pushManager.subscribe({
                                    userVisibleOnly: true,
                                    applicationServerKey: urlBase64ToUint8Array(
                                        "{{ env('VAPID_PUBLIC_KEY') }}"
                                    )
                                });

                                console.log('SUBSCRIBED', subscription);
                            }

                            // 既存・新規どちらでもLaravelへ保存
                            await fetch("{{ route('push.subscription.save') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: JSON.stringify(subscription)
                            });

                            console.log('SUBSCRIPTION SAVED');

                        } catch (err) {
                            console.error(err);
                        }
                    }

                    function urlBase64ToUint8Array(base64String) {

                        const padding = '='.repeat((4 - base64String.length % 4) % 4);

                        const base64 = (base64String + padding)
                            .replace(/-/g, '+')
                            .replace(/_/g, '/');

                        const rawData = window.atob(base64);

                        const outputArray = new Uint8Array(rawData.length);

                        for (let i = 0; i < rawData.length; ++i) {
                            outputArray[i] = rawData.charCodeAt(i);
                        }

                        return outputArray;
                    }
                    
                    console.log("Echo:", window.Echo);
                    console.log("Pusher:", window.Echo.connector.pusher);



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

                    function escapeHtml(str) {
                        return String(str ?? '').replace(/[&<>"']/g, function (match) {
                            return {
                                "&": "&amp;",
                                "<": "&lt;",
                                ">": "&gt;",
                                '"': "&quot;",
                                "'": "&#039;"
                            }[match];
                        });
                    }

                    function buildFileHtml(msg) {
                        if (!msg.file_path) return "";

                        const fileUrl = `/storage/${msg.file_path}`;
                        const fileName = msg.file_name || "添付ファイル";
                        const mime = msg.file_mime || "";

                        if (mime.startsWith("image/")) {
                            return `
                                <div class="chat-file-box">
                                    <div class="chat-file-preview js-file-preview"
                                        data-url="${fileUrl}"
                                        data-mime="${mime}"
                                        data-name="${escapeHtml(fileName)}">
                                        <img src="${fileUrl}" alt="${escapeHtml(fileName)}">
                                    </div>
                                    <div class="chat-file-name">${escapeHtml(fileName)}</div>
                                </div>
                            `;
                        }

                        if (mime === "application/pdf") {
                            return `
                                <div class="chat-file-box">
                                    <div class="chat-file-preview chat-file-preview-pdf js-file-preview"
                                        data-url="${fileUrl}"
                                        data-mime="${mime}"
                                        data-name="${escapeHtml(fileName)}">
                                        PDF
                                    </div>
                                    <div class="chat-file-name">${escapeHtml(fileName)}</div>
                                </div>
                            `;
                        }

                        return `
                            <div class="chat-file-box">
                                <a href="${fileUrl}" target="_blank">📎 ${escapeHtml(fileName)}</a>
                                <div class="chat-file-name">${escapeHtml(fileName)}</div>
                            </div>
                        `;
                    }

                    updateContentMainClass();
                    $('button[data-bs-toggle="tab"], a[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
                        updateContentMainClass();
                        applyLayoutOffsets();
                    });

                    $('#messageForm').on('submit', function(e){
                        e.preventDefault();

                        let message = $('#messageInput').val().trim();
                        if(message === '') return;

                        $.ajax({
                            url: "{{ route('message.send') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                message: message
                            },
                            dataType: "json"
                        })
                        .done(function(res){

                            let body = (res.body || '').replace(/\n/g, "<br>");

                            let html = `
                                <li>
                                    <span>${res.sent_at}</span>
                                    <div>${body}</div>
                                </li>
                            `;

                            $('#messageList').append(html);

                            $('#messageInput').val('');

                            // スクロール最下部へ
                            let el = document.querySelector('.content-main');
                            if (el) {
                                el.scrollTop = el.scrollHeight;
                            }

                        })
                        .fail(function(){
                            alert('送信に失敗しました');
                        });
                    });

                    window.Echo.connector.pusher.connection.bind("connected", function () {
                        console.log("PUSHER CONNECTED", window.Echo.socketId());
                    });

                    window.Echo.connector.pusher.connection.bind("error", function (err) {
                        console.log("PUSHER ERROR", err);
                    });

                    console.log("SUBSCRIBE START: chat.room.{{ $room->id }}");


                    window.Echo.private("chat.room.{{ $room->id }}")
                        .subscribed(() => {
                            console.log("SUBSCRIBED OK");
                        })
                        .error((err) => {
                            console.log("SUBSCRIBE ERROR:", err);
                        })
                        .listen(".message.sent", (e) => {
                            console.log("RECEIVED EVENT:", e);

                            console.log("RECEIVED EVENT:", e);

                            if (e.sender_type === 'user') return;

                            let body = (e.body || "").replace(/\n/g, "<br>");

                            let fileHtml = buildFileHtml(e);

                            let html = `
                                <li class="${e.sender_type === 'admin' ? 'partner' : ''}">
                                    <span>${e.sent_at}</span>
                                    <div>
                                        ${body}
                                        ${fileHtml}
                                    </div>
                                    ${e.sender_type === 'admin'
                                        ? `<img src="{{ asset('img/message_icon.png') }}" alt="human create">`
                                        : ''
                                    }
                                </li>
                            `;

                            $('#messageList').append(html);

                            // スクロール最下部へ
                            let el = document.querySelector('.content-main');
                            if (el) el.scrollTop = el.scrollHeight;
                        });

                    $('#enablePushBtn').on('click', function () {
                        initPushNotification();
                    });

                    $(document).on("click", ".js-file-preview", function () {
                        const url = $(this).data("url");
                        const mime = $(this).data("mime");
                        const name = $(this).data("name");

                        let html = "";

                        if (mime.startsWith("image/")) {
                            html = `<img src="${url}" alt="${escapeHtml(name)}">`;
                        } else if (mime === "application/pdf") {
                            html = `<embed src="${url}" type="application/pdf">`;
                        }

                        $("#chat-file-modal-body").html(html);
                        $("#chat-file-modal").addClass("active");
                    });

                    $(document).on("click", "#chat-file-modal-close, .chat-file-modal-bg", function () {
                        $("#chat-file-modal").removeClass("active");
                        $("#chat-file-modal-body").empty();
                    });
                });
            </script>
        </main>

@endsection