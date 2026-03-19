<?php ob_start(); ?>
<div class="profile-page">
    <div class="page-head">
        <h1 class="mb-2">Profile</h1>
        <p class="mb-0">Your account details.</p>
    </div>

    <div class="profile-shell">
        <section class="profile-section">
            <h2 class="profile-title">Account</h2>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="profile-form" autocomplete="on">
                <div class="mb-3">
                    <label for="name" class="form-label">Name *</label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($user['role'] ?? 'user') ?>"
                        disabled
                    >
                </div>

                <?php if (!empty($user['created_at'])): ?>
                    <div class="mb-4">
                        <div class="profile-kv-row">
                            <div class="profile-kv-label">Member since</div>
                            <div class="profile-kv-value"><?= date('M d, Y', strtotime($user['created_at'])) ?></div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="profile-divider"></div>

                <h3 class="profile-subtitle">Change password (optional)</h3>
                <div class="mb-3">
                    <label for="password" class="form-label">New password</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="new-password">
                </div>
                <div class="mb-4">
                    <label for="password_confirm" class="form-label">Confirm new password</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary">Save changes</button>
            </form>
        </section>

        <aside class="profile-actions" aria-label="Profile actions">
            <h2 class="profile-title">Quick links</h2>
            <a class="profile-link" href="/orders">My orders</a>
            <a class="profile-link" href="/cart">Cart</a>
            <a class="profile-link" href="/auth/logout">Log out</a>
        </aside>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Profile - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>


