async function toggleFavorito(btn) {
  const post = btn.closest(".post");
  const recetaId = post.dataset.recetaId;
  const icon = btn.querySelector("i");

  icon.classList.add("sparkle");

  const res = await fetch("toggle_favorito.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ receta_id: recetaId })
  });
  const data = await res.json();

  setTimeout(() => icon.classList.remove("sparkle"), 600);

  if (data.status === "added") {
    btn.classList.add("activated");
    showToast("💖 Guardado en tus favoritos");
  } else if (data.status === "removed") {
    btn.classList.remove("activated");
    showToast("💔 Eliminado de tus favoritos");
    // Si estamos en la página de favoritos, quita la receta visualmente
    if (window.location.pathname.includes("favoritos.php")) {
      post.style.transition = "opacity 0.4s ease";
      post.style.opacity = "0";
      setTimeout(() => post.remove(), 400);
    }
  }
}

function showToast(msg) {
  const toast = document.createElement("div");
  toast.className = "toast";
  toast.textContent = msg;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 2000);
}

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".btn-like").forEach(btn => {
    btn.addEventListener("click", () => toggleFavorito(btn));
  });
});