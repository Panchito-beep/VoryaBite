const searchInput = document.getElementById('searchInput');
const userList = document.getElementById('userList');
const allUsers = Array.from(userList.children);

searchInput.addEventListener('input', function() {
  const query = this.value.toLowerCase();

  userList.innerHTML = '';

  if(query === ''){
    allUsers.forEach(u => userList.appendChild(u));
  } else {
    const filtered = allUsers.filter(u => 
      u.querySelector('.user-info strong').textContent.toLowerCase().includes(query) ||
      u.querySelector('.user-info span').textContent.toLowerCase().includes(query)
    );
    filtered.forEach(u => userList.appendChild(u));
  }
});

function editarUsuario(id){
  window.location.href = "editar_usuario.php?id=" + id;
}

function eliminarUsuario(id){
  if(confirm("¿Seguro que deseas eliminar este usuario?")){
    window.location.href = "eliminar_usuario.php?id=" + id;
  }
}