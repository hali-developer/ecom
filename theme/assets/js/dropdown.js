const dropdowns = document.querySelectorAll(".category-products .dropdown");

dropdowns.forEach((dropdown) => {
  const button = dropdown.querySelector("button");
  const ul = dropdown.querySelector("ul");
  const items = dropdown.querySelectorAll("li");

  // First li active by default
  items[0].classList.add("li-active");

  // Toggle dropdown
  button.addEventListener("click", () => {
    const isActive = button.classList.contains("active-btn");

    // Remove active classes from all dropdowns
    dropdowns.forEach((drop) => {
      drop.querySelector("button").classList.remove("active-btn");
      drop.querySelector("ul").classList.remove("active");
    });

    // If already active then close it
    if (!isActive) {
      button.classList.add("active-btn");
      ul.classList.add("active");
    }
  });

  // Change button text when li clicked
  items.forEach((item) => {
    item.addEventListener("click", () => {
      button.textContent = item.textContent;

      // Remove active class from all li
      items.forEach((li) => {
        li.classList.remove("li-active");
      });

      // Add active class to clicked li
      item.classList.add("li-active");

      // Close dropdown after selection
      button.classList.remove("active-btn");
      ul.classList.remove("active");
    });
  });
});

// Optional: close dropdown when clicking outside
document.addEventListener("click", (e) => {
  if (!e.target.closest(".dropdown")) {
    dropdowns.forEach((dropdown) => {
      dropdown.querySelector("button").classList.remove("active-btn");
      dropdown.querySelector("ul").classList.remove("active");
    });
  }
});