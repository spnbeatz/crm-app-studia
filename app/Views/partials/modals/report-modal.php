<?php
$isEdit = isset($report) && !empty($report); // ustawienie flagi czy modal jest do edycji czy tworzenia
?>

<div class="modal">
    <div class="modal-backdrop"></div>

    <div class="modal-content">
        <!-- HEADER -->
        <div class="modal-header">
            <h2><?= $isEdit ? 'Edytuj raport' : 'Utwórz raport' ?></h2>

            <div class="modal-header-buttons">
                <?php if ($isEdit): ?>
                    <form method="POST" action="/reports/delete"
                          onsubmit="return confirm('Czy na pewno chcesz usunąć raport?')">
                        <input type="hidden" name="id" value="<?= (int)$report['id'] ?>">
                        <button type="submit" class="delete-button">
                            <img src="/public/assets/icons/delete.png" alt="">
                        </button>
                    </form>
                <?php endif; ?>

                <button class="close-button">
                    <img data-close src="/public/assets/icons/close.png" alt="">
                </button>
            </div>
        </div>

        <!-- formularz -->
        <form method="POST" action="<?= $isEdit ? '/reports/update' : '/reports/create' ?>">

            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= (int)$report['id'] ?>">
            <?php endif; ?>

            <!-- wizyta -->
            <label for="visit-id">Wizyta</label>
            <select name="visit_id" id="visit-id" required>
                <?php foreach ($visits as $visit): ?>
                    <option value="<?= (int)$visit['id'] ?>"
                        <?= 
                            ($isEdit && $visit['id'] == $report['visit_id']) ||
                            (!$isEdit && isset($visit_id) && $visit['id'] == $visit_id)
                                ? 'selected' : '' 
                        ?>>
                        <?= htmlspecialchars($visit['purpose']) ?>
                        <?php if (!empty($visit['visit_date'])): ?>
                            - <?= date('d.m.Y H:i', strtotime($visit['visit_date'])) ?>
                        <?php endif; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- data raportu -->
            <label for="report-date">Data raportu</label>
            <input type="datetime-local" name="report_date" id="report-date"
                value="<?= $isEdit ? date('Y-m-d\TH:i', strtotime($report['report_date'])) : '' ?>"
                <?= $isEdit ? 'required' : '' ?>>

            <!-- opis -->
            <label for="description">Opis</label>
            <textarea name="description" id="description" rows="6" required><?= $isEdit ? htmlspecialchars($report['description']) : '' ?></textarea>

            <!-- działania -->
            <label for="actions">Działania</label>
            <textarea name="actions" id="actions" rows="4"><?= $isEdit ? htmlspecialchars($report['actions']) : '' ?></textarea>

            <!-- poziom zainteresowania -->
            <label for="interest-level">Poziom zainteresowania</label>

            <?php
            $interestLevels = ['niski', 'średni', 'wysoki'];
            $currentInterest = $isEdit ? $report['interest_level'] : null;
            ?>

            <select name="interest_level" id="interest-level">
                <?php foreach ($interestLevels as $level): ?>
                    <option value="<?= $level ?>"
                        <?= $currentInterest === $level ? 'selected' : '' ?>>
                        <?= ucfirst($level) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- status -->
            <label for="status">Status</label>
            <select name="status" id="status" required>
                <?php
                $statuses = ['zatwierdzony', 'oczekuje na akceptację', 'odrzucony'];
                $currentStatus = $isEdit ? $report['status'] : null;
                foreach ($statuses as $status):
                ?>
                    <option value="<?= $status ?>"
                        <?= $currentStatus === $status ? 'selected' : '' ?>>
                        <?= ucfirst($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="button">
                <?= $isEdit ? 'Zapisz zmiany' : 'Utwórz raport' ?>
            </button>
        </form>
    </div>
</div>
