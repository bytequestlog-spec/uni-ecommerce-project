<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = (strpos(str_replace('\\', '/', $_SERVER['PHP_SELF']), '/admin/') !== false) ? '../' : '';
?>

<nav class="navbar">
    <div class="logo">
        <a href="<?php echo $base; ?>index.php">Maison Élégance</a>
    </div>

    <ul class="nav-links">
        <li><a href="<?php echo $base; ?>index.php">L'Univers</a></li>
        <li><a href="<?php echo $base; ?>cars.php">La Collection</a></li>
        <li><a href="<?php echo $base; ?>cars.php?category=normal">Classiques</a></li>
        <li><a href="<?php echo $base; ?>cars.php?category=sport">Performance</a></li>
        <li><a href="<?php echo $base; ?>cars.php?category=collection">Héritage</a></li>
        <li>
            <a href="<?php echo $base; ?>cart.php" class="selection-link">
                Ma Sélection 🛒
            </a>
        </li>
    </ul>

    <div class="nav-auth">
        <?php if (isset($_SESSION['user_name'])): ?>
            <span class="welcome-text">
                Bienvenue, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="<?php echo $base; ?>admin/dashboard.php" class="admin-link">Admin</a>
            <?php endif; ?>

            <a href="<?php echo $base; ?>logout.php" class="logout-link">Deconnexion</a>
        <?php else: ?>
            <a href="<?php echo $base; ?>login.php" class="login-link">Accès Membre</a>
            <a href="<?php echo $base; ?>register.php" class="register-link">Devenir Membre</a>
        <?php endif; ?>
    </div>
</nav>

<?php include_once (strpos(str_replace('\\', '/', __DIR__), '/admin') !== false ? dirname(__DIR__) : __DIR__) . '/cart_sidebar.php'; ?>
