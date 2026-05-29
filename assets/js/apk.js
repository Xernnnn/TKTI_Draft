document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("liveSearch");
    
    // Proteksi jika input search tidak ada di layar
    if (searchInput) {
        searchInput.addEventListener("input", function(e) {
            const keyword = e.target.value.toLowerCase().trim();
            const cards = document.querySelectorAll(".card-wisata");
            const counter = document.getElementById("cardCounter");
            let visibleCount = 0;

            cards.forEach(card => {
                const nama = card.getAttribute("data-nama");
                const lokasi = card.getAttribute("data-lokasi");

                if (nama.includes(keyword) || lokasi.includes(keyword)) {
                    card.style.display = "flex";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            // Update badge counter
            counter.textContent = visibleCount + " Ditampilkan";
        });
    }
});