<?php
// =============================================
// MaisonElegance - delete_product.php
// =============================================

session_start();
include 'connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: admin/dashboard.php'); exit; }

// ── Charger le produit ────────────────────────────────────────────────────────
$res     = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($res);
if (!$product) { header('Location: admin/dashboard.php'); exit; }

$error   = '';
$deleted = false;

// ── Suppression confirmée ─────────────────────────────────────────────────────
if (isset($_GET['confirm']) && $_GET['confirm'] === '1') {
    // Supprimer l'image physique
    $imgPath = __DIR__ . '/uploads/products/' . $product['image'];
    if ($product['image'] && file_exists($imgPath)) unlink($imgPath);

    // Supprimer (CASCADE supprime DETAILS_CAR automatiquement)
    if (mysqli_query($conn, "DELETE FROM products WHERE id = $id")) {
        $deleted = true;
    } else {
        $error = mysqli_error($conn);
    }
}

// ── Vérifier commandes liées ──────────────────────────────────────────────────
$resCount   = mysqli_query($conn, "SELECT COUNT(*) as total FROM LIGNECOMMANDE WHERE id = $id");
$rowCount   = mysqli_fetch_assoc($resCount);
$orderCount = (int)$rowCount['total'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Supprimer un véhicule — Maison Élégance</title>
<style>
:root {
  --dark:    #12332B;
  --cream:   #F6F0E4;
  --gold:    #C2A45D;
  --gold-lt: #C2A45D;
  --text:    #26302B;
  --white:   #FFFFFF;
  --muted:   #26302B;
  --error:   #c0392b;
  --error-bg:#fdf0ef;
  --success: #2d6a4f;
  --border:  #ddd5c7;
  --radius:  0px;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Georgia, 'Times New Roman', serif; background: var(--cream); color: var(--text); min-height: 100vh; display: flex; flex-direction: column; }

.topbar { background: var(--dark); padding: 14px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--gold); }
.topbar .logo { font-family: Georgia, 'Times New Roman', serif; font-size: 1.4rem; letter-spacing: .15em; color: var(--gold-lt); text-decoration: none; }
.topbar .back-link { font-size: .8rem; letter-spacing: .1em; text-transform: uppercase; color: #fff; text-decoration: none; opacity: .7; transition: opacity .2s; }
.topbar .back-link:hover { opacity: 1; color: var(--gold); }

.page { max-width: 560px; margin: 80px auto; padding: 0 24px; flex: 1; }
.page-subtitle { font-size: .8rem; color: var(--muted); letter-spacing: .1em; text-transform: uppercase; margin-bottom: 32px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
.gold-line { display: inline-block; width: 32px; height: 2px; background: var(--gold); margin-right: 10px; vertical-align: middle; }

/* ── Card ── */
.card {
  background: var(--white);
  border-left: 3px solid var(--gold);
  box-shadow: 0 18px 45px rgba(18,51,43,0.14);
  padding: 40px;
  text-align: center;
}

/* Deleted state */
.card.state-deleted { border-left-color: var(--success); background: #f0faf4; }
.card.state-error   { border-left-color: var(--error); background: var(--error-bg); }
.card.state-warning { border-left-color: var(--gold); }

.icon-circle {
  width: 72px; height: 72px;
  border-radius: 50%;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: 2rem;
  margin-bottom: 24px;
}
.icon-circle.danger  { background: var(--error-bg); color: var(--error); }
.icon-circle.success { background: #e8f5ed; color: var(--success); }
.icon-circle.warning { background: #fdf6ec; color: var(--gold); }

.card h2 {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 1.8rem;
  font-weight: 600;
  margin-bottom: 10px;
  color: var(--dark);
}
.card p { color: var(--muted); font-size: .9rem; line-height: 1.65; margin-bottom: 8px; }
.product-name { font-weight: 500; color: var(--dark); }

/* Product preview strip */
.product-strip {
  display: flex;
  align-items: center;
  gap: 16px;
  background: var(--cream);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 14px 18px;
  margin: 24px 0;
  text-align: left;
}
.product-strip img {
  width: 72px; height: 52px;
  object-fit: cover;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  flex-shrink: 0;
}
.product-strip .pinfo { flex: 1; }
.product-strip .pname { font-family: 'Cormorant Garamond', serif; font-size: 1.05rem; font-weight: 600; }
.product-strip .pbrand { font-size: .78rem; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; }
.product-strip .pprice { font-size: .9rem; color: var(--gold); font-weight: 500; margin-top: 2px; }

/* Warning badge */
.warn-badge {
  display: inline-block;
  background: #fdf6ec;
  border: 1px solid #e8d5a3;
  color: #8a6200;
  border-radius: var(--radius);
  padding: 8px 16px;
  font-size: .82rem;
  margin-bottom: 24px;
}

/* Actions */
.actions { display: flex; gap: 12px; justify-content: center; margin-top: 28px; flex-wrap: wrap; }
.btn { padding: 12px 32px; border: none; border-radius: var(--radius); font-family: Georgia, 'Times New Roman', serif; font-size: .85rem; font-weight: bold; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; text-decoration: none; transition: background .2s, color .2s, transform .1s; display: inline-flex; align-items: center; gap: 8px; }
.btn-danger    { background: var(--error); color: #fff; }
.btn-danger:hover { background: #a93226; transform: translateY(-1px); }
.btn-secondary { background: transparent; color: var(--dark); border: 1px solid var(--gold); }
.btn-secondary:hover { background: var(--gold); color: var(--dark); }
.btn-primary   { background: var(--dark); color: var(--gold-lt); }
.btn-primary:hover { background: var(--gold); color: var(--dark); }

@media (max-width: 600px) {
  .card { padding: 28px 20px; }
  .topbar { padding: 14px 20px; }
}
</style>
</head>
<body>

<nav class="topbar">
  <a href="index.php" class="logo">MAISON ÉLÉGANCE</a>
  <a href="admin/dashboard.php" class="back-link">← Tableau de bord</a>
</nav>

<main class="page">
  <p class="page-subtitle"><span class="gold-line"></span>Administration · Catalogue</p>

  <?php if ($deleted): ?>
  <!-- ── STATE : DELETED ── -->
  <div class="card state-deleted">
    <div class="icon-circle success">✓</div>
    <h2>Véhicule supprimé</h2>
    <p>
      Le véhicule <span class="product-name">
        <?= htmlspecialchars($product['brand'] . ' ' . $product['name']) ?>
      </span> a été retiré du catalogue avec succès.
    </p>
    <div class="actions">
      <a href="admin/dashboard.php" class="btn btn-primary">Retour au tableau de bord</a>
      <a href="add_product.php" class="btn btn-secondary">＋ Ajouter un véhicule</a>
    </div>
  </div>

  <?php elseif ($error): ?>
  <!-- ── STATE : ERROR ── -->
  <div class="card state-error">
    <div class="icon-circle danger">✕</div>
    <h2>Erreur de suppression</h2>
    <p><?= htmlspecialchars($error) ?></p>
    <div class="actions">
      <a href="admin/dashboard.php" class="btn btn-secondary">Retour</a>
    </div>
  </div>

  <?php else: ?>
  <!-- ── STATE : CONFIRMATION ── -->
  <div class="card state-warning">
    <div class="icon-circle danger">⚠</div>
    <h2>Confirmer la suppression</h2>
    <p>Vous êtes sur le point de supprimer définitivement ce véhicule du catalogue.</p>

    <!-- Product preview -->
    <div class="product-strip">
      <?php if ($product['image']): ?>
        <img src="uploads/products/<?= htmlspecialchars($product['image']) ?>"
             alt="<?= htmlspecialchars($product['name']) ?>"
             onerror="this.src='uploads/products/placeholder.jpg'">
      <?php endif; ?>
      <div class="pinfo">
        <div class="pname"><?= htmlspecialchars($product['name']) ?></div>
        <div class="pbrand"><?= htmlspecialchars($product['brand']) ?></div>
        <div class="pprice"><?= number_format($product['price'], 2, ',', ' ') ?> $</div>
      </div>
      <div style="font-size:.75rem;color:var(--muted);">#<?= $id ?></div>
    </div>

    <?php if ($orderCount > 0): ?>
      <div class="warn-badge">
        ⚠ Ce véhicule apparaît dans <?= $orderCount ?> commande<?= $orderCount > 1 ? 's' : '' ?>.
        La suppression est irréversible.
      </div>
    <?php endif; ?>

    <p style="font-size:.82rem; color: var(--error);">
      Cette action supprimera aussi la fiche technique associée et l'image du serveur.<br>
      <strong>Elle est irréversible.</strong>
    </p>

    <div class="actions">
      <a href="delete_product.php?id=<?= $id ?>&confirm=1" class="btn btn-danger">
        ✕ Oui, supprimer définitivement
      </a>
      <a href="update_product.php?id=<?= $id ?>" class="btn btn-secondary">
        Annuler
      </a>
    </div>
  </div>
  <?php endif; ?>

</main>

</body>
</html>
