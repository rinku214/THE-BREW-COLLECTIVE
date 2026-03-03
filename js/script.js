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

document.addEventListener("DOMContentLoaded", function () {
  const categoryButtons = document.querySelectorAll(
    ".p-menu-all-menus__category-button",
  );
  const cards = document.querySelectorAll(".p-menu-all-menus__card");

  categoryButtons.forEach((button) => {
    button.addEventListener("click", () => {
      // 1. アクティブなボタンのクラスを切り替え
      categoryButtons.forEach((btn) => btn.classList.remove("is-active"));
      button.classList.add("is-active");

      // 2. フィルター値を取得
      const filterValue = button.getAttribute("data-filter");

      // 3. カードの表示・非表示を切り替え
      cards.forEach((card) => {
        const cardType = card.getAttribute("data-type");

        if (filterValue === "all" || filterValue === cardType) {
          // 表示（ふわっと出すためにopacityなどを使う場合はクラス制御がおすすめ）
          card.style.display = "";
          // アニメーションを入れるなら：card.classList.add('is-show');
        } else {
          // 非表示
          card.style.display = "none";
          // アニメーションを入れるなら：card.classList.remove('is-show');
        }
      });
    });
  });
});

const cards = document.querySelectorAll(
  ".js-fade-up",
  ".js-fade-left",
  ".js-fade-right",
);

const targets = document.querySelectorAll(
  ".js-fade-up, .js-fade-left, .js-fade-right",
);

const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("is-show");
      }
    });
  },
  {
    threshold: 0.2,
  },
);

targets.forEach((el) => observer.observe(el));

window.addEventListener("load", () => {
  document.body.classList.add("is-loaded");
});
