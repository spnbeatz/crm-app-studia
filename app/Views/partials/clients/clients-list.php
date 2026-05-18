<div class="card-container">
    <div class="card-body clients-list">
        <?php if (!empty($clients)): ?>
            <table class="fixed-table">
                <thead>
                    <tr class="table-header-tr">
                        <th>ID</th>
                        <th>Nazwa firmy</th>
                        <th>Adres</th>
                        <th>NIP</th>

                        <th>Osoba kontaktowa</th>
                        <th>Telefon</th>
                        <th>Email</th>

                        <th>Branża</th>
                        <th>Status</th>
                        <th>Kategoria</th>
                        <th>Potencjał</th>
                    </tr>
                </thead>
                <tbody id="customers-list">
                    <?php foreach ($clients as $client): ?>
                        <?php
                        // komponent elementu listy klientów
                        $clientData = $client;
                        require __DIR__ . '/clients-list-item.php';
                        ?>
                    <?php endforeach; ?>
                </tbody>

            </table>
        <?php else: ?>
            <p class="empty-visits-info">Brak klientów - dodaj nowego klienta.</p>
        <?php endif; ?>
    </div>
</div>