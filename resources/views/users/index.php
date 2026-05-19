<?php if (!isset($_SESSION)) session_start(); ?>
<?php if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .summary-row { grid-template-columns: repeat(4, 1fr); }
        @media (max-width: 1100px) { .summary-row { grid-template-columns: repeat(2,1fr); } }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div class="page-header">
        <div>
            <h1><i class="fas fa-user-cog" style="color:var(--brand);"></i> User Management</h1>
            <p>Manage system users and permissions</p>
        </div>
        <a href="<?= BASE_URL ?>/users/create" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Create New User
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Summary -->
    <?php
    $total    = count($users);
    $active   = count(array_filter($users, fn($u) => $u['is_active']));
    $inactive = $total - $active;
    $admins   = count(array_filter($users, fn($u) => $u['role'] === 'admin'));
    ?>
    <div class="summary-row">
        <div class="summary-card">
            <div class="summary-icon si-blue"><i class="fas fa-users"></i></div>
            <div><div class="summary-val"><?= $total ?></div><div class="summary-label">Total Users</div></div>
        </div>
        <div class="summary-card">
            <div class="summary-icon si-green"><i class="fas fa-user-check"></i></div>
            <div><div class="summary-val"><?= $active ?></div><div class="summary-label">Active</div></div>
        </div>
        <div class="summary-card">
            <div class="summary-icon si-red"><i class="fas fa-user-slash"></i></div>
            <div><div class="summary-val"><?= $inactive ?></div><div class="summary-label">Inactive</div></div>
        </div>
        <div class="summary-card">
            <div class="summary-icon si-purple"><i class="fas fa-shield-alt"></i></div>
            <div><div class="summary-val"><?= $admins ?></div><div class="summary-label">Admins</div></div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <?php $isSelf = ($user['id'] == auth()['id']); ?>
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                            <div>
                                <div class="user-name">
                                    <?= htmlspecialchars($user['name']) ?>
                                    <?php if ($isSelf): ?><span class="self-tag">(you)</span><?php endif; ?>
                                </div>
                                <div class="user-email"><?= htmlspecialchars($user['email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge role-<?= $user['role'] ?>"><?= ucfirst($user['role']) ?></span></td>
                    <td>
                        <span class="badge <?= $user['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                            <i class="fas fa-circle" style="font-size:7px;"></i>
                            <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td style="color:var(--text-muted);"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <?php if ($isSelf): ?>
                            <span class="self-tag">Cannot modify own account</span>
                        <?php else: ?>
                        <div class="btn-group">
                            <form method="POST" action="<?= BASE_URL ?>/users/<?= $user['id'] ?>/toggle-status">
                                <?= csrf_field() ?>
                                <?php if ($user['is_active']): ?>
                                <button type="submit" class="btn btn-sm btn-deactivate" onclick="return confirm('Deactivate this user?')">
                                    <i class="fas fa-ban"></i> Deactivate
                                </button>
                                <?php else: ?>
                                <button type="submit" class="btn btn-sm btn-activate">
                                    <i class="fas fa-check"></i> Activate
                                </button>
                                <?php endif; ?>
                            </form>
                            <form method="POST" action="<?= BASE_URL ?>/users/<?= $user['id'] ?>/delete"
                                  onsubmit="return confirm('Permanently delete this user?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
<?php includeSessionTimeout(); ?>
</body>
</html>
