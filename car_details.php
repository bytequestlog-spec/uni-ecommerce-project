<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include "connect.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: cars.php");
    exit;
}

// Fetch car details with category, subcategory and technical details
$sql = "SELECT 
            p.*,
            c.nomcategorie AS category_name,
            s.nomsub AS subcategory_name,
            d.moteur,
            d.transmission,
            d.carburant,
            d.puissance,
            d.couleur
        FROM products p
        INNER JOIN categories c ON p.idcategorie = c.idcategorie
        LEFT JOIN subcategories s ON p.idsub = s.idsub
        LEFT JOIN DETAILS_CAR d ON p.id = d.id_product
        WHERE p.id = $id
        LIMIT 1";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: cars.php");
    exit;
}

$car = mysqli_fetch_assoc($result);

// Determine category styling
if ($car['idcategorie'] == 1) {
    $badge_class = 'normal';
    $category_label = 'Classique';
    $category_color = '#1E5A46';
    $category_bg = '#D9EFE3';
} elseif ($car['idcategorie'] == 2) {
    $badge_class = 'sport';
    $category_label = 'Performance';
    $category_color = '#F6F0E4';
    $category_bg = '#264C42';
} else {
    $badge_class = 'collection';
    $category_label = 'Héritage';
    $category_color = '#5C4718';
    $category_bg = '#E8D3A0';
}

// Fetch related cars (same category, excluding current)
$related_sql = "SELECT p.*, c.nomcategorie AS category_name
                FROM products p
                INNER JOIN categories c ON p.idcategorie = c.idcategorie
                WHERE p.idcategorie = {$car['idcategorie']}
                AND p.id != $id
                ORDER BY RAND()
                LIMIT 3";

$related_result = mysqli_query($conn, $related_sql);

// Handle add to selection/cart

$message = '';
if (isset($_POST['add_to_selection'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    // إذا كان المنتج موجوداً، زد الكمية
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        // أضف منتج جديد
        $_SESSION['cart'][$id] = 1;
    }
    
    $message = 'Ajouté à votre sélection avec succès !';
}

$image_path = 'uploads/products/' . ($car['image'] ?? '');
$image_exists = !empty($car['image']) && file_exists($image_path);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($car['name']); ?> - Maison Élégance</title>
    <link rel="stylesheet" href="style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --dark-green: #12332B;
            --green-light: #1D4A3F;
            --cream: #F6F0E4;
            --cream-soft: #FBF8F1;
            --gold: #C2A45D;
            --gold-soft: #D8BF86;
            --text: #26302B;
            --white: #FFFFFF;
            --shadow: rgba(18, 51, 43, 0.14);
        }

        body {
            font-family: Georgia, 'Times New Roman', serif;
            background:
                radial-gradient(circle at top left, rgba(194, 164, 93, 0.10), transparent 28%),
                linear-gradient(135deg, #F8F4EA 0%, #F2EBDD 45%, #FBF8F2 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .details-page {
            max-width: 1280px;
            margin: 0 auto;
            padding: 55px 30px 80px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 35px;
            font-size: 14px;
            color: #7b7468;
        }

        .breadcrumb a {
            color: var(--dark-green);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb a:hover {
            color: var(--gold);
        }

        .breadcrumb-separator {
            color: var(--gold);
        }

        /* Success Message */
        .success-message {
            background: #D9EFE3;
            color: #1E5A46;
            padding: 16px 24px;
            border-radius: 14px;
            border-left: 4px solid #1E5A46;
            margin-bottom: 30px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Main Details Grid */
        .details-main {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 50px;
            margin-bottom: 70px;
            align-items: start;
        }

        /* Image Section */
        .image-section {
            position: sticky;
            top: 30px;
        }

        .main-image {
            width: 100%;
            height: 480px;
            border-radius: 26px;
            overflow: hidden;
            background: linear-gradient(135deg, #EFE7D9 0%, #E7DDCA 100%);
            box-shadow: 0 22px 55px rgba(18, 51, 43, 0.18);
            position: relative;
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease;
        }

        .main-image:hover img {
            transform: scale(1.03);
        }

        .main-image .no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: var(--dark-green);
            font-size: 5rem;
            background: linear-gradient(135deg, #F1E7D2, #E5D6B6);
        }

        .main-image .no-image span {
            font-size: 1.3rem;
            color: #726A5B;
            margin-top: 12px;
            font-weight: bold;
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 120px;
            background: linear-gradient(to top, rgba(18, 51, 43, 0.4), transparent);
            pointer-events: none;
        }

        /* Info Section */
        .info-section {
            padding-top: 10px;
        }

        .car-header {
            margin-bottom: 28px;
        }

        .car-brand {
            display: inline-block;
            font-size: 13px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            font-weight: bold;
            margin-bottom: 12px;
        }

        .car-name {
            font-size: 48px;
            color: var(--dark-green);
            margin-bottom: 16px;
            font-weight: 700;
            line-height: 1.1;
        }

        .car-badges {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .badge {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        .badge-normal {
            background: #D9EFE3;
            color: #1E5A46;
        }

        .badge-sport {
            background: #264C42;
            color: #F6F0E4;
        }

        .badge-collection {
            background: #E8D3A0;
            color: #5C4718;
        }

        .sub-badge {
            background: rgba(194, 164, 93, 0.15);
            color: var(--dark-green);
            border: 1px solid rgba(194, 164, 93, 0.35);
        }

        .price-tag {
            font-size: 42px;
            font-weight: bold;
            color: var(--dark-green);
            margin-bottom: 30px;
            display: flex;
            align-items: baseline;
            gap: 8px;
        }

        .price-tag .currency {
            font-size: 24px;
            color: var(--gold);
        }

        .price-tag .tax-note {
            font-size: 14px;
            color: #8C806A;
            font-weight: normal;
            margin-left: 10px;
        }

        .divider {
            height: 1px;
            background: linear-gradient(to right, var(--gold), transparent);
            margin: 28px 0;
            opacity: 0.5;
        }

        /* Technical Specs */
        .specs-section {
            margin-bottom: 30px;
        }

        .specs-title {
            font-size: 20px;
            color: var(--dark-green);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .specs-title::before {
            content: "";
            display: block;
            width: 4px;
            height: 24px;
            background: var(--gold);
            border-radius: 2px;
        }

        .specs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .spec-item {
            background: rgba(255, 255, 255, 0.7);
            padding: 18px 20px;
            border-radius: 16px;
            border: 1px solid rgba(194, 164, 93, 0.15);
            transition: all 0.3s ease;
        }

        .spec-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(18, 51, 43, 0.08);
            border-color: rgba(194, 164, 93, 0.3);
        }

        .spec-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #8C806A;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .spec-value {
            font-size: 17px;
            color: var(--dark-green);
            font-weight: bold;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 14px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .btn-primary {
            flex: 1;
            min-width: 200px;
            padding: 16px 32px;
            background: linear-gradient(135deg, var(--dark-green), var(--green-light));
            color: var(--cream);
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: bold;
            font-family: Georgia, 'Times New Roman', serif;
            cursor: pointer;
            transition: all 0.35s ease;
            box-shadow: 0 12px 28px rgba(18, 51, 43, 0.22);
            text-align: center;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 0.5px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px rgba(18, 51, 43, 0.3);
            background: linear-gradient(135deg, var(--green-light), var(--dark-green));
        }

        .btn-secondary {
            padding: 16px 32px;
            background: transparent;
            color: var(--dark-green);
            border: 1px solid var(--gold);
            border-radius: 14px;
            font-size: 16px;
            font-weight: bold;
            font-family: Georgia, 'Times New Roman', serif;
            cursor: pointer;
            transition: all 0.35s ease;
            text-align: center;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-secondary:hover {
            background: var(--gold);
            color: #1A1A1A;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(194, 164, 93, 0.25);
        }

        /* Related Cars Section */
        .related-section {
            margin-top: 80px;
            padding-top: 50px;
            border-top: 1px solid rgba(194, 164, 93, 0.2);
        }

        .related-header {
            text-align: center;
            margin-bottom: 45px;
        }

        .related-header .small-title {
            display: inline-block;
            font-size: 13px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 14px;
            font-weight: bold;
        }

        .related-header h2 {
            font-size: 38px;
            color: var(--dark-green);
            font-weight: 700;
        }

        .related-header h2::after {
            content: "";
            display: block;
            width: 70px;
            height: 2px;
            background-color: var(--gold);
            margin: 18px auto 0;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .related-card {
            background: rgba(255, 255, 255, 0.82);
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid rgba(194, 164, 93, 0.18);
            box-shadow: 0 16px 40px rgba(18, 51, 43, 0.10);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            text-decoration: none;
            color: inherit;
        }

        .related-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 55px rgba(18, 51, 43, 0.18);
        }

        .related-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: linear-gradient(135deg, #EFE7D9 0%, #E7DDCA 100%);
        }

        .related-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.55s ease;
        }

        .related-card:hover .related-image img {
            transform: scale(1.08);
        }

        .related-info {
            padding: 22px;
        }

        .related-info h4 {
            font-size: 1.25rem;
            color: var(--dark-green);
            margin-bottom: 8px;
        }

        .related-info .price {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--dark-green);
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .details-main {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .image-section {
                position: relative;
                top: 0;
            }

            .main-image {
                height: 380px;
            }

            .related-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .details-page {
                padding: 35px 18px 60px;
            }

            .car-name {
                font-size: 34px;
            }

            .price-tag {
                font-size: 32px;
            }

            .specs-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-primary, .btn-secondary {
                width: 100%;
            }

            .related-grid {
                grid-template-columns: 1fr;
            }

            .main-image {
                height: 300px;
            }
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<main class="details-page">

    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <a href="index.php">Accueil</a>
        <span class="breadcrumb-separator">›</span>
        <a href="cars.php">Collection</a>
        <span class="breadcrumb-separator">›</span>
        <a href="cars.php?category=<?php 
            echo ($car['idcategorie'] == 1) ? 'normal' : (($car['idcategorie'] == 2) ? 'sport' : 'collection'); 
        ?>">
            <?php echo htmlspecialchars($car['category_name']); ?>
        </a>
        <span class="breadcrumb-separator">›</span>
        <span><?php echo htmlspecialchars($car['name']); ?></span>
    </nav>

    <!-- Success Message -->
    <?php if (!empty($message)): ?>
    <div class="success-message">
        ✓ <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <!-- Main Details -->
    <div class="details-main">
        
        <!-- Image Section -->
        <div class="image-section">
            <div class="main-image">
                <?php if ($image_exists): ?>
                    <img src="<?php echo htmlspecialchars($image_path); ?>" 
                         alt="<?php echo htmlspecialchars($car['name']); ?>">
                <?php else: ?>
                    <div class="no-image">
                        🚘
                        <span><?php echo htmlspecialchars($car['name']); ?></span>
                    </div>
                <?php endif; ?>
                <div class="image-overlay"></div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="car-header">
                <span class="car-brand"><?php echo htmlspecialchars($car['brand']); ?></span>
                <h1 class="car-name"><?php echo htmlspecialchars($car['name']); ?></h1>
                
                <div class="car-badges">
                    <span class="badge badge-<?php echo $badge_class; ?>">
                        <?php echo $category_label; ?>
                    </span>
                    <?php if (!empty($car['subcategory_name'])): ?>
                    <span class="badge sub-badge">
                        <?php echo htmlspecialchars($car['subcategory_name']); ?>
                    </span>
                    <?php endif; ?>
                </div>

                <div class="price-tag">
                    <span class="currency">€</span>
                    <?php echo number_format($car['price'], 0, ',', ' '); ?>
                    <span class="tax-note">TTC</span>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Technical Specifications -->
            <?php if (!empty($car['moteur']) || !empty($car['transmission']) || !empty($car['carburant']) || !empty($car['puissance']) || !empty($car['couleur'])): ?>
            <div class="specs-section">
                <h3 class="specs-title">Fiche Technique</h3>
                <div class="specs-grid">
                    <?php if (!empty($car['moteur'])): ?>
                    <div class="spec-item">
                        <div class="spec-label">Moteur</div>
                        <div class="spec-value"><?php echo htmlspecialchars($car['moteur']); ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($car['transmission'])): ?>
                    <div class="spec-item">
                        <div class="spec-label">Transmission</div>
                        <div class="spec-value"><?php echo htmlspecialchars($car['transmission']); ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($car['carburant'])): ?>
                    <div class="spec-item">
                        <div class="spec-label">Carburant</div>
                        <div class="spec-value"><?php echo htmlspecialchars($car['carburant']); ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($car['puissance'])): ?>
                    <div class="spec-item">
                        <div class="spec-label">Puissance</div>
                        <div class="spec-value"><?php echo htmlspecialchars($car['puissance']); ?> ch</div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($car['couleur'])): ?>
                    <div class="spec-item" style="grid-column: 1 / -1;">
                        <div class="spec-label">Couleur</div>
                        <div class="spec-value"><?php echo htmlspecialchars($car['couleur']); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="divider"></div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <form method="POST" action="" style="flex: 1; min-width: 200px;">
                    <button type="submit" name="add_to_selection" class="btn-primary">
                        <span>🛒</span> Ajouter à ma sélection  
                    </button>
                </form>
                <a href="cars.php?category=<?php 
                    echo ($car['idcategorie'] == 1) ? 'normal' : (($car['idcategorie'] == 2) ? 'sport' : 'collection'); 
                ?>" class="btn-secondary">
                    ← Retour à la collection
                </a>
            </div>
        </div>
    </div>

    <!-- Related Cars -->
    <?php if ($related_result && mysqli_num_rows($related_result) > 0): ?>
    <section class="related-section">
        <div class="related-header">
            <span class="small-title">Maison Élégance</span>
            <h2>Dans la même catégorie</h2>
        </div>

        <div class="related-grid">
            <?php while ($related = mysqli_fetch_assoc($related_result)): 
                $rel_image_path = 'uploads/products/' . ($related['image'] ?? '');
                $rel_image_exists = !empty($related['image']) && file_exists($rel_image_path);
            ?>
            <a href="car_details.php?id=<?php echo $related['id']; ?>" class="related-card">
                <div class="related-image">
                    <?php if ($rel_image_exists): ?>
                        <img src="<?php echo htmlspecialchars($rel_image_path); ?>" 
                             alt="<?php echo htmlspecialchars($related['name']); ?>">
                    <?php else: ?>
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #F1E7D2, #E5D6B6);font-size:3rem;">
                            🚘
                        </div>
                    <?php endif; ?>
                </div>
                <div class="related-info">
                    <h4><?php echo htmlspecialchars($related['name']); ?></h4>
                    <p class="price"><?php echo number_format($related['price'], 0, ',', ' '); ?> €</p>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php include 'footer.php'; ?>

</body>
</html>