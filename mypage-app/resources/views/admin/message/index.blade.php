@extends('layouts.admin')

@section('title', 'Chat')
@section('page_title', 'Chat')

@section('content')
{{-- <pre>
    @dump(Auth::user())
</pre> --}}
<div id="admin-message-page" class="admin-message-wrap" data-office-code="{{ session('admin.office_code') }}">

  <div class="user-list">
    <div class="list-header">
      <select id="office">
        <option value="">事業所</option>
      </select>

      <select id="gender">
        <option value="">性別</option>
        <option value="1">男性</option>
        <option value="2">女性</option>
      </select>
    </div>

    <div class="list-content">
      <ul id="staff-list"></ul>
    </div>
  </div>

  <div class="chat-container">

    <!-- メッセージ表示 -->
    <div id="chat-message" class="chat-message"></div>

    <div id="new-message-indicator" class="new-message-indicator">
      ↓ 新着メッセージ
    </div>

    <div id="chat-file-modal" class="chat-file-modal">
      <div class="chat-file-modal-bg"></div>

      <div class="chat-file-modal-content">
        <button type="button" id="chat-file-modal-close" class="chat-file-modal-close">×</button>
        <div id="chat-file-modal-body"></div>
      </div>
    </div>  

    <!-- 入力欄 -->
    <div class="chat-message-input">
      <form id="chat-send-form">
        <div class="input-group">

          <textarea
            id="chat-body"
            class="form-control"
            rows="2"
            placeholder="メッセージを入力..."
            style="resize:none;"
          ></textarea>

          <input type="file" id="chat-file" style="display:none;">

          <div id="attached-file-area" class="attached-file-area"></div>

          <div id="file-drop-mask" class="file-drop-mask">
            <div class="drop-plus">＋</div>
          </div>

          <div class="input-group-append" id="file-select-btn">
            <div class="icon-group">
              <div class="icon-btn">
                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                  <use href="#icon_clip"></use>
                </svg>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">
              送信
            </button>
          </div>

        </div>
      </form>
    </div>

  </div>

</div>

@endsection