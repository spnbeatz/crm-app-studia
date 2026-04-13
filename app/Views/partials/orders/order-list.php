<!-- komponent listy zamówień -->

<div class="card-container" id="order-list-container">
    <div class="card-title">
        <img src="/public/assets/icons/bag.png" alt="">
        <p><?= $title ?></p>
    </div>
    <div class="card-body" id="orders-table-container">
        <table class="orders-table" id="orders-table">
            <thead>
                <tr class="contact-history-table-header-tr">

                    <th id="order-header-order_id" data-sort="-1">ID</th>
                    <th id="order-header-order_date" data-sort="-1">Data</th>
                    <?php if (($listType ?? '') !== 'product'): ?>
                        <th id="order-header-product_name">Nazwa</th>
                        <th>Opis</th>
                        <th id="order-header-product_sku">SKU</th>
                    <?php endif; ?>


                    <th>Ilość</th>
                    <th>Cena</th>
                    <th id="order-header-total_price">Wartość</th>
                    <th id="order-header-status" data-sort="-1">Status</th>
                </tr>
            </thead>
            <tbody id="order-items">
                <?php foreach ($orders as $order): ?>
                    <?php
                    $type = $listType;
                    $orderData = $order;
                    require __DIR__ . '/order-item.php'; // element listy zamówień
                    ?>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>
</div>