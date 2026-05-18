<!-- okno modalne wyświetlające szczegóły produktu -->

<div class="modal">
    <div class="modal-backdrop" data-close></div>

    <div class="modal-content product-modal" style="width: auto; gap: 0">
        <h2 style="padding-left: 20px"><?= $product['name']?></h2>
        <p style="padding-left: 20px"><?= $product['description'] ?></p>
        <p style="padding-left: 20px"><?= $product['price'] ?>$</p>
        <p class="product-sku"><?= $product['sku'] ?></p>
        <?php
        $title = "Zamówienia produktu";
        $listType = "product";
        $orders = $productOrders ?? [];
        require __DIR__ . '/../orders/order-list.php';
        ?>
    </div>
</div>