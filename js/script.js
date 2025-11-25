// Script para botones de "like"
const likeButtons = document.querySelectorAll('.btn-like');
likeButtons.forEach(button => {
  button.addEventListener('click', () => {
    button.classList.toggle('liked');
  });
});

// Función para mostrar/ocultar contraseña
function setupPasswordToggle(inputId, toggleId) {
  const passwordInput = document.getElementById(inputId);
  const toggleIcon = document.getElementById(toggleId);

  // Si no existe en esta página, no continúa
  if (!passwordInput || !toggleIcon) return;

  const lockIcon = passwordInput.parentElement.querySelector('.lock-icon');

  // Mostrar ícono de ojito al escribir
  passwordInput.addEventListener('input', function () {
    if (passwordInput.value.length > 0) {
      lockIcon.style.display = 'none';
      toggleIcon.style.display = 'block';
    } else {
      lockIcon.style.display = 'block';
      toggleIcon.style.display = 'none';
    }
  });

  // Cambiar tipo de input al hacer clic en el ojito
  toggleIcon.addEventListener('click', function () {
    const isPassword = passwordInput.getAttribute('type') === 'password';
    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

    toggleIcon.classList.toggle('bx-show');
    toggleIcon.classList.toggle('bx-hide');
  });
}

// Ejecutar para login y registro si existen
document.addEventListener("DOMContentLoaded", function () {
  setupPasswordToggle('password-login', 'togglePasswordLogin');
  setupPasswordToggle('password-register', 'togglePasswordRegister');
});



document.querySelectorAll('.post-buttons button:nth-child(2)').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('modalComentario').style.display = 'block';
      document.getElementById('modalOverlay').style.display = 'block';
    });
  });

  // Cerrar el modal
  function cerrarModal() {
    document.getElementById('modalComentario').style.display = 'none';
    document.getElementById('modalOverlay').style.display = 'none';
  }

  // Publicar (solo muestra en consola)
  document.querySelector('.enviar-comentario').addEventListener('click', () => {
    const comentario = document.querySelector('.modal-body textarea').value.trim();
    if (comentario) {
      console.log('Comentario enviado:', comentario);
      cerrarModal();
    }
  });

  function openLogoutModal() {
  const modal = document.getElementById('logoutModal');
  modal.classList.remove('fade-out'); // Por si se usó antes
  modal.style.display = 'flex';
}

function closeLogoutModal() {
  const modal = document.getElementById('logoutModal');
  modal.classList.add('fade-out');

  // Esperar animación antes de ocultar completamente
  setTimeout(() => {
    modal.style.display = 'none';
    modal.classList.remove('fade-out');
  }, 300); // duración debe coincidir con la animación (0.3s)
}

// Cerrar si se hace clic fuera
window.onclick = function (event) {
  const modal = document.getElementById('logoutModal');
  if (event.target === modal) {
    closeLogoutModal();
  }
};

// Cerrar con ESC
document.addEventListener('keydown', function (event) {
  if (event.key === 'Escape') {
    closeLogoutModal();
  }
});

//  MENÚ PEQUEÑO USUARIO APP
function toggleUserMenuMobile() {
  const menu = document.getElementById('userMenuMobile');
  menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

function closeUserMenuMobile() {
  document.getElementById('userMenuMobile').style.display = 'none';
}

// Cierra si se toca fuera del menú
window.addEventListener('click', function (e) {
  const menu = document.getElementById('userMenuMobile');
  if (menu.style.display === 'block' && !menu.contains(e.target) && !e.target.closest('.app-bottom-nav a')) {
    closeUserMenuMobile();
  }
});
