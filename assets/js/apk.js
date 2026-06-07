console.log("APP.JS BERHASIL DIMUAT");

document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("liveSearch");
    const filterKota = document.getElementById("filterKota");
    const counter = document.getElementById("cardCounter");

if (!searchInput || !filterKota || !counter) {
    return;
}
    function filterWisata() {

        const keyword = searchInput.value.toLowerCase().trim();
        const kotaDipilih = filterKota.value.toLowerCase();

        const cards = document.querySelectorAll(".card-wisata");

        let visibleCount = 0;

        cards.forEach(card => {

            const nama = card.dataset.nama;
            const lokasi = card.dataset.lokasi;
            const kota = card.dataset.kota;

            const cocokKeyword =
                nama.includes(keyword) ||
                lokasi.includes(keyword);

            const cocokKota =
                kotaDipilih === "" ||
                kota.includes(kotaDipilih);

            if (cocokKeyword && cocokKota) {

                card.style.display = "flex";
                visibleCount++;

            } else {

                card.style.display = "none";

            }

        });

        counter.textContent = visibleCount + " Ditampilkan";
    }

    if (searchInput) {
        searchInput.addEventListener("input", filterWisata);
    }

    if (filterKota) {
        filterKota.addEventListener("change", filterWisata);
    }

});