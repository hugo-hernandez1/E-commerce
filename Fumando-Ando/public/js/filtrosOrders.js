document.addEventListener('DOMContentLoaded', function() {
    const filterUser = document.getElementById('filterUser');
    const filterDateFrom = document.getElementById('filterDateFrom');
    const filterDateTo = document.getElementById('filterDateTo');
    const filterStatus = document.getElementById('filterStatus');
    const orderRows = document.querySelectorAll('.order-row');

    filterUser.addEventListener('input', filterOrders); // Cambiado el evento a 'input'

    filterDateFrom.addEventListener('change', filterOrders);
    filterDateTo.addEventListener('change', filterOrders);
    filterStatus.addEventListener('change', filterOrders);

    function filterOrders() {
        const userFilter = filterUser.value.toLowerCase(); // Obtener el valor del filtro de usuario

        const dateFrom = filterDateFrom.value;
        const dateTo = filterDateTo.value;
        const status = filterStatus.value;

        orderRows.forEach(row => {
            const orderUser = (row.querySelector('.order-user')?.dataset.user || '').toLowerCase(); // Obtener el nombre de usuario de la fila del pedido
            const orderEmail = (row.querySelector('.order-user')?.textContent || '').toLowerCase(); // Obtener el correo electrónico de la fila del pedido
            const orderDate = row.querySelector('.order-created-at')?.dataset.createdAt || '';
            const orderStatus = row.querySelector('.order-status')?.dataset.status || '';
            
            const showByUser = !userFilter || orderUser.includes(userFilter) || orderEmail.includes(userFilter); // Verificar si el nombre de usuario o el correo electrónico coincide con el filtro
            const showByDate = (!dateFrom || new Date(orderDate) >= new Date(dateFrom)) && (!dateTo || new Date(orderDate) <= new Date(dateTo));
            const showByStatus = !status || orderStatus === status;

            if (showByUser && showByDate && showByStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
});