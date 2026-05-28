<h2 class="d-flex justify-content-center align-items-center">メッセージ</h2>

<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $tab === 'contact' ? 'active' : '' }}"
           href="{{ route('message.index', ['tab' => 'contact']) }}">
            お問い合わせ・相談
            @if($unreadContactCount > 0)
                <span class="badge bg-danger">{{ $unreadContactCount }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $tab === 'notification' ? 'active' : '' }}"
           href="{{ route('message.index', ['tab' => 'notification']) }}">
            通知
            @if($unreadNotificationCount > 0)
                <span class="badge bg-danger">{{ $unreadNotificationCount }}</span>
            @endif
        </a>
    </li>
</ul>