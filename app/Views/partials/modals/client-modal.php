<?php
$isEdit = isset($client) && !empty($client); // ustawienie flagi czy modal jest do edycji czy tworzenia
$industriesColors = require_once __DIR__ . '/../../../Config/industries.php';
?>

<div class="modal">
    <div class="modal-backdrop"></div>

    <div class="modal-content" style="width: <?= $isEdit ? '800px' : '600px' ?>">

        <!-- header -->
        <div class="modal-header">
            <h2><?= $isEdit ? 'Edytuj klienta' : 'Utwórz klienta' ?></h2>

            <div class="modal-header-buttons">
                <?php if ($isEdit): ?>
                    <form method="POST" action="/client/delete"
                        onsubmit="return confirm('Czy na pewno chcesz usunąć klienta?')">
                        <input type="hidden" name="id" value="<?= (int) $client['id'] ?>">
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
        <form method="POST" action="<?= $isEdit ? '/clients/update' : '/clients/create' ?>"
            class="<?= $isEdit ? 'row' : '' ?>">

            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= (int) $client['id'] ?>">
            <?php endif; ?>

            <section class="col">
                <!-- nazwa firmy -->
                <label>Nazwa firmy</label>
                <input type="text" name="company_name"
                    value="<?= $isEdit ? htmlspecialchars($client['company_name']) : '' ?>" required>

                <!-- nip -->
                <label>NIP</label>
                <input type="text" name="nip" value="<?= $isEdit ? htmlspecialchars($client['nip']) : '' ?>">

                <!-- adres -->
                <label>Adres</label>
                <input type="text" name="address" value="<?= $isEdit ? htmlspecialchars($client['address']) : '' ?>">


                <section class="row">
                    <div class="col">
                        <!-- branża -->
                        <label for="industry">Branża</label>
                        <select name="industry" id="industry" required>
                            <option value="">wybierz branżę</option>

                            <?php foreach ($industriesColors as $industry => $color): ?>
                                <option value="<?= htmlspecialchars($industry) ?>" <?= isset($client['industry']) && $client['industry'] === $industry ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($industry) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col">
                        <!-- potencjał -->
                        <label>Potencjał</label>
                        <select name="potential" required>
                            <?php foreach (['high', 'medium', 'low'] as $p): ?>
                                <option value="<?= $p ?>" <?= $isEdit && $client['potential'] === $p ? 'selected' : '' ?>>
                                    <?= ucfirst($p) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </section>
                <section class="row">
                    <div class="col">
                        <!-- status współpracy -->
                        <label>Status </label>
                        <select name="cooperation_status" required>
                            <?php foreach (['active', 'pending', 'inactive'] as $status): ?>
                                <option value="<?= $status ?>" <?= $isEdit && $client['cooperation_status'] === $status ? 'selected' : '' ?>>
                                    <?= ucfirst($status) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col">
                        <!-- kategoria klienta -->
                        <label>Kategoria</label>
                        <select name="category" required>
                            <?php foreach (['A', 'B', 'C'] as $cat): ?>
                                <option value="<?= $cat ?>" <?= $isEdit && $client['category'] === $cat ? 'selected' : '' ?>>
                                    <?= $cat ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </section>

            </section>


            <section class="col">
                <!-- kategoria statusu współpracy -->
                <label>Kategoria statusu współpracy</label>
                <select name="cooperation_status_category" required>
                    <?php foreach (['A', 'B', 'C'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= $isEdit && $client['cooperation_status_category'] === $cat ? 'selected' : '' ?>>
                            <?= $cat ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- osoba kontaktowa -->
                <label>Osoba kontaktowa</label>
                <input type="text" name="contact_person"
                    value="<?= $isEdit ? htmlspecialchars($client['contact_person']) : '' ?>">

                <!-- telefon -->
                <label>Telefon</label>
                <input type="tel" name="phone" value="<?= $isEdit ? htmlspecialchars($client['phone']) : '' ?>">

                <!-- email -->
                <label>Email</label>
                <input type="email" name="email" value="<?= $isEdit ? htmlspecialchars($client['email']) : '' ?>">
            </section>

            <button type="submit" class="button">
                <?= $isEdit ? 'Zapisz zmiany' : 'Utwórz klienta' ?>
            </button>
        </form>
    </div>
</div>