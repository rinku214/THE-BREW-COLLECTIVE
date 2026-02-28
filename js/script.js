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
  const buttons = document.querySelectorAll(
    ".p-menu-all-menus__category-button",
  );
  const cards = document.querySelectorAll(".p-menu-all-menus__card");

  buttons.forEach((button) => {
    button.addEventListener("click", () => {
      const filter = button.getAttribute("data-filter");

      buttons.forEach((btn) => btn.classList.remove("is-active"));
      button.classList.add("is-active");

      cards.forEach((card) => {
        const cardType = card.getAttribute("data-type");
        // all または 一致する場合に表示
        if (filter === "all" || filter === cardType) {
          card.style.display = ""; // デフォルト(flex等)に戻す
        } else {
          card.style.display = "none";
        }
      });
    });
  });
});

const cards = document.querySelectorAll(".js-card");

/* 親 */
document.querySelectorAll(".js-filter-type").forEach((btn) => {
  btn.addEventListener("click", () => {
    const type = btn.dataset.type;

    cards.forEach((card) => {
      if (card.dataset.type === type) {
        card.style.display = "";
      } else {
        card.style.display = "none";
      }
    });
  });
});

/* 子 */
document.querySelectorAll(".js-filter-genre").forEach((btn) => {
  btn.addEventListener("click", () => {
    const type = btn.dataset.type;
    const genre = btn.dataset.genre;

    cards.forEach((card) => {
      if (card.dataset.type === type && card.dataset.genre === genre) {
        card.style.display = "";
      } else {
        card.style.display = "none";
      }
    });
  });
});

/* 全て */
document.querySelector(".js-filter-all").addEventListener("click", () => {
  cards.forEach((card) => {
    card.style.display = "";
  });
});
