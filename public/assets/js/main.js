// ============ Sidebar Hover ============
var list = document.querySelectorAll(".navigation li");
function activeLink() {
  list.forEach(function (item) { item.classList.remove("hovered"); });
  this.classList.add("hovered");
}
list.forEach(function (item) { item.addEventListener("mouseover", activeLink); });

// ============ Menu Toggle ============
var toggle = document.querySelector(".toggle");
var navigation = document.querySelector(".navigation");
var main = document.querySelector(".main");
var overlay = document.getElementById("sidebarOverlay");
var isMobile = window.matchMedia("(max-width: 991px)").matches;

if (isMobile && navigation) {
  navigation.classList.remove("active");
  main.classList.remove("active");
}

toggle.onclick = function () {
  navigation.classList.toggle("active");
  main.classList.toggle("active");
  if (overlay) {
    if (navigation.classList.contains("active") && isMobile) {
      overlay.classList.add("active");
    } else {
      overlay.classList.remove("active");
    }
  }
};

if (overlay) {
  overlay.onclick = function () {
    navigation.classList.remove("active");
    main.classList.remove("active");
    overlay.classList.remove("active");
  };
}
