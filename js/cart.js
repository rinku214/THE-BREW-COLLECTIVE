/* ==========================
cart状態
========================== */
let cart = JSON.parse(localStorage.getItem("cart")) || [];

/* ==========================
cart状態保存関数
========================== */
function saveCart() {
  localStorage.setItem("cart", JSON.stringify(cart));
}

/* ==========================
UI取得
========================== */
const floatingCart = document.querySelector(".js-cart-floating");
const giftModal = document.querySelector(".js-gift-modal");
const giftTitle = document.querySelector(".js-gift-title");
const cartModal = document.querySelector(".js-cart-modal");

const body = document.querySelector("body");
const html = document.querySelector("html");

/* ==========================
cartが空かチェック
========================== */
function checkCartEmpty() {
  if (cart.length === 0) {
    cartModal?.classList.remove("is-open");
    floatingCart?.classList.remove("is-show");
  }
}

/* ==========================
フローティング表示制御
========================== */
function updateCartUI() {
  if (!floatingCart) return;

  const cartModal = document.querySelector(".js-cart-modal");
  const isOpen = cartModal?.classList.contains("is-open");

  if (cart.length > 0 && !isOpen) {
    floatingCart.classList.add("is-show");
  } else {
    floatingCart.classList.remove("is-show");
  }
}

/* ==========================
カート描画
========================== */
function renderCart() {
  const container = document.querySelector(".js-cart-items");
  if (!container) return;

  container.innerHTML = "";

  cart.forEach((item) => {
    container.insertAdjacentHTML(
      "beforeend",
      `
      <div class="cart-item" data-id="${item.id}">

        <div class="order-modal__content-title">
          ${item.name}
        </div>

        <div class="order-modal__content-category">
          ${item.category || "NoCategory"}
        </div>

        ${
          item.gift && item.message
            ? `
          <div class="cart-item__message">
            "${item.message}"
          </div>
        `
            : ""
        }

        <div class="p-order-modal__content-bottom">

          <div class="p-order-modal__content-number-of-products">

            <button class="js-count-minus p-order-modal__content-number-of-products-minus">−</button>

            <div>
              ${item.count}
            </div>

            <button class="js-count-plus p-order-modal__content-number-of-products-puls">＋</button>

          </div>

          <div>
            ￥${item.price * item.count}
          </div>

        </div>

      </div>
      `,
    );
  });

  updateCartTotal();
  updateCartCount();
}

/* ==========================
カート商品数更新
========================== */
function updateCartCount() {
  const cartCountEl = document.querySelector(".js-cart-count");
  const badges = document.querySelectorAll(".js-cart-badge");

  let total = 0;

  cart.forEach((item) => {
    total += item.count;
  });

  /* モーダル側 */
  if (cartCountEl) {
    cartCountEl.textContent = `${total}点の商品`;
  }

  /* ==========================
  バッジ表示制御（複数対応）
  ========================== */
  badges.forEach((badge) => {
    if (total > 0) {
      badge.textContent = total;
      badge.classList.add("is-show");
    } else {
      badge.classList.remove("is-show");
    }
  });
}

/* ==========================
カート追加処理
========================== */
function addCart(item) {
  const exist = cart.find((c) => c.id === item.id);

  if (exist) {
    exist.count++;
  } else {
    cart.push({
      ...item,
      count: 1,
    });
  }

  updateCartUI();
  renderCart();
  saveCart();
}

/* ==========================
ギフトモーダル
========================== */
let currentGiftCard = null;

function openGiftModal(card) {
  currentGiftCard = card;

  if (giftTitle) {
    giftTitle.textContent = card.dataset.name;
  }

  body?.classList.add("is-open");
  html?.classList.add("is-open");

  giftModal?.classList.add("is-open");
}

/* ==========================
カード追加ボタン
========================== */
document.querySelectorAll(".js-add-cart").forEach((btn) => {
  btn.addEventListener("click", () => {
    const card = btn.closest(".js-card");
    if (!card) return;

    /* ギフト判定 */
    if (card.dataset.gift === "true") {
      openGiftModal(card);
      return;
    }

    const item = {
      id: card.dataset.id,
      name: card.dataset.name,
      price: Number(card.dataset.price),
      type: card.dataset.type,
      category: card.dataset.category,
      gift: false,
    };

    addCart(item);
  });
});

/* ==========================
ギフト文字数カウント
========================== */
const giftTextarea = document.querySelector(".js-gift-text");
const limitText = document.querySelector(
  ".p-gift-modal__message-character-limit",
);

if (giftTextarea && limitText) {
  giftTextarea.addEventListener("input", () => {
    let length = giftTextarea.value.length;

    // 150文字を超えたら切り捨て
    if (length > 150) {
      giftTextarea.value = giftTextarea.value.slice(0, 150);
      length = 150;
    }

    limitText.textContent = `${length}/150文字`;
  });
}

/* ==========================
ギフト → cart追加
========================== */
const giftAddBtn = document.querySelector(".js-gift-add");
const giftCancelBtn = document.querySelector(".js-gift-cancel");

const DEFAULT_GIFT_MESSAGE = "あなたにとってこの一年がいい年になりますように";

giftAddBtn?.addEventListener("click", () => {
  if (!currentGiftCard) return;

  const textarea = document.querySelector(".js-gift-text");
  const message = textarea.value.trim() || DEFAULT_GIFT_MESSAGE;

  const item = {
    id: currentGiftCard.dataset.id,
    name: currentGiftCard.dataset.name,
    price: Number(currentGiftCard.dataset.price),
    type: currentGiftCard.dataset.type || "gift",
    gift: true,
    message: message,
  };

  addCart(item);

  body.classList.remove("is-open");
  html.classList.remove("is-open");

  giftModal.classList.remove("is-open");
  textarea.value = "";
  currentGiftCard = null;
});

/* ==========================
背景（bodyの擬似要素）をクリックして閉じる
========================== */
body?.addEventListener("click", (e) => {
  // もしモーダルが開いていないなら何もしない
  if (!body.classList.contains("is-open")) return;

  // クリックされたターゲットが body かどうかを判定
  // (モーダルの中身をクリックした場合は e.target が別の要素になるため)
  if (e.target === body) {
    // キャンセルボタンと同じ処理を実行
    giftCancelBtn?.click();
  }
});

/* ==========================
ギフトカードモーダルキャンセル処理
========================== */
giftCancelBtn?.addEventListener("click", () => {
  /* モーダル閉じる */

  body.classList.remove("is-open");
  html.classList.remove("is-open");

  giftModal.classList.remove("is-open");

  /* 入力リセット */
  const textarea = document.querySelector(".js-gift-text");
  if (textarea) textarea.value = "";

  /* 状態リセット */
  currentGiftCard = null;

  /* 文字数表示リセット */
  const limitText = document.querySelector(
    ".gift-modal__message-character-limit",
  );
  if (limitText) {
    limitText.textContent = "0/150文字";
  }
});

/* ==========================
カートモーダル開閉
========================== */
const openCartBtn = document.querySelector(".js-cart-floating");
const closeCartBtn = document.querySelector(".js-close-cart");

openCartBtn?.addEventListener("click", () => {
  cartModal.classList.add("is-open");

  updateCartUI(); // ←追加
});

closeCartBtn?.addEventListener("click", () => {
  cartModal.classList.remove("is-open");

  updateCartUI(); // ←ここが超重要
});

/* ==========================
カート内 + -
========================== */
document.querySelector(".js-cart-items")?.addEventListener("click", (e) => {
  const itemEl = e.target.closest(".cart-item");
  if (!itemEl) return;

  const id = itemEl.dataset.id;
  const item = cart.find((c) => c.id === id);
  if (!item) return;

  /* + */
  if (e.target.closest(".js-count-plus")) {
    item.count++;
  }

  /* - */
  if (e.target.closest(".js-count-minus")) {
    item.count--;

    if (item.count <= 0) {
      cart = cart.filter((c) => c.id !== id);
    }
  }

  renderCart();
  updateCartUI();
  checkCartEmpty();
  saveCart();
});

/* ==========================
金額計算
========================== */
function updateCartTotal() {
  const subtotalEl = document.querySelector(".js-cart-subtotal");
  const taxEl = document.querySelector(".js-cart-tax");
  const totalEl = document.querySelector(".js-cart-total");

  if (!subtotalEl || !taxEl || !totalEl) return;

  /* 小計 */
  let subtotal = 0;

  cart.forEach((item) => {
    subtotal += item.price * item.count;
  });

  /* 税 */
  const tax = Math.floor(subtotal * 0.1);

  /* 合計 */
  const total = subtotal + tax;

  subtotalEl.textContent = `￥${subtotal.toLocaleString()}`;
  taxEl.textContent = `￥${tax.toLocaleString()}`;
  totalEl.textContent = `￥${total.toLocaleString()}`;
}

/* ==========================
カート全削除
========================== */
const cartClearBtn = document.querySelector(".js-cart-clear");

if (cartClearBtn) {
  cartClearBtn.addEventListener("click", () => {
    /* 確認ダイアログ */
    const isDelete = confirm("カートの中身をすべて削除しますか？");

    if (!isDelete) return;

    /* 配列を空 */
    cart = [];

    saveCart(); // ←localStorageも更新

    /* UI更新 */
    renderCart();
    updateCartUI();
    checkCartEmpty();

    /* モーダル閉じる */
    cartModal?.classList.remove("is-open");
  });
}

/* ==========================
初期表示（保存データ復元）
========================== */
document.addEventListener("DOMContentLoaded", () => {
  renderCart();
  updateCartUI();
  updateCartCount();
  checkCartEmpty();
});

const orderBtn = document.querySelector(
  ".p-order-modal__content-button--confirmed",
);

orderBtn?.addEventListener("click", () => {
  if (cart.length === 0) return;

  /* 注文ID生成 */
  const orderId = Math.floor(Math.random() * 900000 + 100000);

  alert(`ご注文ありがとうございました\n注文ID：${orderId}`);

  /* カート初期化 */
  cart = [];
  saveCart();
  renderCart();
  updateCartUI();
  checkCartEmpty();
});
