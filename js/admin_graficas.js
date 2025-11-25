// === CONFIGURACIÓN GLOBAL ===
Chart.defaults.font.family = "'Poppins', sans-serif";
Chart.defaults.font.size = 13;
Chart.defaults.color = "#333";
Chart.defaults.responsive = true;
Chart.defaults.maintainAspectRatio = false;

// === FUNCIÓN PARA MEJORAR NITIDEZ EN PANTALLAS HD ===
function ajustarResolucionCanvas(canvas) {
  const ctx = canvas.getContext("2d");
  const ratio = window.devicePixelRatio || 1;
  canvas.width = canvas.clientWidth * ratio;
  canvas.height = canvas.clientHeight * ratio;
  ctx.scale(ratio, ratio);
}

// === AJUSTE DE RESOLUCIÓN ANTES DE DIBUJAR ===
ajustarResolucionCanvas(document.getElementById("chartRecetas"));
ajustarResolucionCanvas(document.getElementById("chartUsuarios"));

// === GRAFICO 1: Recetas más populares ===
new Chart(document.getElementById("chartRecetas"), {
  type: "bar",
  data: {
    labels: recetasLabels,
    datasets: [
      {
        label: "Likes por receta",
        data: recetasLikes,
        backgroundColor: "#c7a17a",
        borderRadius: 8,
        borderSkipped: false
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: "#333",
        titleColor: "#fff",
        bodyColor: "#fff",
        borderColor: "#c7a17a",
        borderWidth: 1
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        grid: { color: "#eee" },
        ticks: { stepSize: 1 }
      },
      x: {
        grid: { display: false }
      }
    }
  }
});

// === GRAFICO 2: Usuarios más activos ===
new Chart(document.getElementById("chartUsuarios"), {
  type: "pie",
  data: {
    labels: usuariosLabels,
    datasets: [
      {
        label: "Recetas publicadas",
        data: usuariosRecetas,
        backgroundColor: [
          "#c7a17a",
          "#e4c9a3",
          "#f5d7b0",
          "#b78d68",
          "#f0bfa2"
        ],
        borderWidth: 2,
        borderColor: "#fff"
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        position: "bottom",
        labels: { padding: 15 }
      }
    }
  }
});
