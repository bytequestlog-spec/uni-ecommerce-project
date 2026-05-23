<?php
// =============================================
// MaisonElegance - add_product.php
// =============================================

session_start();
include 'connect.php'; // connexion mysqli : $conn

// Vérification admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$errors  = [];
$success = '';

// ── Charger catégories & sous-catégories ─────────────────────────────────────
$categories    = mysqli_query($conn, "SELECT * FROM categories ORDER BY nomcategorie");
$subcategories = mysqli_query($conn, "SELECT * FROM subcategories ORDER BY nomsub");

// نحول النتائج لمصفوفات باش نستعملهم في JS و foreach
$cats_arr = [];
while ($row = mysqli_fetch_assoc($categories)) $cats_arr[] = $row;
mysqli_data_seek($categories, 0);

$subs_arr = [];
while ($row = mysqli_fetch_assoc($subcategories)) $subs_arr[] = $row;
mysqli_data_seek($subcategories, 0);

// ── Traitement du formulaire ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['name']        ?? '');
    $brand       = trim($_POST['brand']       ?? '');
    $price       = $_POST['price']            ?? '';
    $idcategorie = $_POST['idcategorie']      ?? '';
    $idsub       = $_POST['idsub']            ?? '';

    // Détails voiture (optionnels)
    $moteur       = trim($_POST['moteur']       ?? '');
    $transmission = trim($_POST['transmission'] ?? '');
    $carburant    = trim($_POST['carburant']    ?? '');
    $puissance    = $_POST['puissance']         ?? '';
    $couleur      = trim($_POST['couleur']      ?? '');

    // ── Validation ───────────────────────────────────────────────────────────
    if ($name  === '') $errors[] = 'Le nom du produit est obligatoire.';
    if ($brand === '') $errors[] = 'La marque est obligatoire.';
    if (!is_numeric($price) || $price <= 0) $errors[] = 'Le prix doit être un nombre positif.';
    if (!$idcategorie) $errors[] = 'Veuillez sélectionner une catégorie.';

    // ── Upload image ──────────────────────────────────────────────────────────
    $imageName = '';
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
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid('car_', true) . '.' . $ext;
            $uploadDir = __DIR__ . '/uploads/products/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    // ── Insertion ─────────────────────────────────────────────────────────────
    if (empty($errors)) {

        $name_s        = mysqli_real_escape_string($conn, $name);
        $brand_s       = mysqli_real_escape_string($conn, $brand);
        $price_s       = (float)$price;
        $image_s       = mysqli_real_escape_string($conn, $imageName);
        $idcategorie_s = (int)$idcategorie;
        $idsub_s       = $idsub ? (int)$idsub : 'NULL';

        $sql = "INSERT INTO products (name, brand, price, image, idcategorie, idsub)
                VALUES ('$name_s', '$brand_s', $price_s, '$image_s', $idcategorie_s, $idsub_s)";

        if (mysqli_query($conn, $sql)) {
            $newProductId = mysqli_insert_id($conn);

            // Détails optionnels
            if ($moteur || $transmission || $carburant || $puissance || $couleur) {
                $m  = mysqli_real_escape_string($conn, $moteur);
                $tr = mysqli_real_escape_string($conn, $transmission);
                $cb = mysqli_real_escape_string($conn, $carburant);
                $pw = is_numeric($puissance) ? (int)$puissance : 'NULL';
                $cl = mysqli_real_escape_string($conn, $couleur);

                $sqlD = "INSERT INTO DETAILS_CAR (id_product, moteur, transmission, carburant, puissance, couleur)
                         VALUES ($newProductId, '$m', '$tr', '$cb', $pw, '$cl')";
                mysqli_query($conn, $sqlD);
            }

            $success = 'Produit « ' . htmlspecialchars($name) . ' » ajouté avec succès.';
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
<title>Ajouter un produit — Maison Élégance</title>
<style>
/* ── Variables ── */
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

body {
  font-family: Georgia, 'Times New Roman', serif;
  background: var(--cream);
  color: var(--text);
  min-height: 100vh;
}

/* ── Top bar ── */
.topbar {
  background: var(--dark);
  color: var(--cream);
  padding: 14px 40px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.topbar .logo {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 1.4rem;
  letter-spacing: .15em;
  color: var(--gold-lt);
  text-decoration: none;
}
.topbar .back-link {
  font-size: .8rem;
  letter-spacing: .1em;
  text-transform: uppercase;
  color: var(--cream);
  text-decoration: none;
  opacity: .7;
  transition: opacity .2s;
}
.topbar .back-link:hover { opacity: 1; }

/* ── Page container ── */
.page {
  max-width: 820px;
  margin: 60px auto 80px;
  padding: 0 24px;
}

.page-title {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 2.4rem;
  font-weight: 600;
  margin-bottom: 6px;
}
.page-subtitle {
  font-size: .85rem;
  color: var(--muted);
  letter-spacing: .06em;
  text-transform: uppercase;
  margin-bottom: 40px;
  padding-bottom: 20px;
  border-bottom: 1px solid var(--border);
}
.gold-line {
  display: inline-block;
  width: 40px;
  height: 2px;
  background: var(--gold);
  margin-right: 10px;
  vertical-align: middle;
}

/* ── Alerts ── */
.alert {
  padding: 14px 20px;
  border-radius: var(--radius);
  margin-bottom: 28px;
  font-size: .9rem;
}
.alert-error   { background: #fdf0ef; border-left: 3px solid var(--error); color: var(--error); }
.alert-success { background: #edf7f1; border-left: 3px solid var(--success); color: var(--success); }
.alert ul { margin: 8px 0 0 18px; }

/* ── Card sections ── */
.card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 32px 36px;
  margin-bottom: 24px;
}
.card-heading {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 1.15rem;
  font-weight: 600;
  letter-spacing: .04em;
  margin-bottom: 24px;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--border);
}

/* ── Form grid ── */
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px 28px;
}
.form-grid .full { grid-column: 1 / -1; }

.field { display: flex; flex-direction: column; gap: 7px; }
.field label {
  font-size: .75rem;
  font-weight: 500;
  letter-spacing: .1em;
  text-transform: uppercase;
  color: var(--muted);
}
.field input,
.field select,
.field textarea {
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 10px 14px;
  font-family: 'Jost', sans-serif;
  font-size: .9rem;
  color: var(--dark);
  background: var(--cream);
  transition: border-color .2s, box-shadow .2s;
  outline: none;
}
.field input:focus,
.field select:focus,
.field textarea:focus {
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(184,154,94,.12);
  background: var(--white);
}
.field input[type="file"] {
  padding: 8px;
  cursor: pointer;
}

/* ── Image preview ── */
#preview-wrap {
  display: none;
  margin-top: 10px;
}
#preview-wrap img {
  max-height: 160px;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  object-fit: cover;
}

/* ── Actions ── */
.actions {
  display: flex;
  gap: 14px;
  margin-top: 10px;
}
.btn {
  padding: 13px 36px;
  border: none;
  border-radius: var(--radius);
  font-family: Georgia, 'Times New Roman', serif;
  font-size: .85rem;
  font-weight: 500;
  letter-spacing: .1em;
  text-transform: uppercase;
  cursor: pointer;
  text-decoration: none;
  transition: background .2s, color .2s, transform .1s;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.btn-primary {
  background: var(--dark);
  color: var(--gold-lt);
}
.btn-primary:hover { background: var(--gold); color: var(--dark); transform: translateY(-1px); }
.btn-secondary {
  background: transparent;
  color: var(--dark);
  border: 1px solid var(--gold);
}
.btn-secondary:hover { background: var(--gold); color: var(--dark); }

/* ── Optional badge ── */
.opt-badge {
  font-size: .65rem;
  background: var(--border);
  color: var(--muted);
  padding: 2px 7px;
  border-radius: 20px;
  letter-spacing: .05em;
  text-transform: uppercase;
  vertical-align: middle;
  margin-left: 6px;
}

@media (max-width: 600px) {
  .form-grid { grid-template-columns: 1fr; }
  .card { padding: 24px 20px; }
  .topbar { padding: 14px 20px; }
}
</style>
</head>
<body>

<!-- Top bar -->
<nav class="topbar">
  <a href="index.php" class="logo">MAISON ÉLÉGANCE</a>
  <a href="admin/dashboard.php" class="back-link">← Tableau de bord</a>
</nav>

<!-- Page -->
<main class="page">

  <p class="page-subtitle"><span class="gold-line"></span>Administration · Catalogue</p>
  <h1 class="page-title">Ajouter un véhicule</h1>

  <!-- Alerts -->
  <?php if ($success): ?>
    <div class="alert alert-success">
      ✓ <?= htmlspecialchars($success) ?>
      &nbsp;—&nbsp;<a href="add_product.php" style="color:inherit;font-weight:500;">Ajouter un autre</a>
    </div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <strong>Veuillez corriger les erreurs suivantes :</strong>
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <!-- FORM -->
  <form method="POST" enctype="multipart/form-data" novalidate>

    <!-- Informations générales -->
    <div class="card">
      <div class="card-heading">Informations générales</div>
      <div class="form-grid">

        <div class="field">
          <label for="name">Nom du modèle</label>
          <input type="text" id="name" name="name"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                 placeholder="ex : Corolla, S-Class…" required>
        </div>

        <div class="field">
          <label for="brand">Marque</label>
          <input type="text" id="brand" name="brand"
                 value="<?= htmlspecialchars($_POST['brand'] ?? '') ?>"
                 placeholder="ex : Toyota, BMW…" required>
        </div>

        <div class="field">
          <label for="price">Prix (USD)</label>
          <input type="number" id="price" name="price" min="0" step="0.01"
                 value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
                 placeholder="ex : 45000" required>
        </div>

        <div class="field">
          <label for="idcategorie">Catégorie</label>
          <select id="idcategorie" name="idcategorie" required>
            <option value="">— Choisir —</option>
            <?php foreach ($cats_arr as $cat): ?>
              <option value="<?= $cat['idcategorie'] ?>"
                <?= (($_POST['idcategorie'] ?? '') == $cat['idcategorie']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['nomcategorie']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="idsub">Sous-catégorie <span class="opt-badge">Optionnel</span></label>
          <select id="idsub" name="idsub">
            <option value="">— Aucune —</option>
            <?php foreach ($subs_arr as $sub): ?>
              <option value="<?= $sub['idsub'] ?>"
                <?= (($_POST['idsub'] ?? '') == $sub['idsub']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($sub['nomsub']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field full">
          <label for="image">Image du véhicule <span class="opt-badge">JPG · PNG · WEBP · Max 5 Mo</span></label>
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
          <div id="preview-wrap"><img id="preview-img" src="" alt="Aperçu"></div>
        </div>

      </div>
    </div>

    <!-- Détails techniques -->
    <div class="card">
      <div class="card-heading">Fiche technique <span class="opt-badge">Optionnel</span></div>
      <div class="form-grid">

        <div class="field">
          <label for="moteur">Moteur</label>
          <input type="text" id="moteur" name="moteur"
                 value="<?= htmlspecialchars($_POST['moteur'] ?? '') ?>"
                 placeholder="ex : 3.0L Twin-Turbo V6">
        </div>

        <div class="field">
          <label for="transmission">Transmission</label>
          <select id="transmission" name="transmission">
            <option value="">— Choisir —</option>
            <?php foreach (['Automatique','Manuelle','Semi-automatique'] as $t): ?>
              <option value="<?= $t ?>" <?= (($_POST['transmission'] ?? '') === $t) ? 'selected' : '' ?>>
                <?= $t ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="carburant">Carburant</label>
          <select id="carburant" name="carburant">
            <option value="">— Choisir —</option>
            <?php foreach (['Essence','Diesel','Électrique','Hybride'] as $c): ?>
              <option value="<?= $c ?>" <?= (($_POST['carburant'] ?? '') === $c) ? 'selected' : '' ?>>
                <?= $c ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="puissance">Puissance (ch)</label>
          <input type="number" id="puissance" name="puissance" min="0"
                 value="<?= htmlspecialchars($_POST['puissance'] ?? '') ?>"
                 placeholder="ex : 375">
        </div>

        <div class="field full">
          <label for="couleur">Couleur</label>
          <input type="text" id="couleur" name="couleur"
                 value="<?= htmlspecialchars($_POST['couleur'] ?? '') ?>"
                 placeholder="ex : Gris Centenaire">
        </div>

      </div>
    </div>

    <!-- Actions -->
    <div class="actions">
      <button type="submit" class="btn btn-primary">
        <span>＋</span> Ajouter le véhicule
      </button>
      <a href="admin/dashboard.php" class="btn btn-secondary">Annuler</a>
    </div>

  </form>
</main>

<script>
// Image preview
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

// Filter sub-categories by category (optional enhancement)
const subMap = <?= json_encode(array_reduce($subs_arr, function($carry, $s) {
    $carry[$s['idcategorie']][] = ['id' => $s['idsub'], 'nom' => $s['nomsub']];
    return $carry;
}, [])) ?>;

const catSel = document.getElementById('idcategorie');
const subSel = document.getElementById('idsub');

catSel.addEventListener('change', function () {
  const catId = this.value;
  subSel.innerHTML = '<option value="">— Aucune —</option>';
  (subMap[catId] || []).forEach(s => {
    const opt = document.createElement('option');
    opt.value       = s.id;
    opt.textContent = s.nom;
    subSel.appendChild(opt);
  });
});
</script>
</body>
</html>
