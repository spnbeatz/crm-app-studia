<!-- strona /reports -->

<div class="page-container" id="report-screen-page">
    <div class="row">
        <div class="col" style="width: 70%">
            <?php
            // komponent z listą raportów 
            $reports = $allReports;
            require __DIR__ . "/../partials/reports/reports-grid.php";
            ?>
        </div>
        <div class="col" style="width: 30%">
            <?php
            // komponent z listą raportów oczekującyh na akceptację
            $reports = $pendingReports;
            require __DIR__ . "/../partials/reports/pending-reports.php";
            ?>
        </div>
    </div>
</div>