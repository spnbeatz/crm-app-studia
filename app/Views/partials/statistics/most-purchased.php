<!-- lista najczęściej sprzedawanych produktów -->

<div class="card-container">
    <div class="card-title">
        <img src="/public/assets/icons/box.png" alt="">
        <p>Najczęściej kupowane produkty</p>
    </div>
    <div class="card-body" id="most-purchased-products">
        <table class="most-purchased-table">
            <thead>
                <tr>
                    <th>Nazwa produktu</th>
                    <th>SKU</th>
                    <th>Ilość sprzedana</th>
                    <th>Liczba zamówień</th>
                    <th>Wartość</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <?php 
                    $productData = $product;
                    require __DIR__ . '/most-purchased-item.php'; // element listy
                    ?>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
    <button class="more-button">
        <img src="/public/assets/icons/more.png" alt="">
    </button>
</div>