<!-- komponent elementu listy zamówień -->

<tr class="order" data-id="<?= $orderData["order_id"] ?>">
    <td><?= $orderData["order_id"] ?></td>
    <td><?= $orderData["order_date"] ?></td>
    <?php if (($type ?? '') !== 'product'): ?>
        <td><?= $orderData["product_name"] ?></td>
        <td><?= $orderData["product_description"] ?></td>
        <td><?= $orderData["product_sku"] ?></td>
    <?php endif; ?>

    <td><?= $orderData["quantity"] ?></td>
    <td><?= $orderData["unit_price"] ?></td>
    <td><?= $orderData["total_price"] ?></td>
    <td><?= $orderData["status"] ?></td>
</tr>