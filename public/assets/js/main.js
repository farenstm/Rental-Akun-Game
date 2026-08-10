// GameRent Interaction Scripts

document.addEventListener('DOMContentLoaded', () => {
    // Delete Confirmation
    const deleteBtns = document.querySelectorAll('.btn-confirm-delete');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const message = btn.dataset.confirm || 'Apakah Anda yakin ingin menghapus data ini?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // Rental Form Dynamic Total Price & Date Validator
    const startDateInput = document.getElementById('rental_start_date');
    const endDateInput = document.getElementById('rental_end_date');
    const totalPriceDisplay = document.getElementById('rental_total_price');
    const durationDisplay = document.getElementById('rental_duration_days');

    if (startDateInput && endDateInput && totalPriceDisplay) {
        const pricePerDay = parseFloat(startDateInput.dataset.price || 0);

        function updatePrice() {
            const startVal = startDateInput.value;
            const endVal = endDateInput.value;

            if (startVal && endVal) {
                const start = new Date(startVal);
                const end = new Date(endVal);

                if (end < start) {
                    durationDisplay.textContent = 'Tanggal pengembalian tidak valid!';
                    totalPriceDisplay.textContent = 'Rp 0';
                    return;
                }

                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) || 1;

                if (diffDays > 5) {
                    durationDisplay.innerHTML = `<span style="color:#ef4444">${diffDays} hari (Maksimal 5 hari!)</span>`;
                    totalPriceDisplay.textContent = 'Rp 0';
                    return;
                }

                const total = diffDays * pricePerDay;
                if (durationDisplay) {
                    durationDisplay.textContent = `${diffDays} Hari`;
                }
                totalPriceDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }
        }

        startDateInput.addEventListener('change', updatePrice);
        endDateInput.addEventListener('change', updatePrice);
    }
});
