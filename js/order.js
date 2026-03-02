// 注文ページ内絞り込み機能

const contentArea = document.querySelector(".p-order-contents__content-cards");

/* --------------------------
active解除
-------------------------- */
function resetActive() {
  document
    .querySelectorAll(".js-filter-genre, .js-filter-type, .js-filter-all")
    .forEach((btn) => {
      btn.classList.remove("is-active");
    });
}

/* ==========================
親（type）
========================== */
document.querySelectorAll(".js-filter-type").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    const type = e.currentTarget.dataset.type;

    resetActive();
    e.currentTarget.classList.add("is-active");

    contentArea.classList.add("is-filtered");

    document.querySelectorAll(".js-card").forEach((card) => {
      if (card.dataset.type === type) {
        card.style.display = "";
      } else {
        card.style.display = "none";
      }
    });
  });
});

/* ==========================
子（genre）
========================== */
document.querySelectorAll(".js-filter-genre").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.stopPropagation();

    const type = e.currentTarget.dataset.type;
    const genre = e.currentTarget.dataset.genre;

    const parentBtn = e.currentTarget
      .closest(".p-order-contents__sidebar-accordion")
      .querySelector(".js-filter-type");

    resetActive();

    e.currentTarget.classList.add("is-active");
    parentBtn.classList.add("is-active");

    contentArea.classList.add("is-filtered");

    document.querySelectorAll(".js-card").forEach((card) => {
      if (card.dataset.type === type && card.dataset.genre === genre) {
        card.style.display = "";
      } else {
        card.style.display = "none";
      }
    });
  });
});

/* ==========================
すべて
========================== */
const filterAllBtn = document.querySelector(".js-filter-all");

if (filterAllBtn) {
  filterAllBtn.addEventListener("click", (e) => {
    resetActive();
    e.currentTarget.classList.add("is-active");

    contentArea.classList.remove("is-filtered");

    document.querySelectorAll(".js-card").forEach((card) => {
      card.style.display = "";
    });
  });
}

/* ==========================
アコーディオン
========================== */
jQuery(function ($) {
  $(".js-accordion-toggle").on("click", function () {
    const $body = $(this).next();

    $(".js-accordion-toggle").not(this).removeClass("is-open");
    $(".p-order-contents__sidebar-accordion-body")
      .not($body)
      .stop(true, true)
      .slideUp(250);

    $(this).toggleClass("is-open");
    $body.stop(true, true).slideToggle(250);
  });
});
