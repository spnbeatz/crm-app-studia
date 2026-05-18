<!-- lista raportów oczekujących na akceptację -->

<div class="card-container">
    <div class="card-title">
        <img src="/public/assets/icons/report.png" alt="">
        <p>Raporty oczekujące na akceptację</p>
    </div>
    <div class="card-body" id="pending-reports">
        <?php if (!empty($reports)): ?>
            <?php foreach ($reports as $report): ?>
                <?php
                $reportData = $report;
                require __DIR__ . '/pending-report-item.php'; // element listy
                ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-visits-info">Nie masz oczekujących raportów</p>
        <?php endif; ?>
    </div>
    <button class="more-button">
        <img src="/public/assets/icons/more.png" alt="">
    </button>
</div>