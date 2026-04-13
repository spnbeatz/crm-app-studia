import { openOrderModal } from "../modals/orderModal.js";

export default function orders_init(){
    // elementy z klasą .order po kliknięciu otwierają modal dla zamówienia
    document.querySelectorAll('.order').forEach(item => {
        item.addEventListener('click', (e) => {
            const orderId = item.dataset.id;
            openOrderModal(orderId);
        })
    })
}