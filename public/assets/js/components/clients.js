// funkcja inicjująca dodatkową logikę związaną z klientami (eventy)

import { openCreateClientModal, openEditClientModal } from "../modals/clientModal.js";

export default function customers_init() {
    // wybrane elementy z klasą .add-customer otwierają modal do kreacji klienta
    document.querySelectorAll(".add-customer").forEach(btn => {
        btn.addEventListener("click", (e) => {
            e.preventDefault();
            openCreateClientModal();
        });
    });
    // wybrane elementy z klasą .customer otwierają modal do edycji klienta
    document.querySelectorAll('.customer').forEach(item => {
        item.addEventListener('click', (e) => {
            const clientId = item.dataset.id;
            openEditClientModal(clientId);
        });
    });

    // klikniecie w element .customers-list-item przenosi na podstronę indywidualną klienta
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody = document.getElementById('customers-list');
        if (tableBody) {
            tableBody.addEventListener('click', (e) => {
                const row = e.target.closest('.customers-list-item');
                if (!row) return;
                if (e.target.tagName.toLowerCase() === 'input') return
                const clientId = row.dataset.id;
                window.location.href = `/customer?id=${clientId}`;
            });
        }
    });
}