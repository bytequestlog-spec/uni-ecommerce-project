<?php
// =============================================
// MaisonElegance - update_product.php
// =============================================

session_start();
include 'connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$errors  = [];
$success = '';

// ── Récupérer l'ID ────────────────────────────────────────────────────────────
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: admin/dashboard.php'); exit; }

// ── Charger le produit existant ───────────────────────────────────────────────
$res     = mysqli_query($conn, "SELECT p.*, d.moteur, d.transmission, d.carburant, d.puissance, d.couleur
    FROM products p LEFT JOIN DETAILS_CAR d ON d.id_product = p.id WHERE p.id = $id");
$product = mysqli_fetch_assoc($res);
if (!$product) { header('Location: admin/dashboard.php'); exit; }

// ── Listes ────────────────────────────────────────────────────────────────────
$cats_res = mysqli_query($conn, "SELECT * FROM categories ORDER BY nomcategorie");
$subs_res = mysqli_query($conn, "SELECT * FROM subcategories ORDER BY nomsub");

$cats_arr = [];
while ($row = mysqli_fetch_assoc($cats_res)) $cats_arr[] = $row;

$subs_arr = [];
while ($row = mysqli_fetch_assoc($subs_res)) $subs_arr[] = $row;

// ── Traitement POST ───────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['name']        ?? '');
    $brand       = trim($_POST['brand']       ?? '');
    $price       = $_POST['price']            ?? '';
    $idcategorie = $_POST['idcategorie']      ?? '';
    $idsub       = $_POST['idsub']            ?? '';
    $moteur       = trim($_POST['moteur']       ?? '');
    $transmission = trim($_POST['transmission'] ?? '');
    $carburant    = trim($_POST['carburant']    ?? '');
    $puissance    = $_POST['puissance']         ?? '';
    $couleur      = trim($_POST['couleur']      ?? '');

    if ($name  === '') $errors[] = 'Le nom du produit est obligatoire.';
    if ($brand === '') $errors[] = 'La marque est obligatoire.';
    if (!is_numeric($price) || $price <= 0) $errors[] = 'Le prix doit être un nombre positif.';
    if (!$idcategorie) $errors[] = 'Veuillez sélectionner une catégorie.';

    // Upload image
    $imageName = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedTypes)) {
            $errors[] = 'Format image non valide (JPG, PNG, WEBP uniquement).';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = "L'image ne doit pas dépasser 5 Mo.";
        } else {
            $oldPath = __DIR__ . '/uploads/products/' . $product['image'];
            if ($product['image'] && file_exists($oldPath)) unlink($oldPath);
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid('car_', true) . '.' . $ext;
            $uploadDir = __DIR__ . '/uploads/products/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    if (empty($errors)) {
        $name_s  = mysqli_real_escape_string($conn, $name);
        $brand_s = mysqli_real_escape_string($conn, $brand);
        $img_s   = mysqli_real_escape_string($conn, $imageName);
        $cat_s   = (int)$idcategorie;
        $sub_s   = $idsub ? (int)$idsub : 'NULL';
        $price_s = (float)$price;

        $sql = "UPDATE products SET name='$name_s', brand='$brand_s', price=$price_s,
                image='$img_s', idcategorie=$cat_s, idsub=$sub_s WHERE id=$id";

        if (mysqli_query($conn, $sql)) {
            $m  = mysqli_real_escape_string($conn, $moteur);
            $tr = mysqli_real_escape_string($conn, $transmission);
            $cb = mysqli_real_escape_string($conn, $carburant);
            $pw = is_numeric($puissance) ? (int)$puissance : 'NULL';
            $cl = mysqli_real_escape_string($conn, $couleur);

            $sqlD = "INSERT INTO DETAILS_CAR (id_product, moteur, transmission, carburant, puissance, couleur)
                     VALUES ($id, '$m', '$tr', '$cb', $pw, '$cl')
                     ON DUPLICATE KEY UPDATE
                         moteur='$m', transmission='$tr', carburant='$cb',
                         puissance=$pw, couleur='$cl'";
            mysqli_query($conn, $sqlD);

            // Recharger
            $res     = mysqli_query($conn, "SELECT p.*, d.moteur, d.transmission, d.carburant, d.puissance, d.couleur
                FROM products p LEFT JOIN DETAILS_CAR d ON d.id_product = p.id WHERE p.id = $id");
            $product = mysqli_fetch_assoc($res);
            $success = 'Le véhicule « ' . htmlspecialchars($name) . ' » a été mis à jour.';
        } else {
            $errors[] = 'Erreur base de données : ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier le produit — Maison Élégance</title>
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
  --success: #2d6a4f;
  --border:  #ddd5c7;
  --radius:  0px;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Georgia, 'Times New Roman', serif; background: var(--cream); color: var(--text); min-height: 100vh; }

.topbar { background: var(--dark); color: var(--cream); padding: 14px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--gold); }
.topbar .logo { font-family: Georgia, 'Times New Roman', serif; font-size: 1.4rem; letter-spacing: .15em; color: var(--gold-lt); text-decoration: none; }
.topbar .back-link { font-size: .8rem; letter-spacing: .1em; text-transform: uppercase; color: var(--cream); text-decoration: none; opacity: .7; transition: opacity .2s; }
.topbar .back-link:hover { opacity: 1; color: var(--gold); }

.page { max-width: 820px; margin: 60px auto 80px; padding: 0 24px; }
.page-title { font-family: Georgia, 'Times New Roman', serif; font-size: 2.4rem; font-weight: 600; margin-bottom: 6px; color: var(--dark); }
.page-subtitle { font-size: .85rem; color: var(--muted); letter-spacing: .06em; text-transform: uppercase; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 1px solid var(--border); }
.gold-line { display: inline-block; width: 40px; height: 2px; background: var(--gold); margin-right: 10px; vertical-align: middle; }

/* Product ID badge */
.id-badge { display: inline-block; font-size: .75rem; background: var(--dark); color: var(--gold-lt); padding: 3px 12px; border-radius: 20px; margin-left: 12px; vertical-align: middle; letter-spacing: .05em; }

.alert { padding: 14px 20px; border-radius: var(--radius); margin-bottom: 28px; font-size: .9rem; }
.alert-error   { background: #fdf0ef; border-left: 3px solid var(--error); color: var(--error); }
.alert-success { background: #edf7f1; border-left: 3px solid var(--success); color: var(--success); }
.alert ul { margin: 8px 0 0 18px; }

.card { background: var(--white); border-left: 3px solid var(--gold); box-shadow: 0 18px 45px rgba(18,51,43,0.12); padding: 32px 36px; margin-bottom: 24px; }
.card-heading { font-family: Georgia, 'Times New Roman', serif; font-size: 1.15rem; font-weight: 600; letter-spacing: .04em; margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; color: var(--dark); }

/* Current image thumbnail */
.current-img-wrap { text-align: right; }
.current-img-wrap img { height: 60px; border-radius: var(--radius); border: 1px solid var(--border); object-fit: cover; }
.current-img-wrap span { display: block; font-size: .7rem; color: var(--muted); margin-top: 4px; text-align: center; }

.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 28px; }
.form-grid .full { grid-column: 1 / -1; }
.field { display: flex; flex-direction: column; gap: 7px; }
.field label { font-size: .75rem; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); }
.field input, .field select, .field textarea { border: 1px solid var(--border); border-radius: var(--radius); padding: 10px 14px; font-family: 'Jost', sans-serif; font-size: .9rem; color: var(--dark); background: var(--cream); transition: border-color .2s, box-shadow .2s; outline: none; }
.field input:focus, .field select:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,154,94,.12); background: var(--white); }
.field input[type="file"] { padding: 8px; cursor: pointer; }

#preview-wrap { display: none; margin-top: 10px; }
#preview-wrap img { max-height: 160px; border-radius: var(--radius); border: 1px solid var(--border); object-fit: cover; }

.actions { display: flex; gap: 14px; margin-top: 10px; flex-wrap: wrap; }
.btn { padding: 13px 36px; border: none; border-radius: var(--radius); font-family: Georgia, 'Times New Roman', serif; font-size: .85rem; font-weight: bold; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; text-decoration: none; transition: background .2s, color .2s, transform .1s; display: inline-flex; align-items: center; gap: 8px; }
.btn-primary { background: var(--dark); color: var(--gold-lt); }
.btn-primary:hover { background: var(--gold); color: var(--dark); transform: translateY(-1px); }
.btn-secondary { background: transparent; color: var(--dark); border: 1px solid var(--gold); }
.btn-secondary:hover { background: var(--gold); color: var(--dark); }
.btn-danger { background: transparent; color: var(--error); border: 1px solid var(--error); margin-left: auto; }
.btn-danger:hover { background: var(--error); color: #fff; }

.opt-badge { font-size: .65rem; background: var(--border); color: var(--muted); padding: 2px 7px; border-radius: 20px; letter-spacing: .05em; text-transform: uppercase; vertical-align: middle; margin-left: 6px; }

@media (max-width: 600px) {
  .form-grid { grid-template-columns: 1fr; }
  .card { padding: 24px 20px; }
  .topbar { padding: 14px 20px; }
  .btn-danger { margin-left: 0; }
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
  <h1 class="page-title">
    Modifier le véhicule
    <span class="id-badge">#<?= $id ?></span>
  </h1>

  <?php if ($success): ?>
    <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <strong>Erreurs :</strong>
      <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" novalidate>

    <!-- Informations générales -->
    <div class="card">
      <div class="card-heading">
        <span>Informations générales</span>
        <?php if ($product['image']): ?>
          <div class="current-img-wrap">
            <img src="uploads/products/<?= htmlspecialchars($product['image']) ?>"
                 alt="Image actuelle"
                 onerror="this.style.display='none'">
            <span>Image actuelle</span>
          </div>
        <?php endif; ?>
      </div>

      <div class="form-grid">

        <div class="field">
          <label for="name">Nom du modèle</label>
          <input type="text" id="name" name="name"
                 value="<?= htmlspecialchars($_POST['name'] ?? $product['name']) ?>"
                 required>
        </div>

        <div class="field">
          <label for="brand">Marque</label>
          <input type="text" id="brand" name="brand"
                 value="<?= htmlspecialchars($_POST['brand'] ?? $product['brand']) ?>"
                 required>
        </div>

        <div class="field">
          <label for="price">Prix (USD)</label>
          <input type="number" id="price" name="price" min="0" step="0.01"
                 value="<?= htmlspecialchars($_POST['price'] ?? $product['price']) ?>"
                 required>
        </div>

        <div class="field">
          <label for="idcategorie">Catégorie</label>
          <select id="idcategorie" name="idcategorie" required>
            <option value="">— Choisir —</option>
            <?php foreach ($cats_arr as $cat):
              $sel = (($_POST['idcategorie'] ?? $product['idcategorie']) == $cat['idcategorie']) ? 'selected' : ''; ?>
              <option value="<?= $cat['idcategorie'] ?>" <?= $sel ?>><?= htmlspecialchars($cat['nomcategorie']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="idsub">Sous-catégorie <span class="opt-badge">Optionnel</span></label>
          <select id="idsub" name="idsub">
            <option value="">— Aucune —</option>
            <?php foreach ($subs_arr as $sub):
              $sel = (($_POST['idsub'] ?? $product['idsub']) == $sub['idsub']) ? 'selected' : ''; ?>
              <option value="<?= $sub['idsub'] ?>" <?= $sel ?>><?= htmlspecialchars($sub['nomsub']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field full">
          <label for="image">
            Nouvelle image <span class="opt-badge">Laisser vide pour conserver l'actuelle</span>
          </label>
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
          <div id="preview-wrap"><img id="preview-img" src="" alt="Aperçu"></div>
        </div>

      </div>
    </div>

    <!-- Fiche technique -->
    <div class="card">
      <div class="card-heading">Fiche technique <span class="opt-badge">Optionnel</span></div>
      <div class="form-grid">

        <div class="field">
          <label for="moteur">Moteur</label>
          <input type="text" id="moteur" name="moteur"
                 value="<?= htmlspecialchars($_POST['moteur'] ?? $product['moteur'] ?? '') ?>"
                 placeholder="ex : 3.0L Twin-Turbo V6">
        </div>

        <div class="field">
          <label for="transmission">Transmission</label>
          <select id="transmission" name="transmission">
            <option value="">— Choisir —</option>
            <?php foreach (['Automatique','Manuelle','Semi-automatique'] as $t):
              $cur = $_POST['transmission'] ?? $product['transmission'] ?? '';
              $sel = ($cur === $t) ? 'selected' : ''; ?>
              <option value="<?= $t ?>" <?= $sel ?>><?= $t ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="carburant">Carburant</label>
          <select id="carburant" name="carburant">
            <option value="">— Choisir —</option>
            <?php foreach (['Essence','Diesel','Électrique','Hybride'] as $c):
              $cur = $_POST['carburant'] ?? $product['carburant'] ?? '';
              $sel = ($cur === $c) ? 'selected' : ''; ?>
              <option value="<?= $c ?>" <?= $sel ?>><?= $c ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="puissance">Puissance (ch)</label>
          <input type="number" id="puissance" name="puissance" min="0"
                 value="<?= htmlspecialchars($_POST['puissance'] ?? $product['puissance'] ?? '') ?>">
        </div>

        <div class="field full">
          <label for="couleur">Couleur</label>
          <input type="text" id="couleur" name="couleur"
                 value="<?= htmlspecialchars($_POST['couleur'] ?? $product['couleur'] ?? '') ?>">
        </div>

      </div>
    </div>

    <!-- Actions -->
    <div class="actions">
      <button type="submit" class="btn btn-primary">✓ Enregistrer les modifications</button>
      <a href="admin/dashboard.php" class="btn btn-secondary">Annuler</a>
      <a href="delete_product.php?id=<?= $id ?>&confirm=1"
         class="btn btn-danger"
         onclick="return confirm('Supprimer ce véhicule définitivement ?')">
        ✕ Supprimer
      </a>
    </div>

  </form>
</main>

<script>
document.getElementById('image').addEventListener('change', function () {
  const wrap = document.getElementById('preview-wrap');
  const img  = document.getElementById('preview-img');
  if (this.files && this.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { img.src = e.target.result; wrap.style.display = 'block'; };
    reader.readAsDataURL(this.files[0]);
  } else {
    wrap.style.display = 'none';
  }
});

const subMap = <?= json_encode(array_reduce($subs_arr, function($carry, $s) {
    $carry[$s['idcategorie']][] = ['id' => $s['idsub'], 'nom' => $s['nomsub']];
    return $carry;
}, [])) ?>;

document.getElementById('idcategorie').addEventListener('change', function () {
  const subSel = document.getElementById('idsub');
  const catId  = this.value;
  subSel.innerHTML = '<option value="">— Aucune —</option>';
  (subMap[catId] || []).forEach(s => {
    const opt = document.createElement('option');
    opt.value = s.id; opt.textContent = s.nom;
    subSel.appendChild(opt);
  });
});
</script>
</body>
</html>
