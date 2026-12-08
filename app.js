document.addEventListener("DOMContentLoaded", function () {
    const alerts = document.querySelectorAll(".auto-hide");
    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = "0.4s ease";
            alert.style.opacity = "0";
            alert.style.transform = "translateY(-8px)";
            setTimeout(() => {
                alert.remove();
            }, 400);
        }, 3000);
    });
});
// highlight jawaban yang dipilih
document.querySelectorAll('.opsi input').forEach((radio) => {
    radio.addEventListener('change', function () {
        // reset semua opsi dalam soal yang sama
        let name = this.name;
        document.querySelectorAll(`input[name="${name}"]`).forEach(r => {
            r.closest('.opsi').classList.remove('active');
        });

        this.closest('.opsi').classList.add('active');
        updateProgress();
    });
});

// update progress
function updateProgress() {
    let answered = document.querySelectorAll('input[type=radio]:checked').length;
    document.getElementById("progressText").innerText =
        answered + " / " + totalSoal + " soal dijawab";
}

// jalankan saat load
updateProgress();
// pindah ke soal berikutnya otomatis
document.querySelectorAll('.opsi input').forEach((radio) => {
    radio.addEventListener('change', function () {
        let currentCard = this.closest('.soal-card');
        let nextCard = currentCard.nextElementSibling;

        if (nextCard && nextCard.classList.contains('soal-card')) {
            nextCard.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    });
});
// cegah keluar halaman
window.onbeforeunload = function () {
    return "Yakin ingin keluar? Ujian akan terganggu.";
};