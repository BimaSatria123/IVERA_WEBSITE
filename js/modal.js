// Buka/tutup modal lewat atribut data-*
// Buka  : <button data-modal-open="id-modal">
// Tutup : <button data-modal-close> atau klik area gelap / tekan Esc

function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove("hidden");
    modal.classList.add("flex");
}

function closeModal(modal) {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
}

document.addEventListener("click", function (e) {
    const opener = e.target.closest("[data-modal-open]");
    if (opener) {
        openModal(opener.dataset.modalOpen);
        return;
    }

    const closer = e.target.closest("[data-modal-close]");
    if (closer) {
        closeModal(closer.closest("[id^='modal-']"));
        return;
    }

    // klik di luar kotak modal (overlay)
    if (e.target.id && e.target.id.startsWith("modal-")) {
        closeModal(e.target);
    }
});

document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;
    document.querySelectorAll("[id^='modal-']").forEach(closeModal);
});
