// zarządza otwieraniem modalu do wyświetlania szczegółów zamówienia

import products_init from "../components/products.js";
import modal from "./modalManager.js";

export function openOrderModal(order_id) {
    console.log("order modal")
    fetch(`/modal/order?id=${order_id}`)
        .then(res => res.text())
        .then(html => modal.open(html));
    
    products_init();
}