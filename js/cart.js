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
