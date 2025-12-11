// Import CSS
import './styles/app.css';

// Import libraries
import Chart from 'chart.js/auto';
import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';

// Optional log to confirm everything loads
console.log('PawPrint frontend loaded with Chart.js and DataTables!');

// Initialize DataTables safely
document.addEventListener('DOMContentLoaded', function () {
    const tables = document.querySelectorAll('table');
    tables.forEach(table => {
        const hasHeaders = table.querySelectorAll('thead th').length > 0;
        if (hasHeaders) {
            new DataTable(table, {
                paging: true,
                searching: true,
                ordering: true,
                info: true
            });
        }
    });
});
