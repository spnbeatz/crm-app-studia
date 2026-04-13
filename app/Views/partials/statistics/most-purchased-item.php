<!-- element listy przedstawiający jeden z najczęsciej sprzedawanych produktów -->

<tr class="product" data-id="<?= $productData['product_id'] ?>">
    <td><?= htmlspecialchars($productData['product_name']) ?></td>
    <td><?= htmlspecialchars($productData['sku']) ?></td>
    <td><?= htmlspecialchars($productData['total_quantity_sold']) ?></td>
    <td><?= htmlspecialchars($productData['orders_count']) ?></td>
    <td><?= htmlspecialchars($productData['total_revenue']) ?></td>
</tr>
