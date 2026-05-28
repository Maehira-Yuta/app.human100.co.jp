<h2 class="d-flex justify-content-center align-items-center">スケジュール</h2>

<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $tab === 'schedule' ? 'active' : '' }}"
        href="{{ route('schedule.index', ['tab' => 'schedule']) }}">

            勤務予定

            {{-- @if($unreadScheduleCount > 0)
                <span class="badge bg-danger">
                    {{ $unreadScheduleCount }}
                </span>
            @endif --}}

        </a>
    </li>

    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $tab === 'entry' ? 'active' : '' }}"
        href="{{ route('schedule.index', ['tab' => 'entry']) }}">

            応募中

            {{-- @if($unreadEntryCount > 0)
                <span class="badge bg-danger">
                    {{ $unreadEntryCount }}
                </span>
            @endif --}}

        </a>
    </li>

    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $tab === 'completed' ? 'active' : '' }}"
        href="{{ route('schedule.index', ['tab' => 'completed']) }}">

            勤務完了

            {{-- @if($unreadCompletedCount > 0)
                <span class="badge bg-danger">
                    {{ $unreadCompletedCount }}
                </span>
            @endif --}}

        </a>
    </li>
</ul>