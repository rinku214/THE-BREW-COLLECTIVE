// オンライン注文 カテゴリー 絞り込み機能 +表示件数ボタン機能

document.addEventListener("DOMContentLoaded", function () {
  const cards = Array.from(
    document.querySelectorAll(".p-order-contents__content-card"),
  );
  const sidebar = document.querySelector(
    ".p-order-contents__sidebar-categories",
  );

  const btnMore = document.getElementById("js-more-btn");
  const btnContainer = document.getElementById("js-more-btn-container");
  const remainingText = document.getElementById("js-remaining-count");

  if (!sidebar) return;

  const perPage = 15;
  let currentDisplayCount = perPage;

  // --- 表示更新用の共通関数 ---
  function updateDisplay() {
    // まず全てのカードを一旦非表示にする
    cards.forEach((card) => (card.style.display = "none"));

    // 絞り込み条件に一致している（data-is-match="true"）カードだけを抽出
    const matchedCards = cards.filter(
      (card) => card.getAttribute("data-is-match") === "true",
    );

    // 一致したカードのうち、現在の表示制限（currentDisplayCount）までの分を表示
    matchedCards.forEach((card, index) => {
      if (index < currentDisplayCount) {
        card.style.display = "";
      }
    });

    // 残り件数の計算とボタン表示
    const remaining = matchedCards.length - currentDisplayCount;
    if (btnContainer && remainingText) {
      if (remaining > 0) {
        btnContainer.style.display = "block";
        remainingText.textContent = `残り${remaining}件`;
      } else {
        btnContainer.style.display = "none";
      }
    }
  }

  // --- サイドバー（絞り込み）クリックイベント ---
  sidebar.addEventListener("click", function (e) {
    const target = e.target.closest("button");
    if (!target) return;

    e.preventDefault();
    e.stopPropagation();

    const type = target.getAttribute("data-type");
    const genre = target.getAttribute("data-genre");

    // 絞り込み条件が変わるたびに表示件数を15件にリセット
    currentDisplayCount = perPage;

    // アクティブクラスの切り替え
    sidebar
      .querySelectorAll(".is-active")
      .forEach((el) => el.classList.remove("is-active"));
    target.classList.add("is-active");

    // --- 絞り込みロジック（data-is-match を書き換える） ---
    if (target.classList.contains("js-filter-all")) {
      // すべて表示
      jQuery(".p-order-contents__sidebar-accordion").removeClass("is-open");
      jQuery(".p-order-contents__sidebar-accordion-body").slideUp(300);

      cards.forEach((card) => card.setAttribute("data-is-match", "true"));
    } else if (target.classList.contains("js-filter-type")) {
      // 親カテゴリー絞り込み
      const $parent = jQuery(target).closest(
        ".p-order-contents__sidebar-accordion",
      );
      const $body = $parent.find(".p-order-contents__sidebar-accordion-body");
      const isAlreadyOpen = $parent.hasClass("is-open");

      jQuery(".p-order-contents__sidebar-accordion")
        .not($parent)
        .removeClass("is-open");
      jQuery(".p-order-contents__sidebar-accordion-body")
        .not($body)
        .slideUp(300);

      if (!isAlreadyOpen) {
        $parent.addClass("is-open");
        $body.slideDown(300);
      }

      cards.forEach((card) => {
        const match = card.getAttribute("data-type") === type;
        card.setAttribute("data-is-match", match ? "true" : "false");
      });
    } else if (target.classList.contains("js-filter-genre")) {
      // 子ジャンル絞り込み
      cards.forEach((card) => {
        const cType = card.getAttribute("data-type");
        const cGenre = card.getAttribute("data-genre");
        const match = cType === type && cGenre === genre;
        card.setAttribute("data-is-match", match ? "true" : "false");
      });
    }

    // 最後に表示を更新
    updateDisplay();

    // ドロワー閉じる
    jQuery("#js-l-header__nav-drawer, #js-l-header__lines").removeClass(
      "is-checked",
    );
  });

  // --- もっと見るボタンのクリック ---
  if (btnMore) {
    btnMore.addEventListener("click", () => {
      currentDisplayCount += perPage;
      updateDisplay();
    });
  }

  // 初期実行：最初は全件を対象に15件表示
  cards.forEach((card) => card.setAttribute("data-is-match", "true"));
  updateDisplay();
});
