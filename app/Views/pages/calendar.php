<!-- podstrona /calendar -->

<section class="page-container row">
    <div class="col" style="height: 100%">
        <?php 
        // komponent kalendarza
        require __DIR__ . "/../partials/visits/calendar.php";
        ?>
    </div>
    <div class="col" style="height: 100%">
        <?php
        // komponent listy wizyt
        $visits = $todayVisits;
        $title = "Wizyty";
        require __DIR__ . "/../partials/visits/visit-list.php"
        ?>
    </div>

</section>

