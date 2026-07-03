window.addEventListener("load", function () {
  const l = document.getElementById("pageLoader");
  if (l) l.classList.add("hide");
});
setTimeout(function () {
  const l = document.getElementById("pageLoader");
  if (l) l.classList.add("hide");
}, 4000);

function toast(msg, icon = "success") {
  Swal.fire({
    toast: true,
    position: "top-end",
    icon: icon,
    title: msg,
    showConfirmButton: false,
    timer: 2200,
    timerProgressBar: true,
  });
}
function confirmDelete(callback) {
  Swal.fire({
    title: "Are you sure?",
    text: "This action cannot be undone.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#dc2626",
    cancelButtonColor: "#6b7280",
    confirmButtonText: "Yes, delete it",
  }).then((res) => {
    if (res.isConfirmed) callback();
  });
}
function checkAuth(d) {
  if (d && d.message === "Session expired. Please sign in again.") {
    window.location.href = "login.php";
    return true;
  }
  if (d && d.message === "Access denied.") {
    toast(d.message, "error");
    return true;
  }
  return false;
}
function filterTable(bodyId, query) {
  const rows = document.querySelectorAll(`#${bodyId} tr`);
  query = query.toLowerCase();
  rows.forEach((row) => {
    row.style.display = row.innerText.toLowerCase().includes(query)
      ? ""
      : "none";
  });
}
function openModal(id) {
  const bg = document.getElementById(id);
  bg.style.display = "flex";
  gsap.fromTo(
    bg.querySelector(".modal"),
    { opacity: 0, y: 16, scale: 0.97 },
    { opacity: 1, y: 0, scale: 1, duration: 0.3, ease: "power2.out" },
  );
}
function closeModal(id) {
  const bg = document.getElementById(id);
  gsap.to(bg.querySelector(".modal"), {
    opacity: 0,
    y: 16,
    scale: 0.97,
    duration: 0.2,
    onComplete: () => (bg.style.display = "none"),
  });
}

const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");
const menuBtn = document.getElementById("menuBtn");
if (menuBtn) {
  menuBtn.addEventListener("click", () => {
    sidebar.classList.add("open");
    overlay.classList.add("show");
  });
  overlay.addEventListener("click", () => {
    sidebar.classList.remove("open");
    overlay.classList.remove("show");
  });
}
