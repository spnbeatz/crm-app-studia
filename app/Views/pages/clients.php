<!-- podstrona /clients -->

<section id="customers-screen-container" class="page-container">
    <div class="col" id="customers-list-page">
        <header class="row">
            <button class="action-button">
                <img src="/public/assets/icons/filter.png" alt="">
            </button>
            <button class="action-button add-customer" id="add-customer">
                <img src="/public/assets/icons/add-user.png" alt="">
            </button>
        </header>
        <div class="row h-full">
        <?php 
        $clients = $clientsList;
        require_once __DIR__ . "/../partials/clients/clients-list.php";
        ?>

        </div>
    </div>
</section>