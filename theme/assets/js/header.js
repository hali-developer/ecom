const menuBtn = document.querySelector(".menu-btn");
const menu = document.querySelector(".bottom-header");
const closeBtn = document.querySelector(".close-btn");
const menuBg = document.querySelector(".menu-bg");
const parentLi = document.querySelectorAll(".bottom-header > ul > li:has( > ul)");
const parentUl = document.querySelectorAll(".bottom-header > ul > li > ul");
const childLi = document.querySelectorAll(".bottom-header ul ul > li:has( > ul)");
const childUL = document.querySelectorAll(".bottom-header ul ul ul");
const productModalBox = document.querySelector(".modal-wrapper");
const productModalBg = document.querySelector(".modal-bg");

menuBtn.addEventListener("click", () => {
    menu.classList.add("menu-active");
    menuBg.classList.add("bg-active");
    if(productModalBox) {
        productModalBox.classList.remove("modal-active");
    }
    if(productModalBg) {
        productModalBg.classList.remove("bg-active");
    }
});

closeBtn.addEventListener("click", () => {
    menu.classList.remove("menu-active");
    menuBg.classList.remove("bg-active");
    parentLi.forEach((li) => {
        li.classList.remove("active");
    });
    parentUl.forEach((ul) => {
        ul.classList.remove('active');
    });
    childLi.forEach((li) => { 
        li.classList.remove('active');
    });
    childUL.forEach((ul) => {
        ul.classList.remove('active');
    });
});

menuBg.addEventListener("click", () => {
    menu.classList.remove("menu-active");
    menuBg.classList.remove("bg-active");
    parentLi.forEach((li) => {
        li.classList.remove("active");
    });
    parentUl.forEach((ul) => {
        ul.classList.remove('active');
    });
    childLi.forEach((li) => { 
        li.classList.remove('active');
    });
    childUL.forEach((ul) => {
        ul.classList.remove('active');
    });
});
 

// SVG ICON
const arrowSvg = `
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24">
    <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
`;

parentLi.forEach((li) => {

    const subMenu = li.querySelector(":scope > ul");

    const btn = document.createElement("button");
    btn.classList.add("submenu-btn");
    btn.innerHTML = arrowSvg;

    li.appendChild(btn);

    btn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();

        parentLi.forEach((otherLi) => {

            if (otherLi !== li) {
                otherLi.classList.remove("active");

                const otherUl = otherLi.querySelector(":scope > ul");
                otherUl?.classList.remove("active");

                otherLi.querySelectorAll(".active").forEach((el) => {
                    el.classList.remove("active");
                });
            }
        });

        li.classList.toggle("active");
        subMenu.classList.toggle("active");

        childLi.forEach((li) => { 
            li.classList.remove('active');
        });

        childUL.forEach((ul) => {
            ul.classList.remove('active');
        });
        
    });
});


childLi.forEach((li) => {

    const subMenu = li.querySelector(":scope > ul");

    const btn = document.createElement("button");
    btn.classList.add("submenu-btn");
    btn.innerHTML = arrowSvg;

    li.appendChild(btn);

    btn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();

        const siblingChildLi = li.parentElement.querySelectorAll(":scope > li");

        siblingChildLi.forEach((sibling) => {

            if (sibling !== li) {
                sibling.classList.remove("active");

                const siblingUl = sibling.querySelector(":scope > ul");
                siblingUl?.classList.remove("active");
            }
        });

        li.classList.toggle("active");
        subMenu.classList.toggle("active");
    });
});

const backToTopBtn = document.querySelector(".back-top");
const mobileBottomBar = document.querySelector(".mobile-fixed-bar");
window.addEventListener("scroll", () => {
  if (window.scrollY > 200) {
    backToTopBtn.classList.add("visible");
    mobileBottomBar.classList.add("bar-active")
  } else {
    backToTopBtn.classList.remove("visible");
    mobileBottomBar.classList.remove("bar-active");
  }
  
});


// <!-- JAVASCRIPT TO PREVENT PASSING OF ID OR # IN URL -->
document.addEventListener("DOMContentLoaded", function () {
    const hashLinks = document.querySelectorAll('a[href="#"]');

    hashLinks.forEach(link => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
        });
    });
});
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function (e) {
            const targetId = this.getAttribute("href");

            // ignore empty hashes
            if (targetId === "#") return;

            const targetEl = document.querySelector(targetId);

            if (targetEl) {
                e.preventDefault();

                targetEl.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });

                // remove hash if browser adds it anyway
                history.replaceState(null, "", window.location.pathname);
            }
        });
    });
});