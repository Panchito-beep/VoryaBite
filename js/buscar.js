document.querySelector(".search-form").addEventListener("submit", e => e.preventDefault());

const searchInput = document.getElementById("search");
const resultsContainer = document.querySelector(".results");
const recetaCards = document.querySelectorAll(".receta-card");
const userCards = document.querySelectorAll(".user-card");
const noResults = document.querySelector(".no-results");

searchInput.addEventListener("input", function() {
    const query = this.value.trim().toLowerCase();

    if (!query) {
        recetaCards.forEach(c => c.style.display = "none");
        userCards.forEach(c => c.style.display = "none");
        resultsContainer.classList.remove("active");
        noResults.style.display = "none";
        return;
    }

    resultsContainer.classList.add("active");

    let anyVisible = false;

    recetaCards.forEach(card => {
        const nombre = card.dataset.nombre;
        if (nombre.includes(query)) {
            card.style.display = "flex";
            anyVisible = true;
        } else {
            card.style.display = "none";
        }
    });

    userCards.forEach(card => {
        const username = card.dataset.username;
        if (username.includes(query)) {
            card.style.display = "flex";
            anyVisible = true;
        } else {
            card.style.display = "none";
        }
    });

    noResults.style.display = anyVisible ? "none" : "block";
});