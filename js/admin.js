function openLogoutModal() {
  document.body.classList.add('blur-active');
  const modal = document.getElementById('logoutModal');
  modal.classList.remove('fade-out');
  modal.style.display = 'flex';
}

function closeLogoutModal() {
  document.body.classList.remove('blur-active');
  const modal = document.getElementById('logoutModal');
  modal.classList.add('fade-out');
  setTimeout(() => {
    modal.style.display = 'none';
    modal.classList.remove('fade-out');
  }, 300);
}

window.onclick = function (event) {
  const modal = document.getElementById('logoutModal');
  if (event.target === modal) closeLogoutModal();
};

document.addEventListener('keydown', function (event) {
  if (event.key === 'Escape') closeLogoutModal();
});


function toggleUserMenu(e) {
  e.preventDefault();
  const popup = document.getElementById("userPopup");
  popup.style.display = (popup.style.display === "block") ? "none" : "block";
}

window.addEventListener("click", (e) => {
  const popup = document.getElementById("userPopup");
  const trigger = document.querySelector(".mobile-user a");
  if (popup && popup.style.display === "block" && !popup.contains(e.target) && !trigger.contains(e.target)) {
    popup.style.display = "none";
  }
});
