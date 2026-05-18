
// zarządza otwieraniem modalu do wyświetlania szczegółów produktu
import orders_init from "../components/order.js";
import modal from "./modalManager.js";

export function openProductModal(product_id){
    fetch(`/modal/product?id=${product_id}`)
        .then(res => res.text())
        .then(html => modal.open(html));

    orders_init();
}