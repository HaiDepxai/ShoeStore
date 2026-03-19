<?php ob_start(); ?>
    <h1><?= isset($user['id']) ? 'Edit User' : 'Create User' ?></h1>
    <form action="/user/<?= isset($user['id']) ? "update/$user[id]" : 'create' ?>" method="post">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input
                type="text"
                class="form-control"
                id="username"
                name="username"
                value="<?= isset($user['username']) ? htmlspecialchars($user['username']) : '' ?>"
                required
            >
        </div>
        <div class="mb-3">
            <label for="firstname" class="form-label">Firstname</label>
            <input
                type="text"
                class="form-control"
                id="firstname"
                name="firstname"
                value="<?= isset($user['firstname']) ? htmlspecialchars($user['firstname']) : '' ?>"
                required
            >
        </div>
        <div class="mb-3">
            <label for="lastname" class="form-label">Lastname</label>
            <input
                type="text"
                class="form-control"
                id="lastname"
                name="lastname"
                value="<?= isset($user['lastname']) ? htmlspecialchars($user['lastname']) : '' ?>"
                required
            >
        </div>
        <div class="mb-3">
            <label for="password_input" class="form-label">Password</label>
            <input
                type="password"
                class="form-control"
                id="password_input"
                name="password_input"
                value="<?= isset($user['password_input']) ? htmlspecialchars($user['password_input']) : '' ?>"
                required
            >
        </div>
        <div class="mb-3">
            <label for="password_check" class="form-label">Confirm Password</label>
            <input
                type="password"
                class="form-control"
                id="password_check"
                name="password_check"
                value="<?= isset($user['password_check']) ? htmlspecialchars($user['password_check']) : '' ?>"
                required
            >
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                value="<?= isset($user['email']) ? htmlspecialchars($user['email']) : '' ?>"
                required
            >
        </div>
        <button type="submit" class="btn btn-success">
            <?= isset($user['id']) ? 'Update' : 'Create' ?>
        </button>
        <a href="/user" class="btn btn-link">Back to list</a>
    </form>
<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
