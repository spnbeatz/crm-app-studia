<!-- komponent elementu listy oczekujących na akceptację raportów -->

<article 
    id="pending-report-<?= $reportData['id'] ?>" 
    class="item report"
    data-id="<?= $reportData['id'] ?>"
    data-visit_id="<?= $reportData['visit_id'] ?>"
    >
    <p><?= htmlspecialchars($reportData['description']) ?></p>
    <div class="item-header">
        <p><strong>priorytet: </strong><?= htmlspecialchars($reportData['interest_level']) ?></p>
        <time><?= date('d.m.Y H:i', strtotime($reportData['report_date'])) ?></time>
    </div>
    
</article>