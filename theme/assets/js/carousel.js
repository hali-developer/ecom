const slider = document.querySelector(".slider");
const slides = [...slider.querySelectorAll("div")];

const wrapper = document.querySelector(".slider-wrapper");
const thumbWrapper = document.querySelector(".paginated-slider");

let currentSlide = 0;

wrapper.style.width = "426px";
wrapper.style.overflow = "hidden";
wrapper.style.position = "relative";

slider.style.display = "flex";
slider.style.transition = "transform 0.7s ease";

slides.forEach((slide) => {
    slide.style.flex = "0 0 100%";
});

const thumbSlider = document.createElement("div");

thumbWrapper.appendChild(thumbSlider);

let visibleThumbs = 5;
const gap = 10;

let isMobile = window.innerWidth <= 992;

let thumbWidth = 0;
let thumbHeight = 0;

// =========================
// RESPONSIVE LAYOUT
// =========================

function updateLayout() {

    isMobile = window.innerWidth <= 992;

    // ======================
    // THUMBS COUNT
    // ======================

    if (window.innerWidth <= 360) {
        visibleThumbs = 3;
    }

    else if (window.innerWidth <= 476) {
        visibleThumbs = 4;
    }

    else if (window.innerWidth <= 576) {
        visibleThumbs = 3;
    }

    else if (window.innerWidth <= 768) {
        visibleThumbs = 4;
    }

    else {
        visibleThumbs = 5;
    }

    // ======================
    // MOBILE / TABLET
    // ======================

    if (isMobile) {

        // ==================
        // slider-wrapper
        // ==================

        wrapper.style.width = "100%";

        if (window.innerWidth <= 360) {
            wrapper.style.maxWidth = "280px";
        }

        else if (window.innerWidth <= 476) {
            wrapper.style.maxWidth = "256px";
        }

        else if (window.innerWidth <= 576) {
            wrapper.style.maxWidth = "260px";
        }

        else if (window.innerWidth <= 768) {
            wrapper.style.maxWidth = "280px";
        }

        else {
            wrapper.style.maxWidth = "426px";
        }

        // ==================
        // paginated-slider
        // ==================

        thumbWrapper.style.width = "100%";
        thumbWrapper.style.height = "80px";
        thumbWrapper.style.overflow = "hidden";

        if (window.innerWidth <= 360) {
            thumbWrapper.style.maxWidth = "280px";
        }

        else if (window.innerWidth <= 476) {
            thumbWrapper.style.maxWidth = "320px";
        }

        else if (window.innerWidth <= 576) {
            thumbWrapper.style.maxWidth = "260px";
        }

        else if (window.innerWidth <= 768) {
            thumbWrapper.style.maxWidth = "280px";
        }

        else {
            thumbWrapper.style.maxWidth = "426px";
        }

        thumbSlider.style.display = "flex";
        thumbSlider.style.flexDirection = "row";
        thumbSlider.style.gap = `${gap}px`;
        thumbSlider.style.transition = "transform 0.5s ease";

        thumbWidth =
            (thumbWrapper.offsetWidth - (gap * (visibleThumbs - 1))) /
            visibleThumbs;

        thumbHeight = 80;
    }

    // ======================
    // DESKTOP
    // ======================

    else {

        wrapper.style.width = "426px";
        wrapper.style.maxWidth = "";

        thumbWrapper.style.width = "90px";
        thumbWrapper.style.maxWidth = "";
        thumbWrapper.style.height = "478px";
        thumbWrapper.style.overflow = "hidden";

        thumbSlider.style.display = "flex";
        thumbSlider.style.flexDirection = "column";
        thumbSlider.style.gap = `${gap}px`;
        thumbSlider.style.transition = "transform 0.5s ease";

        thumbWidth = 90;

        thumbHeight =
            (478 - (gap * (visibleThumbs - 1))) /
            visibleThumbs;
    }

    updateThumbSizes();

    // Reset transform on resize
    thumbSlider.style.transform = "translate(0,0)";
}

// =========================
// UPDATE THUMB SIZE
// =========================

function updateThumbSizes() {

    thumbs.forEach((thumb) => {

        thumb.style.width = `${thumbWidth}px`;
        thumb.style.height = `${thumbHeight}px`;
        thumb.style.flexShrink = "0";
    });
}

// =========================
// INFINITE THUMBNAILS
// =========================

const allThumbSlides = [
    ...slides,
    ...slides.map((slide) => slide.cloneNode(true))
];

// =========================
// CREATE THUMBNAILS
// =========================

allThumbSlides.forEach((slide, index) => {

    const img = slide.querySelector("img");

    const thumbBox = document.createElement("div");
    const thumb = document.createElement("img");

    thumb.src = img.src;

    thumbBox.classList.add("paginated-img");
    thumbBox.style.cursor = "pointer";
    thumbBox.style.border = "2px solid transparent";
    thumbBox.style.display = "flex";
    thumbBox.style.alignItems = "center";
    thumbBox.style.justifyContent = "center";
    thumbBox.style.flexShrink = "0";

    thumb.style.objectFit = "cover";
    thumb.style.width = "100%";
    thumb.style.height = "100%";

    thumbBox.appendChild(thumb);
    thumbSlider.appendChild(thumbBox);

    const realIndex = index % slides.length;

    thumbBox.addEventListener("click", () => {

        currentSlide = realIndex;

        slider.style.transform =
            `translateX(-${currentSlide * 100}%)`;

        updateActiveThumb(realIndex);

        moveThumbSlider(index);
    });
});

const thumbs = [...thumbSlider.querySelectorAll("div")];

// =========================
// ACTIVE THUMB
// =========================

function updateActiveThumb(index) {

    thumbs.forEach((box) => {
        box.style.border = "2px solid transparent";
    });

    thumbs[index].style.border = "2px solid black";
}

// =========================
// MOVE THUMB SLIDER
// =========================

function moveThumbSlider(index) {

    const moveValue =
        index *
        ((isMobile ? thumbWidth : thumbHeight) + gap);

    if (isMobile) {

        thumbSlider.style.transform =
            `translateX(-${moveValue}px)`;

    } else {

        thumbSlider.style.transform =
            `translateY(-${moveValue}px)`;
    }

    // Infinite reset
    if (index >= slides.length) {

        setTimeout(() => {

            thumbSlider.style.transition = "none";

            const resetIndex = index % slides.length;

            const resetValue =
                resetIndex *
                ((isMobile ? thumbWidth : thumbHeight) + gap);

            if (isMobile) {

                thumbSlider.style.transform =
                    `translateX(-${resetValue}px)`;

            } else {

                thumbSlider.style.transform =
                    `translateY(-${resetValue}px)`;
            }

            setTimeout(() => {

                thumbSlider.style.transition =
                    "transform 0.5s ease";

            }, 50);

        }, 500);
    }
}

// =========================
// INIT
// =========================

updateLayout();
updateActiveThumb(0);

window.addEventListener("resize", updateLayout);

// =========================
// IMAGE ZOOM
// =========================

function zoom(e) {

     if (window.innerWidth <= 992) return;

    const zoomer = e.currentTarget;

    const offsetX =
        e.offsetX || e.touches[0].pageX;

    const offsetY =
        e.offsetY || e.touches[0].pageY;

    const x =
        offsetX / zoomer.offsetWidth * 100;

    const y =
        offsetY / zoomer.offsetHeight * 100;

    zoomer.style.backgroundPosition =
        `${x}% ${y}%`;
}

// FORM MODAL
const formModalBtn = document.querySelector(".product-detail .form-modal-btn")
const formModal = document.querySelector(".form-modal-wrapper");
const formModalBg = document.querySelector(".form-modal-bg");
const closeModalBtn = document.querySelector(".form-modal-wrapper .product-modal .modal-close");

formModalBtn.addEventListener("click", () => {
    formModal.classList.add("modal-active");
    formModalBg.classList.add("modal-bg-active");
})

closeModalBtn.addEventListener("click", () => {
    formModal.classList.remove("modal-active");
    formModalBg.classList.remove("modal-bg-active");
})

formModal.addEventListener("click", (e) => {
    if (!e.target.closest(".product-modal")) {
        formModal.classList.remove("modal-active");
        formModalBg.classList.remove("modal-bg-active");
    }
});
