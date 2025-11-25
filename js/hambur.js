function openLogoutModal() {
  const modal = document.getElementById('logoutModal');
  modal.classList.remove('fade-out');
  modal.style.display = 'flex';
  document.body.classList.add('blur-active'); // activa blur en el fondo
}

function closeLogoutModal() {
  const modal = document.getElementById('logoutModal');
  modal.classList.add('fade-out');
  setTimeout(() => {
    modal.style.display = 'none';
    modal.classList.remove('fade-out');
    document.body.classList.remove('blur-active'); // quita blur
  }, 300);
}

// Cerrar si se hace clic fuera
window.onclick = function (event) {
  const modal = document.getElementById('logoutModal');
  if (event.target === modal) {
    closeLogoutModal();
  }
};

  // Activar el botón seleccionado
  document.querySelectorAll('.menu li').forEach(li => {
    li.addEventListener('click', () => {
      document.querySelectorAll('.menu li').forEach(x => x.classList.remove('active'));
      li.classList.add('active');
    });
  });