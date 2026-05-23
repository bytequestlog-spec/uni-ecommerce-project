<?php
// =============================================
// MaisonElegance - manage_products.php
// =============================================

session_start();
include '../connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// ── Chercher par nom ou marque ────────────────────────────────────────────────
$search = trim($_GET['search'] ?? '');
$where  = '';
if ($search !== '') {
    $s     = mysqli_real_escape_string($conn, $search);
    $where = "WHERE p.name LIKE '%$s%' OR p.brand LIKE '%$s%'";
}

$result   = mysqli_query($conn, "
    SELECT p.*, c.nomcategorie, s.nomsub
    FROM products p
    LEFT JOIN categories c ON c.idcategorie = p.idcategorie
    LEFT JOIN subcategories s ON s.idsub = p.idsub
    $where
    ORDER BY p.id DESC
");
$products = [];
while ($row = mysqli_fetch_assoc($result)) $products[] = $row;
$total = count($products);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gérer les véhicules — Maison Élégance</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --dark:  #12332B;
    --cream: #F6F0E4;
    --gold:  #C2A45D;
    --text:  #26302B;
    --white: #FFFFFF;
    --error: #c0392b;
    --border:#ddd5c7;
}

body {
    font-family: Georgia, 'Times New Roman', serif;
    background: var(--cream);
    color: var(--text);
    min-height: 100vh;
}

/* ── Navbar ── */
.navbar {
    background: var(--dark);
    padding: 14px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--gold);
}
.navbar .logo {
    color: var(--gold);
    text-decoration: none;
    font-size: 1.3rem;
    letter-spacing: .15em;
    text-transform: uppercase;
    font-weight: bold;
}
.navbar .back-link {
    color: var(--cream);
    text-decoration: none;
    font-size: .8rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    opacity: .7;
    transition: .2s;
}
.navbar .back-link:hover { opacity: 1; color: var(--gold); }

/* ── Page ── */
.page {
    max-width: 1100px;
    margin: 50px auto 80px;
    padding: 0 24px;
}

.page-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 32px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
    flex-wrap: wrap;
    gap: 16px;
}

.page-label {
    font-size: .78rem;
    color: var(--gold);
    letter-spacing: .15em;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.page-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--dark);
}

.count-badge {
    font-size: .75rem;
    background: var(--dark);
    color: var(--gold);
    padding: 3px 12px;
    border-radius: 20px;
    margin-left: 10px;
    vertical-align: middle;
    letter-spacing: .05em;
}

/* ── Actions bar ── */
.actions-bar {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.search-form {
    display: flex;
    gap: 0;
}
.search-form input {
    padding: 10px 16px;
    border: 1px solid var(--gold);
    border-right: none;
    background: var(--white);
    font-family: Georgia, serif;
    font-size: 14px;
    color: var(--text);
    outline: none;
    width: 240px;
}
.search-form button {
    padding: 10px 18px;
    background: var(--dark);
    color: var(--gold);
    border: none;
    cursor: pointer;
    font-family: Georgia, serif;
    font-size: 13px;
    font-weight: bold;
    transition: .2s;
}
.search-form button:hover { background: var(--gold); color: var(--dark); }

.btn-add {
    padding: 10px 24px;
    background: var(--dark);
    color: var(--gold);
    border: none;
    font-family: Georgia, serif;
    font-size: .82rem;
    font-weight: bold;
    letter-spacing: .08em;
    text-transform: uppercase;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-add:hover { background: var(--gold); color: var(--dark); }

/* ── Table ── */
.table-wrap {
    background: var(--white);
    border-left: 3px solid var(--gold);
    box-shadow: 0 18px 45px rgba(18,51,43,.12);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead th {
    background: var(--dark);
    color: var(--cream);
    padding: 14px 16px;
    text-align: left;
    font-size: 12px;
    letter-spacing: .1em;
    text-transform: uppercase;
    white-space: nowrap;
}

tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
}
tbody tr:hover { background: #f1eadc; }
tbody tr:last-child { border-bottom: none; }

td {
    padding: 14px 16px;
    font-size: 14px;
    color: var(--text);
    vertical-align: middle;
}

/* Car image */
.car-img {
    width: 72px;
    height: 50px;
    object-fit: cover;
    border: 1px solid var(--border);
}
.no-img {
    width: 72px;
    height: 50px;
    background: var(--cream);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    color: #aaa;
}

/* Name cell */
.car-name { font-weight: bold; color: var(--dark); }
.car-brand { font-size: 12px; color: #888; margin-top: 2px; letter-spacing: .05em; text-transform: uppercase; }

/* Price */
.price { color: var(--gold); font-weight: bold; white-space: nowrap; }

/* Category badge */
.cat-badge {
    display: inline-block;
    font-size: 11px;
    padding: 3px 10px;
    border: 1px solid var(--gold);
    color: var(--dark);
    letter-spacing: .04em;
}
.sub-badge {
    display: block;
    font-size: 11px;
    color: #888;
    margin-top: 4px;
}

/* Action buttons */
.btn-edit {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 16px;
    background: transparent;
    color: var(--dark);
    border: 1px solid var(--gold);
    font-family: Georgia, serif;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}
.btn-edit:hover { background: var(--gold); color: var(--dark); }

.btn-delete {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 16px;
    background: transparent;
    color: var(--error);
    border: 1px solid var(--error);
    font-family: Georgia, serif;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}
.btn-delete:hover { background: var(--error); color: #fff; }

.btns-wrap { display: flex; gap: 8px; flex-wrap: wrap; }

/* Empty state */
.empty {
    text-align: center;
    padding: 60px 20px;
    color: #aaa;
}
.empty p { font-size: 15px; margin-top: 10px; }

@media (max-width: 768px) {
    .navbar { padding: 14px 20px; }
    .page { padding: 0 16px; }
    .page-header { flex-direction: column; align-items: flex-start; }
    .search-form input { width: 160px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <a href="index.php" class="logo">Maison Élégance</a>
    <a href="dashboard.php" class="back-link">← Tableau de bord</a>
</nav>

<!-- Page -->
<main class="page">

    <div class="page-header">
        <div>
            <p class="page-label">Administration · Catalogue</p>
            <h1 class="page-title">
                Gérer les véhicules
                <span class="count-badge"><?= $total ?> véhicule<?= $total > 1 ? 's' : '' ?></span>
            </h1>
        </div>

        <div class="actions-bar">
            <!-- Recherche -->
            <form class="search-form" method="GET">
                <input type="text" name="search"
                       placeholder="Rechercher nom, marque…"
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit">Chercher</button>
            </form>

            <!-- Ajouter -->
            <a  href="../add_product.php" class="btn-add">＋ Ajouter un véhicule</a>
        </div>
    </div>

    <!-- Table -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Véhicule</th>
                    <th>Prix</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="6">
                        <div class="empty">
                            <div style="font-size:2rem">🚗</div>
                            <p>Aucun véhicule trouvé<?= $search ? ' pour « ' . htmlspecialchars($search) . ' »' : '' ?>.</p>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td style="color:#aaa;font-size:13px"><?= $p['id'] ?></td>

                    <td>
                        <?php if ($p['image']): ?>
                            <img class="car-img"
                                 src="../uploads/products/<?= htmlspecialchars($p['image']) ?>"
                                 alt="<?= htmlspecialchars($p['name']) ?>"
                                 onerror="this.style.display='none'">
                        <?php else: ?>
                            <div class="no-img">N/A</div>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="car-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="car-brand"><?= htmlspecialchars($p['brand']) ?></div>
                    </td>

                    <td>
                        <span class="price">
                            <?= number_format((float)$p['price'], 0, ',', ' ') ?> $
                        </span>
                    </td>

                    <td>
                        <?php if ($p['nomcategorie']): ?>
                            <span class="cat-badge"><?= htmlspecialchars($p['nomcategorie']) ?></span>
                        <?php endif; ?>
                        <?php if ($p['nomsub']): ?>
                            <span class="sub-badge"><?= htmlspecialchars($p['nomsub']) ?></span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="btns-wrap">
                           <a href="../update_product.php?id=<?= $p['id'] ?>" class="btn-edit">
                                 Modifier
                            </a>
                               
                            
                           <a href="../delete_product.php?id=<?= $p['id'] ?>"
                               class="btn-delete"
                               onclick="return confirm('Supprimer <?= htmlspecialchars(addslashes($p['name'])) ?> ?')">
                                ✕ Supprimer
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
