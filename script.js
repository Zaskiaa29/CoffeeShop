// script.js

document.addEventListener('DOMContentLoaded', function() {
    // Hanya berlaku di halaman form_kasir_sederhana.html
    const kasirForm = document.querySelector('form[action="proses_kasir_sederhana.php"]');
    if (!kasirForm) return;

    const qtyInputs = kasirForm.querySelectorAll('input[name^="qty"]');
    const tableBody = kasirForm.querySelector('table tbody');
    
    // Tambahkan baris Subtotal ke tabel (jika belum ada)
    let subtotalRow = tableBody.querySelector('#subtotal-row');
    if (!subtotalRow) {
        subtotalRow = document.createElement('tr');
        subtotalRow.id = 'subtotal-row';
        subtotalRow.innerHTML = `
            <td colspan="2"><b>TOTAL (Estimasi)</b></td>
            <td></td>
            <td id="estimated-subtotal">Rp 0</td>
        `;
        tableBody.appendChild(subtotalRow);
    }
    
    const estimatedSubtotalElement = document.getElementById('estimated-subtotal');

    function formatRupiah(number) {
        return "Rp " + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function calculateSubtotal() {
        let subtotal = 0;
        
        qtyInputs.forEach(input => {
            const row = input.closest('tr');
            if (row) {
                // Ambil harga dari kolom kedua (index 1)
                const priceCell = row.cells[1];
                let priceText = priceCell.textContent.trim();
                let price = parseInt(priceText.replace('.', '')); // Asumsi harga di HTML tanpa pemisah ribuan
                
                // Ambil kuantitas
                const qty = parseInt(input.value) || 0;
                
                if (!isNaN(price) && qty > 0) {
                    subtotal += price * qty;
                }
            }
        });
        
        estimatedSubtotalElement.textContent = formatRupiah(subtotal);
    }

    // Hitung subtotal saat halaman dimuat
    calculateSubtotal();

    // Tambahkan event listener untuk setiap input kuantitas
    qtyInputs.forEach(input => {
        input.addEventListener('input', calculateSubtotal);
        input.addEventListener('change', calculateSubtotal); // Untuk memastikan saat pakai panah
    });
});