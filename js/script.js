jQuery(function ($) {
  const openBtn = $("#js-l-header__lines"); // ヘッダーのボタン
  const closeBtn = $("#js-l-header__close"); // ドロワー内の×ボタン
  const drawer = $("#js-l-header__nav-drawer"); // ドロワー本体

  // 開く処理
  openBtn.on("click", function (e) {
    e.preventDefault();
    drawer.addClass("is-checked");
    // ヘッダーのボタンもアニメーションさせたいならクラスを付ける
    $(this).addClass("is-checked"); 
  });

  // 閉じる処理
  closeBtn.on("click", function (e) {
    e.preventDefault();
    drawer.removeClass("is-checked");
    // ヘッダー側のボタンの状態も元に戻す
    openBtn.removeClass("is-checked");
  });
});