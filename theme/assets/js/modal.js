// ======================
// JAVASCRIPT FOR MODAL
// ======================

const modalOpen = document.querySelectorAll(".preview-btn");
const modalBox = document.querySelector(".modal-wrapper");
const modalBg = document.querySelector(".modal-bg");
const modalClose = document.querySelector(".product-modal .modal-close");
const menuBox = document.querySelector(".bottom-header");
const headerMenuBg = document.querySelector(".menu-bg");

modalOpen.forEach((btn) => {
    btn.addEventListener("click", () => {
        modalBox.classList.add("modal-active");
        modalBg.classList.add("bg-active");
    });
    menuBox.classList.remove("menu-active");
    headerMenuBg.classList.remove("bg-active");
});

modalClose.addEventListener("click", () => {
    modalBox.classList.remove("modal-active");
    modalBg.classList.remove("bg-active");
});

modalBox.addEventListener("click", (e) => {
    if (!e.target.closest(".product-modal")) {
        modalBox.classList.remove("modal-active");
        modalBg.classList.remove("bg-active");
    }
});
