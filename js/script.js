jQuery(function ($) {
  const openBtn = $("#js-l-header__lines");
  const closeBtn = $("#js-l-header__close");
  const drawer = $("#js-l-header__nav-drawer");
  const body = $("body");
  const html = $("html");

  // --- 開く処理 ---
  openBtn.on("click", function (e) {
    e.preventDefault();
    html.addClass("is-checked");
    body.addClass("is-checked");
    drawer.addClass("is-checked");
    $(this).addClass("is-checked");
  });

  // --- 閉じる処理 (共通関数化) ---
  function closeDrawer() {
    html.removeClass("is-checked");
    body.removeClass("is-checked");
    drawer.removeClass("is-checked");
    openBtn.removeClass("is-checked");
  }

  // ×ボタンで閉じる
  closeBtn.on("click", function (e) {
    e.preventDefault();
    closeDrawer();
  });

  // --- 背景クリックで閉じる処理を追加 ---
  body.on("click", function (e) {
    if (!body.hasClass("is-checked")) return;

    if ($(e.target).is(body)) {
      closeDrawer();
    }
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const categoryButtons = document.querySelectorAll(
    ".p-menu-all-menus__category-button",
  );
  const cards = document.querySelectorAll(".p-menu-all-menus__card");

  categoryButtons.forEach((button) => {
    button.addEventListener("click", () => {
      // アクティブなボタンのクラスを切り替え
      categoryButtons.forEach((btn) => btn.classList.remove("is-active"));
      button.classList.add("is-active");

      // フィルター値を取得
      const filterValue = button.getAttribute("data-filter");

      // カードの表示・非表示を切り替え
      cards.forEach((card) => {
        const cardType = card.getAttribute("data-type");

        if (filterValue === "all" || filterValue === cardType) {
          // 表示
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
