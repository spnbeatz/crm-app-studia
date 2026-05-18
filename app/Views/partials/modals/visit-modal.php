<?php
$isEdit = isset($visit) && !empty($visit); // ustawienie flagi czy modal jest do edycji czy tworzenia
?>

<div class="modal">
    <div class="modal-backdrop"></div>

    <div class="modal-content">
        <!-- header -->
        <div class="modal-header">
            <h2><?= $isEdit ? 'Edytuj wizytę' : 'Dodaj nową wizytę' ?></h2>

            <div class="modal-header-buttons">
                <?php if ($isEdit): ?>
                    <form method="POST" action="/calendar/delete"
                          onsubmit="return confirm('Czy na pewno chcesz usunąć wizytę?')">
                        <input type="hidden" name="id" value="<?= (int)$visit['id'] ?>">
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
        <form method="POST"
              action="<?= $isEdit ? '/calendar/update' : '/calendar/create' ?>">

            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= (int)$visit['id'] ?>">
            <?php endif; ?>

            <!-- klient -->
            <label for="client-id">Klient</label>
            <select name="client_id" id="client-id" required>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= (int)$client['id'] ?>"
                        <?= 
                            ($isEdit && $client['id'] == $visit['client_id']) ||
                            (!$isEdit && isset($client_id) && $client['id'] == $client_id)
                                ? 'selected' : '' 
                        ?>>
                        <?= htmlspecialchars($client['company_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- data wizyty -->
            <label for="visit-date">Data wizyty</label>
            <input type="datetime-local" name="visit_date" id="visit-date" required
                   value="<?= $isEdit ? date('Y-m-d\TH:i', strtotime($visit['visit_date'])) : '' ?>">

            <!-- cel wizyty -->
            <label for="visit-purpose">Cel wizyty</label>
            <input type="text" name="purpose" id="visit-purpose" required
                   value="<?= $isEdit ? htmlspecialchars($visit['purpose']) : '' ?>">

            <!-- notatki -->
            <label for="visit-notes">Notatki</label>
            <textarea name="notes" id="visit-notes" rows="4"><?= $isEdit ? htmlspecialchars($visit['notes']) : '' ?></textarea>

            <!-- status -->
            <label for="visit-status">Status</label>
            <?php
            $statuses = ['planowana', 'zrealizowana', 'anulowana'];
            $currentStatus = $isEdit ? $visit['status'] : 'planowana';
            ?>
            <select name="status" id="visit-status" required>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= $status ?>"
                        <?= $status === $currentStatus ? 'selected' : '' ?>>
                        <?= ucfirst($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="button">
                <?= $isEdit ? 'Zapisz zmiany' : 'Dodaj wizytę' ?>
            </button>
        </form>
    </div>
</div>
