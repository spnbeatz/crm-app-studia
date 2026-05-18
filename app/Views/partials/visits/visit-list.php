<!-- lista kalendarza przedstawiająca wizyty -->

<div class="card-container">
    <div class="card-title">
        <img src="/public/assets/icons/calendar.png" alt="">
        <p><?= $title ?></p>
    </div>
    <div class="card-body" id="incoming-visits">
        <?php if (!empty($visits)): ?>
            <?php foreach ($visits as $visit): ?>
                <?php
                $visitData = $visit;
                require __DIR__ . '/calendar-list-item.php'; // element listy kalendarza
                ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-visits-info">Nie masz zaplanowanych wizyt</p>
        <?php endif; ?>

    </div>
    <button class="add-button add-visit" id="add-visit" <?= isset($client_id) ? 'data-id="' . (int) $client_id . '"' : '' ?>>
        <img src="/public/assets/icons/add-visit.png" alt="">
    </button>
</div>