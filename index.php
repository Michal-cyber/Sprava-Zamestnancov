<?php require_once '_inc/session_check.php'; 
include "partials/header.php"; ?>
<header>
    <?php include "partials/addForm.php" ?>
</header>
<main>
    <input type="search" id="search" placeholder="Search for employee" onkeyup="Search()">

    <div class="export-tools" style="margin-bottom: 20px;">
    <a href="exportCsv.php" class="btn-save" style="text-decoration:none">📊 Export CSV</a>
</div>

    <section class="user">
        <h2>Employees</h2>
        <ul id="list">
            <?php foreach ( $employees->getEmployyes() as $item ) : ?>
                <?php $realId = htmlspecialchars($item->getId()); ?>
                <li id="emp-<?= $realId ?>">
                    <aside class="user-flex-container">
                        <a class="user-container">
                            <img src="<?= $item->getAvatar() ? $item->getAvatar() : 'https://cdn.pixabay.com/photo/2014/04/02/16/26/figure-307270_960_720.png' ?>">
                        </a>
                        <div class="user-text-container">

                            <!-- VIEW MODE -->
                            <div class="view-mode">
                                <p>Name: <strong><?= htmlspecialchars($item->getFirst_name() . " " . $item->getLast_name()) ?></strong></p>
                                <p>Gender: <?= htmlspecialchars($item->getGender()) ?></p>
                                <p>Age: <?= htmlspecialchars($item->getAge()) ?></p>
                                <p>Email: <?= htmlspecialchars($item->getEmail()) ?></p>
                                <div class="btn-group">
                                    <button class="btn-edit" onclick="enableEdit('<?= $realId ?>')">EDIT</button>
                                    <button class="btn-cancel" onclick="deleteEmployee('<?= $realId ?>', '<?= htmlspecialchars($item->getFirst_name()) ?>')">Delete</button>
                                </div>
                            </div>

                            <!-- EDIT MODE -->
                            <div class="edit-mode" style="display:none">
                                <input type="hidden" class="emp-id" value="<?= $realId ?>">
                                <p><label>Meno:</label>
                                    <input type="text" class="emp-first" value="<?= htmlspecialchars($item->getFirst_name()) ?>"></p>
                                <p><label>Priezvisko:</label>
                                    <input type="text" class="emp-last" value="<?= htmlspecialchars($item->getLast_name()) ?>"></p>
                                <p><label>Gender:</label>
                                    <select class="emp-gender">
                                        <?php $g = strtolower((string)$item->getGender()); ?>
                                        <option value="Male"   <?= $g === 'male'   ? 'selected' : '' ?>>Male</option>
                                        <option value="Female" <?= $g === 'female' ? 'selected' : '' ?>>Female</option>
                                    </select></p>
                                <p><label>Vek:</label>
                                    <input type="number" class="e-age" min="18" max="99" value="<?= htmlspecialchars($item->getAge()) ?>"></p>
                                <p><label>Email:</label>
                                    <input type="email" class="e-email" value="<?= htmlspecialchars($item->getEmail()) ?>"></p>
                                <div class="btn-group">
                                    <button class="btn-save"   onclick="saveEdit('<?= $realId ?>')">💾 Uložiť</button>
                                    <button class="btn-cancel" onclick="cancelEdit('<?= $realId ?>')">✕ Zrušiť</button>
                                </div>
                            </div>

                        </div>
                    </aside>
                </li>
            <?php endforeach ?>
        </ul>
    </section>

    <?php include "partials/chart.php" ?>
</main>
<?php include "partials/footer.php" ?>