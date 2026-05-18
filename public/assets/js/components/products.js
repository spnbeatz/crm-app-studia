import { openProductModal } from "../modals/productModal.js";

export default function products_init() {
    // elementy z klasą product po kliknieciu otwierają modal ze szczegółami produktu
    document.querySelectorAll('.product').forEach((item) => {
        item.addEventListener('click', (e) => {
            const productId = item.dataset.id;
            openProductModal(productId);
        })
    })
}