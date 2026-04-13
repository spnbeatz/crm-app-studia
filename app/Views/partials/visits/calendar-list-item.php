<!-- element listy kalendarza przedstawiający wizytę -->
<?php 
$route = $_SESSION["current_route"];
?>
<article class="calendar-list-item" id="calendar-list-item-<?= $visitData['id'] ?>" data-id="<?= $visitData['id'] ?>">
    <header class="calendar-list-item-header">
        <h3 class="item-header" id="calendar-list-purpose-<?= $visitData['id'] ?>"
            style="text-decoration: <?= $visitData['status'] === 'zrealizowana' ? 'line-through' : 'none' ?>;">
            <?= htmlspecialchars($visitData['purpose']) ?>
        </h3>
        <?php if($route === '' || $route === 'home'): ?>
            <p><?= htmlspecialchars($visitData['company_name']) ?></p>
        <?php endif; ?>
        <p class="item-meta">
            <time class="item-date" datetime="<?= $visitData['visit_date'] ?>">
                <?= date('d.m.Y H:i', strtotime($visitData['visit_date'])) ?>
            </time>
            <span class="item-status" id="calendar-item-status-<?= $visitData['id'] ?>">
                <?= htmlspecialchars($visitData['status']) ?>
            </span>
        </p>
    </header>

    <div class="calendar-list-item-actions">
        <label>
            <input type="checkbox" class="visit-checkbox" data-id="<?= $visitData['id'] ?>"
                <?= $visitData['status'] === 'zrealizowana' ? 'checked' : '' ?>>
        </label>
    </div>
</article>