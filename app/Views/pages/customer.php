<!-- podstrona /customer?id=... -->

<div class="page-container" id="client-screen-page">
<!--    informacje o kliencie -->
    <section class="row">
        <div class="card-container industry-image-container">
            <img src="/public/assets/industries/<?= htmlspecialchars($customer["industry"]) ?>.jpg" alt="" id="industry-image">
            <div class="client-chips">
                
                <p id="client-industry" style="background-color: <?= $industryColor ?>"><?= htmlspecialchars($customer["industry"]) ?></p>
                <p id="client-category"><?= $customer["category"] ?></p>
<!--                 przycisk edycji -->
                <button id="client-more-button" class="customer" data-id="<?= $customer['id']?>">
                    <img src="/public/assets/icons/edit.png" alt="">
                </button>
<!--                 przycisk usuwania -->
                <form method="POST" action="/clients/delete" 
                    onsubmit="return confirm('Czy na pewno chcesz usunąć klienta?')">

                    <input type="hidden" name="id" value="<?= $customer['id'] ?>">
                    <button type="submit" id="client-more-button" style="background-color: orange">
                        <img src="/public/assets/icons/delete.png" alt="">
                    </button>
                </form>
            </div>
            <div class="client-description-container">
                <div class="col">
                    <p id="client-screen-company_name"><?= htmlspecialchars($customer["company_name"]) ?></p>
                    <p id="client-screen-nip">NIP: <?= htmlspecialchars($customer["nip"]) ?></p>
                    <p id="client-screen-address"><?= htmlspecialchars($customer["address"]) ?></p>
                </div>
                <div class="col">
                    <div id="contact-card-container">
                        <div class="contact-card">
                            <div>
                                <img src="/public/assets/icons/contact.png" alt="">
                                <p id="contact-name"><?= htmlspecialchars($customer["contact_person"]) ?></p>
                            </div>
                            <div>
                                <img src="/public/assets/icons/phone.png" alt="">
                                <p id="contact-phone"><?= htmlspecialchars($customer["phone"]) ?></p>
                            </div>
                            <div>
                                <img src="/public/assets/icons/email.png" alt="">
                                <p id="contact-email"><?= htmlspecialchars($customer["email"]) ?></p>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- listy zamówień i wizyt -->
    <section class="row" id="customer-lists">
        <?php
        $title = "Zamówienia klienta";
        $listType = "clients";
        $orders = $clientOrders ?? [];
        require __DIR__ . '/../partials/orders/order-list.php';
        ?>
        <?php 
        $visits = $incomingVisits;
        $title = "Wizyty klienta";
        $client_id = $customer['id'];
        require __DIR__ . '/../partials/visits/visit-list.php'; 
        ?>
    </section>
</div>