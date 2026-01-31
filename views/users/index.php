<?php include APP_ROOT . "/views/layout/header.php"; ?>

<h2>User List</h2>
<ul>
    <?php foreach($users as $user): ?>
        <li><?= htmlspecialchars($user['name']) ?> - <?= htmlspecialchars($user['email']) ?></li>
    <?php endforeach; ?>
</ul>

<?php include APP_ROOT . "/views/layout/footer.php"; ?>
