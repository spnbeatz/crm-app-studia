<!-- strona główna '/' lub '/home' -->

<section id="home-screen" class="page-container row">
    <!--     sekcja z listą nadchodzącyh wizyt i oczekujących na akceptację raportów -->
    <section class="col">

        <?php
        // lista nadchodzących wizyt
        $visits = $upcomingVisits ?? [];
        $title = "Nadchodzące wizyty";
        require __DIR__ . '/../partials/visits/visit-list.php';
        ?>
        <?php
        // lista raportów oczekujących
        $reports = $pendingReports ?? [];
        require __DIR__ . '/../partials/reports/pending-reports.php';
        ?>
    </section>
    <!--     sekcja z statystykami -->
    <section class="col">
        <div class="row">
            <button id="search-button">
                <p>Szukaj...</p>
                <img src="/public/assets/icons/search.png" alt="">

            </button>
            <button class="action-button add-report" id="add-report">
                <img src="/public/assets/icons/add-task.png" alt="">
            </button>
            <button class="action-button add-customer" id="add-customer">
                <img src="/public/assets/icons/add-user.png" alt="">
            </button>
            <button class="action-button add-visit" id="add-visit">
                <img src="/public/assets/icons/add-visit.png" alt="">
            </button>
        </div>

        <div class="row home-screen-cards">
            <?php
            // karta z liczbą klientów w serwisie
            $total = $totalCustomers;
            require __DIR__ . '/../partials/statistics/total-customers-card.php';
            ?>
            <?php
            // karta z liczbą zamówień 
            $total = $totalOrders;
            require __DIR__ . '/../partials/statistics/total-orders-card.php';
            ?>
            <?php
            // karta z łączną wartością sprzedaży w tym miesiącu
            $summary = $totalSales;
            require __DIR__ . '/../partials/statistics/month-sale-summary-card.php';
            ?>

        </div>

        <?php
        // wykres z rankingiem sprzedaży według klientów
        require __DIR__ . '/../partials/statistics/top-clients-chart.php';
        ?>
        <?php
        // lista najczęściej kupowanych produktów
        $products = $mostPurchasedProducts ?? [];
        require __DIR__ . '/../partials/statistics/most-purchased.php';
        ?>



    </section>
    <!--     sekcja z statystykami -->
    <section class="col">
        <?php
        // wykres z miesięczną aktywnościa klientów
        require __DIR__ . '/../partials/statistics/monthly-activity-chart.php';
        ?>
        <?php
        // wykres z liczbami klientów według branż
        require __DIR__ . '/../partials/statistics/industry-stats.php';
        ?>

    </section>
</section>