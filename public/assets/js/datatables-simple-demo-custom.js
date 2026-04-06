// datatables-simple-demo.js
// Script ini dijalankan SETELAH simple-datatables library diload
// Pastikan file ini ada di: public/assets/js/datatables-simple-demo.js

window.addEventListener('DOMContentLoaded', event => {
    const dataTable = document.getElementById('datatablesSimple');
    if (dataTable) {
        new simpleDatatables.DataTable(dataTable, {
            // Konfigurasi sesuai simple-datatables v7
            perPage: 10,
            perPageSelect: [5, 10, 15, 25, 50],
            labels: {
                placeholder: "Search...",
                perPage: "{select} entries per page",
                noRows: "No entries found",
                info: "Showing {start} to {end} of {rows} entries",
            }
        });
    }
});
