import $ from "jquery";
window.$ = $;
window.jQuery = $;

import "bootstrap";
import "admin-lte";

$(function () {

  if ($("#admin-message-page").length === 0) {
    return;
  }

  const defaultOfficeCode = $("#admin-message-page").data("office-code");

  let currentRoomId = null;
  let currentStaffCode = null;
  let currentChannel = null;
  let isNearBottom = true;

  // =========================
  // 添付ファイル
  // =========================
  let attachedFile = null;
  let dragCounter = 0;

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, function (match) {
      return {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
      }[match];
    });
  }

  function hasFile(event) {
    const types = event.dataTransfer?.types;
    if (!types) return false;

    for (let i = 0; i < types.length; i++) {
      if (types[i] === "Files") return true;
    }

    return false;
  }

  function createPreviewHtml(file) {
    const url = URL.createObjectURL(file);
    const type = file.type;

    if (type.startsWith("image/")) {
      return `
        <div class="file-preview">
          <img src="${url}" alt="">
        </div>
      `;
    }

    if (type === "application/pdf") {
      return `
        <div class="file-preview">
          <iframe src="${url}"></iframe>
        </div>
      `;
    }

    return `
      <div class="file-preview">
        <div class="file-preview-text">
          プレビュー非対応ファイル<br>
          ${escapeHtml(file.name)}
        </div>
      </div>
    `;
  }

  function setAttachedFile(file) {
    attachedFile = file;

    $("#attached-file-area").html(`
      <span class="attached-file-name">
        📎 ${escapeHtml(file.name)}
        <span class="attached-file-remove" id="remove-attached-file">×</span>
        ${createPreviewHtml(file)}
      </span>
    `);
  }

  function checkIsNearBottom() {

    const el = $("#chat-message")[0];

    if (!el) return true;

    const threshold = 120;

    const distance =
      el.scrollHeight -
      el.scrollTop -
      el.clientHeight;

    isNearBottom = distance < threshold;
  }

  function scrollToBottomForce() {
    const el = $("#chat-message")[0];
    if (!el) return;

    el.scrollTop = el.scrollHeight;
  }

  function scrollToBottomIfNeeded() {
    const el = $("#chat-message")[0];
    if (!el) return;

    if (isNearBottom) {
      $("#chat-message").stop().animate({
        scrollTop: el.scrollHeight
      }, 180);
    } else {
      $("#new-message-indicator").addClass("show");
    }
  }

  $("#chat-message").on("scroll", function () {

    checkIsNearBottom();

    // 最下部へ戻ったらボタン消す
    if (isNearBottom) {
      $("#new-message-indicator").removeClass("show");
    }
  });

  $("#new-message-indicator").on("click", function () {
    scrollToBottomForce();
    $(this).removeClass("show");
  });

  $(document).on("click", "#file-select-btn .icon-group", function () {
    console.log('アイコンクリック');
    $("#chat-file").click();
  });

  $(document).on("change", "#chat-file", function () {
    const file = this.files[0];
    if (!file) return;

    setAttachedFile(file);
  });

  $(document).on("click", "#remove-attached-file", function (e) {
    e.stopPropagation();

    attachedFile = null;
    $("#chat-file").val("");
    $("#attached-file-area").empty();
  });

  $(document).on("dragenter", function (e) {
    e.preventDefault();
    e.stopPropagation();

    dragCounter++;

    if (hasFile(e.originalEvent)) {
      $("#file-drop-mask").addClass("active");
    }
  });

  $(document).on("dragover", function (e) {
    e.preventDefault();
    e.stopPropagation();
  });

  $(document).on("dragleave", function (e) {
    e.preventDefault();
    e.stopPropagation();

    dragCounter--;

    if (dragCounter <= 0) {
      dragCounter = 0;
      $("#file-drop-mask").removeClass("active");
    }
  });

  $(document).on("drop", function (e) {
    e.preventDefault();
    e.stopPropagation();

    dragCounter = 0;
    $("#file-drop-mask").removeClass("active");

    const files = e.originalEvent.dataTransfer.files;
    if (!files || !files.length) return;

    setAttachedFile(files[0]);
  });

  // =========================
  // 既存処理
  // =========================

  function listenRoom(roomId) {
    if (!roomId) return;

    if (currentChannel) {
      window.Echo.leave(currentChannel);
    }

    currentChannel = `chat.room.${roomId}`;

    window.Echo.private(currentChannel)
      .listen(".message.sent", (e) => {

        // adminが送ったものは二重表示防止
        if (e.sender_type === "admin") return;

        // append前に現在位置を判定
        checkIsNearBottom();

        const body = escapeHtml(e.body || "").replace(/\n/g, "<br>");
        const fileHtml = buildFileHtml(e);

        $("#chat-message").append(`
          <div class="chat-row msg-user message-enter">
            <span class="chat-time">${e.sent_at}</span>
            <div class="chat-text">
              ${body}
              ${fileHtml}
            </div>
          </div>
        `);

        scrollToBottomIfNeeded();
      });
  }

  function loadOffices() {
    return $.ajax({
      url: "/admin/api/offices",
      method: "GET",
      dataType: "json"
    }).done(function (res) {
      $("#office").empty();
      $("#office").append(`<option value="">事業所</option>`);

      res.body.offices.forEach(function (office) {
        $("#office").append(
          `<option value="${office["事業所コード"]}">${office["事業所名"]}</option>`
        );
      });

      if (defaultOfficeCode) {
        $("#office").val(defaultOfficeCode);
      }
    });
  }

  function loadStaff(officeCode, gender) {
    return $.ajax({
      url: "/admin/api/staff",
      method: "GET",
      dataType: "json",
      data: {
        office_code: officeCode,
        gender: gender
      }
    }).done(function (res) {
      $("#staff-list").empty();

      res.body.staff.forEach(function (user) {
        $("#staff-list").append(`
          <li>
            <a href="#" class="js-user" data-staff-code="${user["スタッフコード"]}">
              ${user["スタッフ名"]}
            </a>
          </li>
        `);
      });
    });
  }

  function loadThread(staffCode) {
    const officeCode = $("#office").val();

    currentStaffCode = staffCode;
    currentRoomId = null;

    return $.ajax({
      url: `/admin/message/thread/${staffCode}`,
      method: "GET",
      dataType: "json",
      data: {
        office_code: officeCode
      }
    }).done(function (res) {
      $("#chat-message").empty();

      currentRoomId = res.body.room_id ?? null;

      listenRoom(currentRoomId);

      res.body.messages.forEach(function (msg) {
        const cls = msg.sender_type === "admin" ? "msg-admin" : "msg-user";
        const time = msg.sent_at.slice(0, 16);

        const body = escapeHtml(msg.body ?? "").replace(/\n/g, "<br>");
        const fileHtml = buildFileHtml(msg);

        $("#chat-message").append(`
          <div class="chat-row ${cls}">
            <span class="chat-time">${time}</span>
            <div class="chat-text">
              ${body}
              ${fileHtml}
            </div>
          </div>
        `);
      });

      scrollToBottomForce();
      checkIsNearBottom();
    });
  }

  function reloadStaffList() {
    const officeCode = $("#office").val();
    const gender = $("#gender").val();

    $("#chat-message").empty();
    currentRoomId = null;
    currentStaffCode = null;

    if (!officeCode) {
      $("#staff-list").empty();
      return;
    }

    loadStaff(officeCode, gender);
  }

  function buildFileHtml(msg) {
    if (!msg.file_path) return "";

    const fileUrl = `/storage/${msg.file_path}`;
    const fileName = msg.file_name || "添付ファイル";
    const mime = msg.file_mime || "";

    if (mime.startsWith("image/")) {
      return `
        <div class="chat-file-box">
          <div
            class="chat-file-preview js-file-preview"
            data-url="${fileUrl}"
            data-mime="${mime}"
            data-name="${escapeHtml(fileName)}"
          >
            <img src="${fileUrl}" alt="${escapeHtml(fileName)}">
          </div>
          <div class="chat-file-name">${escapeHtml(fileName)}</div>
        </div>
      `;
    }

    if (mime === "application/pdf") {
      return `
        <div class="chat-file-box">
          <div
            class="chat-file-preview chat-file-preview-pdf js-file-preview"
            data-url="${fileUrl}"
            data-mime="${mime}"
            data-name="${escapeHtml(fileName)}"
          >
            PDF
          </div>
          <div class="chat-file-name">${escapeHtml(fileName)}</div>
        </div>
      `;
    }

    return `
      <div class="chat-file-box">
        <a href="${fileUrl}" target="_blank" class="chat-file-download">
          📎 ${escapeHtml(fileName)}
        </a>
      </div>
    `;
  }

  loadOffices().done(function () {
    const officeCode = $("#office").val();
    const gender = $("#gender").val();

    if (officeCode) {
      loadStaff(officeCode, gender);
    }
  });

  $("#office").on("change", function () {
    reloadStaffList();
  });

  $("#gender").on("change", function () {
    reloadStaffList();
  });

  // =============================================
  // 選択スタッフliに.active付与　スレッド読み込み
  // =============================================
  $(document).on("click", ".js-user", function (e) {
    e.preventDefault();

    // active解除
    $("#staff-list li").removeClass("active");

    // クリックされたliへactive
    $(this).closest("li").addClass("active");

    loadThread($(this).data("staff-code"));
  });

  // =============================================
  // 送信
  // =============================================
  $("#chat-send-form").on("submit", function (e) {
    e.preventDefault();

    const message = $("#chat-body").val().trim();

    if (!currentStaffCode) {
      alert("スタッフを選択してください");
      return;
    }

    if (!message && !attachedFile) {
      return;
    }

    const formData = new FormData();
    formData.append("message", message);
    formData.append("staff_code", currentStaffCode);
    formData.append("office_code", $("#office").val());

    if (attachedFile) {
      formData.append("file", attachedFile);
    }

    $.ajax({
      url: `/admin/message/send`,
      method: "POST",
      dataType: "json",
      headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
      },
      data: formData,
      processData: false,
      contentType: false,
    }).done(function (res) {
      currentRoomId = res.room_id;

      listenRoom(currentRoomId);

      const now = new Date();
      const time = now.toLocaleTimeString("ja-JP", {
        hour: "2-digit",
        minute: "2-digit"
      });

      const safeMessage = escapeHtml(message).replace(/\n/g, "<br>");
      const fileHtml = buildFileHtml(res.message);

      $("#chat-message").append(`
        <div class="chat-row msg-admin">
          <span class="chat-time">${time}</span>
          <div class="chat-text">
            ${safeMessage}
            ${fileHtml}
          </div>
        </div>
      `);

      $("#chat-body").val("");
      $("#chat-file").val("");
      $("#attached-file-area").empty();
      attachedFile = null;

      scrollToBottomForce();
      checkIsNearBottom();

    }).fail(function (xhr) {
      console.log("status:", xhr.status);
      console.log("response:", xhr.responseText);
      alert("送信に失敗しました: " + xhr.status);
    });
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

  $(document).on("keydown", function (e) {
    if (e.key === "Escape") {
      $("#chat-file-modal").removeClass("active");
      $("#chat-file-modal-body").empty();
    }
  });

});