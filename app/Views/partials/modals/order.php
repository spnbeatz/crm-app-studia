<!-- okno modalne wyświetlające szczegóły zamówienia -->

<div class="modal">
    <div class="modal-backdrop" data-close></div>

    <div class="modal-content order-modal">
        <h2 class="product" data-id="<?= $order['product_id'] ?>"><?= $order['product_name'] ?></h2>
        <p><?= $order['product_description'] ?></p>
        <p style="margin-top: 20px">
            <strong>Cena za sztukę: </strong>
            <?= $order['unit_price'] ?>$
        </p>
        <p>
            <strong>Ilość sztuk: </strong>
            <?= $order['quantity'] ?>
        </p>
        <p>
            <strong>Łączna cena: </strong>
            <?= $order['total_amount'] ?>$
        </p>
        <p style="margin-top: 10px">
            <strong>Data zamówienia: </strong>
            <?= $order['order_date'] ?>
        </p>
        <p>
            <strong>Status zamówienia: </strong>
            <?= $order['status'] ?>
        </p>
        <p>
            <strong>Zamawiający: </strong>
            <?= $order['company_name'] ?>
        </p>
    </div>
</div>