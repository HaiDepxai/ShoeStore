<?php ob_start(); ?>
    <h1>User Detail</h1>
    <?php if ($user): ?>
        <ul class="list-group">
            <li class="list-group-item"><strong>ID:</strong> <?= htmlspecialchars($user['id']) ?></li>
            <li class="list-group-item"><strong>Firstname:</strong> <?= htmlspecialchars($user['firstname']) ?></li>
            <li class="list-group-item"><strong>Lastname:</strong> <?= htmlspecialchars($user['lastname']) ?></li>
        </ul>
        <div class="mt-3">
            <a href="/user/update/<?= $user['id'] ?>" class="btn btn-warning">Edit</a>
            <a href="/user" class="btn btn-link">Back to list</a>
        </div>
    <?php else: ?>
        <p>User not found.</p>
        <a href="/user" class="btn btn-link">Back to list</a>
    <?php endif; ?>
<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
