const tabBtns = document.querySelectorAll(".tabs button");
const tabBoxes = document.querySelectorAll(".tabs-wrapper > div");

// Default active
tabBtns[0].classList.add("active");
tabBoxes[0].classList.add("active-box");

tabBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
        const target = btn.dataset.btn;

        // Remove active classes
        tabBtns.forEach((item) => item.classList.remove("active"));
        tabBoxes.forEach((box) => box.classList.remove("active-box"));

        // Add active to current button
        btn.classList.add("active");

        // Show matching box
        document
            .querySelector(`[data-box="${target}"]`)
            .classList.add("active-box");
    });
});