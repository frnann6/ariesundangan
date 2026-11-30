const params = new URLSearchParams(window.location.search);
const namaTamu = params.get("to");

const tujuan = document.getElementById("namaTamu");

// Hanya timpa teks jika ada parameter ?to=, supaya teks bawaan
// (mis. "Nama Tamu") tidak ikut terhapus saat tanpa parameter.
if (tujuan && namaTamu && namaTamu.trim() !== "") {
    tujuan.textContent = namaTamu;
}
