<!-- komponent listy raportów -->

<div class="card-container">
    <div class="card-title">
        <img src="/public/assets/icons/report.png" alt="">
        <p>Lista Raportów</p>
    </div>
    <div class="card-body">
        <div class="flex-grid-view" id="report-list-grid">
            <?php foreach ($reports as $report): ?>
                <?php 
                    $reportData = $report;
                    require __DIR__ . '/report-item.php'; // element listy
                ?>
            <?php endforeach; ?>
        </div>
    </div>
    <button class="add-button add-report" id="add-report">
        <img src="/public/assets/icons/add-task.png" alt="">
    </button>
</div>
