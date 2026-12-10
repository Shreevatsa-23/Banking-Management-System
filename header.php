<?php if (!isset($page_title)) $page_title = 'Bank Management System'; ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">🏦 SecureBank</a><nav>
<?php if (!empty($_SESSION['customer_id'])): ?>
<a href="dashboard.php">Dashboard</a><a href="transfer.php">Transfer</a><a href="transactions.php">Transactions</a><a href="loan.php">Loans</a><a href="logout.php">Logout</a>
<?php elseif (!empty($_SESSION['admin_id'])): ?>
<a href="admin_dashboard.php">Admin Dashboard</a><a href="admin_logout.php">Logout</a>
<?php else: ?><a href="login.php">Customer Login</a><a href="register.php">Register</a><a href="admin_login.php">Admin</a><?php endif; ?>
</nav></header><main class="container"><?php show_flash(); ?>
