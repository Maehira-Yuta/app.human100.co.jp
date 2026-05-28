<footer class="menu-wrap">
    <a href="{{ route('search.index') }}" class="active"><img src="/img/icon-nav1.svg"><img src="/img/icon-nav1-ac.svg" class="ac">検索</a>
    <a href="{{ route('favorite.index') }}"><img src="/img/icon-nav2.svg"><img src="/img/icon-nav2-ac.svg" class="ac">お気に入り</a>
    <a href="{{ route('schedule.index') }}"><img src="/img/icon-nav3.svg"><img src="/img/icon-nav3-ac.svg" class="ac">スケジュール</a>
    <a href="{{ route('message.index') }}">
        <img src="/img/icon-nav4.svg">
        <img src="/img/icon-nav4-ac.svg" class="ac">
        メッセージ
        <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger">
            99+
            <span class="visually-hidden">unread messages</span>
        </span>
    </a>
    <a href="{{ route('mypage.index') }}"><img src="/img/icon-nav5.svg"><img src="/img/icon-nav5-ac.svg" class="ac">Myページ</a>
</footer>