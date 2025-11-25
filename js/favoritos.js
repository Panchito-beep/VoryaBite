function toggleFavorito(recetaId, btn) {
  const heart = btn.querySelector('i');
  btn.classList.toggle('activated');
  heart.classList.toggle('animate-heart');

  const accion = btn.classList.contains('activated') ? 'agregar' : 'eliminar';

  fetch('toggle_favorito.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `receta_id=${recetaId}&accion=${accion}`
  })
  .then(res => res.text())
  .then(data => {
    const post = btn.closest('.post');
    const feed = document.querySelector('.feed');

    if (accion === 'eliminar') {
      post.classList.add('fade-out');
      setTimeout(() => {
        post.remove();
        showToast('Receta eliminada de favoritos 💔');
        checkFeedEmpty(); // 👈 revisa si ya no quedan recetas
      }, 400);
    } else {
      showToast('Agregado a tus favoritos ❤️');
    }
  });
}

function checkFeedEmpty() {
  const feed = document.querySelector('.feed');
  if (feed && feed.children.length === 0) {
    const emptyMsg = document.createElement('div');
    emptyMsg.className = 'favoritos-info';
    emptyMsg.innerHTML = `
      <i class="fa-solid fa-heart"></i>
      <p>Aún no tienes recetas favoritas.<br>Agrega tus recetas preferidas 🍰</p>
    `;
    feed.replaceWith(emptyMsg);
  }
}

function showToast(msg) {
  const toast = document.getElementById('toast');
  toast.textContent = msg;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 2500);
}

// Modal funciones
function openLogoutModal() {
  document.body.classList.add('blur-active');
  document.getElementById('logoutModal').style.display = 'flex';
}
function closeLogoutModal() {
  const modal = document.getElementById('logoutModal');
  modal.classList.add('fade-out');
  setTimeout(() => {
    modal.style.display = 'none';
    modal.classList.remove('fade-out');
    document.body.classList.remove('blur-active');
  }, 300);
}


async function toggleFavorito(recetaId, btn) {
  const icon = btn.querySelector("i");

  // Si no hay sesión iniciada
  if (!recetaId) return;

  try {
    const response = await fetch("toggle_favorito.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: "receta_id=" + recetaId
    });

    const data = await response.json();

    if (data.success) {
      if (data.action === "added") {
        btn.classList.add("activated");
        icon.classList.add("fa-solid");
        icon.classList.remove("fa-regular");
        showToast("Añadido a favoritos ❤️");
      } else if (data.action === "removed") {
        btn.classList.remove("activated");
        icon.classList.remove("fa-solid");
        icon.classList.add("fa-regular");
        showToast("Eliminado de favoritos 💔");

        // Si estás en favoritos.php, eliminar del DOM
        const currentPage = window.location.pathname.split("/").pop();
        if (currentPage === "favoritos.php") {
          const post = btn.closest(".post");
          post.classList.add("fade-out");
          setTimeout(() => post.remove(), 400);
        }
      }
    } else {
      showToast("Error al actualizar favorito 😢");
    }
  } catch (error) {
    console.error("Error:", error);
    showToast("Ocurrió un error en el servidor ❌");
  }
}

// ✅ MENSAJE FLOTANTE
function showToast(msg) {
  const toast = document.getElementById("toast");
  toast.textContent = msg;
  toast.className = "toast show";
  setTimeout(() => (toast.className = "toast"), 3000);
}
