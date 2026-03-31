document.addEventListener("DOMContentLoaded", function () {

  const drawer = document.getElementById("drawer");
  const drawerPrice = document.getElementById("drawerPrice");

  const closeBtn = document.getElementById("closeDrawer");
  const closeBtnPrice = document.getElementById("closeDrawerPrice");

  function openDrawer() {
    if (!drawer) return;
    drawer.style.display = "flex";
    requestAnimationFrame(() => {
      drawer.style.transform = "translateX(0)";
    });
  }

  function closeDrawer() {
    if (!drawer) return;
    drawer.style.transform = "translateX(100%)";
    setTimeout(() => {
      drawer.style.display = "none";
    }, 300);
  }

  function openDrawerPrice() {
    if (!drawerPrice) return;
    drawerPrice.style.display = "flex";
    requestAnimationFrame(() => {
      drawerPrice.style.transform = "translateX(0)";
    });
  }

  function closeDrawerPrice() {
    if (!drawerPrice) return;
    drawerPrice.style.transform = "translateX(100%)";
    setTimeout(() => {
      drawerPrice.style.display = "none";
    }, 300);
  }

  // Event delegation
  document.addEventListener("click", function (e) {

    const target = e.target.closest("[id]");

    if (!target) return;

    if (target.id.startsWith("openDrawerPrice")) {
      e.preventDefault();
      openDrawerPrice();
    }

    if (target.id.startsWith("openDrawer")) {
      e.preventDefault();
      openDrawer();
    }

  });

  if (closeBtn) closeBtn.addEventListener("click", closeDrawer);
  if (closeBtnPrice) closeBtnPrice.addEventListener("click", closeDrawerPrice);

});