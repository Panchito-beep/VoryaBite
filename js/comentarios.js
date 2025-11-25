    function toggleComments(btn) {
      const panel = btn.closest('.post').querySelector('.comment-panel');
      panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
    }

    async function enviarComentario(e, recetaId) {
      e.preventDefault();
      const input = e.target.querySelector('input');
      const texto = input.value.trim();
      if (!texto) return;

      const formData = new FormData();
      formData.append('receta_id', recetaId);
      formData.append('comentario', texto);

      const res = await fetch('guardar_comentario.php', { method: 'POST', body: formData });
      const data = await res.text();

      if (data === 'ok') {
        const lista = document.getElementById(`comentarios-${recetaId}`);
        const vacio = lista.querySelector('.vacio');
        if (vacio) vacio.remove(); // 👈 elimina “Aún no hay comentarios”
        const nuevo = document.createElement('div');
        nuevo.classList.add('comment');
        nuevo.innerHTML = `<strong>@<?= htmlspecialchars($usuario_nombre) ?></strong> ${texto}`;
        lista.prepend(nuevo);
        input.value = '';
      } else {
        alert('Error al comentar.');
      }
    }