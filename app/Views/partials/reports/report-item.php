<!-- element listy raportów -->

<div class="report-item" data-id="<?= $reportData['id'] ?>">
    <span class="report-company-text"><img src="/public/assets/icons/company.png" alt=""><?= htmlspecialchars($reportData['company_name']) ?></span>
    <div class="report-description-text">
        <p class="report-purpose-text"><?= htmlspecialchars($reportData['visit_purpose']) ?></p>
        <p id="report-description-text"><?= $reportData['description'] ?></p>
    </div>

    <p class="report-date-text"><?= date('d.m.Y H:i', strtotime($reportData['report_date'])) ?></p>
    <div class="report-actions-text">
        <img src="/public/assets/icons/target.png" alt="">
        <p><?= htmlspecialchars($reportData['actions']) ?></p>
    </div>
    <p class="report-status-text">status: <?= htmlspecialchars($reportData['status']) ?></p>
</div>