//カート内に商品が追加時のみアイコンを出す
const floatingCart = document.querySelector(".js-cart-floating");
const addButtons = document.querySelectorAll(".js-add-cart");

addButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    floatingCart.classList.add("is-show");
  });
});

//ギフトモーダルの出現時のタイトル取得
let currentGiftCard = null;

document.querySelectorAll(".js-add-cart").forEach((btn) => {
  btn.addEventListener("click", function () {
    const card = btn.closest(".js-card");

    if (!card) return;

    /* ギフト判定 */
    if (card.dataset.gift === "true") {
      currentGiftCard = card;

      const title = card.dataset.name;

      document.querySelector(".js-gift-title").textContent = title;

      document.querySelector(".js-gift-modal").classList.add("is-open");

      return;
    }

    /* 通常商品 */
    addCart(card);
  });
});

//ギフトモーダルテキストエリアの文字制限
const giftTextarea = document.querySelector(".js-gift-text");
const limitText = document.querySelector(".gift-modal__message-character-limit");

if (giftTextarea && limitText) {
  giftTextarea.addEventListener("input", () => {
    let length = giftTextarea.value.length;

    /* 150文字制限 */
    if (length > 150) {
      giftTextarea.value = giftTextarea.value.slice(0, 150);
      length = 150;
    }

    limitText.textContent = `${length}/150文字`;
  });
}