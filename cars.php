<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include "connect.php";

$category = isset($_GET['category']) ? $_GET['category'] : '';
$subcategory = isset($_GET['subcategory']) ? intval($_GET['subcategory']) : 0;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

$sql = "SELECT products.*, categories.nomcategorie AS category_name, subcategories.nomsub AS subcategory_name
        FROM products
        INNER JOIN categories ON products.idcategorie = categories.idcategorie
        LEFT JOIN subcategories ON products.idsub = subcategories.idsub
        WHERE 1=1";

if (!empty($category)) {
    if ($category == 'normal') {
        $sql .= " AND products.idcategorie = 1";
    } elseif ($category == 'sport') {
        $sql .= " AND products.idcategorie = 2";
    } elseif ($category == 'collection') {
        $sql .= " AND products.idcategorie = 3";
    }
}

// Subcategory filter (only for normal category)
if (!empty($subcategory) && $category == 'normal') {
    $sql .= " AND products.idsub = " . $subcategory;
}

if (!empty($search)) {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $sql .= " AND products.name LIKE '%$search_safe%'";
}

if ($sort == 'asc') {
    $sql .= " ORDER BY products.price ASC";
} elseif ($sort == 'desc') {
    $sql .= " ORDER BY products.price DESC";
} else {
    $sql .= " ORDER BY products.id DESC";
}

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erreur SQL: " . mysqli_error($conn));
}

$sort_param = !empty($sort) ? '&sort=' . urlencode($sort) : '';
$subcat_param = (!empty($subcategory) && $category == 'normal') ? '&subcategory=' . $subcategory : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Voitures - Maison Élégance</title>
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

        .cars-page {
            max-width: 1280px;
            margin: 0 auto;
            padding: 55px 30px 80px;
        }

        .page-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-heading .small-title {
            display: inline-block;
            font-size: 13px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 18px;
            font-weight: bold;
        }

        .page-heading h1 {
            font-size: 54px;
            color: var(--dark-green);
            margin-bottom: 18px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .page-heading h1::after {
            content: "";
            display: block;
            width: 90px;
            height: 2px;
            background-color: var(--gold);
            margin: 20px auto 0;
        }

        .page-heading p {
            max-width: 720px;
            margin: 22px auto 0;
            font-size: 17px;
            line-height: 1.8;
            color: #5E675F;
        }

        .search-box {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(6px);
            padding: 24px;
            border: 1px solid rgba(194, 164, 93, 0.25);
            border-radius: 22px;
            box-shadow: 0 18px 45px var(--shadow);
            margin-bottom: 28px;
        }

        .search-filter {
            display: grid;
            grid-template-columns: 1.8fr 1fr auto;
            gap: 16px;
            align-items: center;
        }

        .search-filter input[type="text"],
        .search-filter select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #D8CFBE;
            border-radius: 14px;
            background-color: rgba(255,255,255,0.85);
            color: var(--text);
            font-size: 15px;
            font-family: Georgia, 'Times New Roman', serif;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-filter input[type="text"]:focus,
        .search-filter select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(194, 164, 93, 0.12);
            background-color: var(--white);
        }

        .search-filter input[type="text"]::placeholder {
            color: #8C8C84;
        }

        .search-filter button {
            padding: 14px 24px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--dark-green), var(--green-light));
            color: var(--cream);
            font-size: 15px;
            font-weight: bold;
            font-family: Georgia, 'Times New Roman', serif;
            cursor: pointer;
            transition: all 0.35s ease;
            box-shadow: 0 10px 22px rgba(18, 51, 43, 0.18);
        }

        .search-filter button:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 30px rgba(18, 51, 43, 0.25);
            background: linear-gradient(135deg, var(--green-light), var(--dark-green));
        }

        .cars-category-links {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin: 30px 0 25px;
            flex-wrap: wrap;
        }

        .cars-category-links a {
            text-decoration: none;
            color: var(--dark-green);
            padding: 12px 24px;
            border-radius: 999px;
            border: 1px solid rgba(194, 164, 93, 0.4);
            background: rgba(255,255,255,0.68);
            transition: all 0.35s ease;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-block;
            box-shadow: 0 8px 20px rgba(18, 51, 43, 0.06);
        }

        .cars-category-links a:hover {
            transform: translateY(-3px);
            color: var(--cream);
            background: var(--dark-green);
            border-color: var(--dark-green);
            box-shadow: 0 14px 28px rgba(18, 51, 43, 0.18);
        }

        .cars-category-links a.active {
            background: linear-gradient(135deg, var(--dark-green), var(--green-light)) !important;
            color: var(--cream) !important;
            border-color: var(--gold) !important;
            box-shadow: 0 12px 24px rgba(18, 51, 43, 0.22);
        }

        /* Subcategory Filter - Style inspired by style.css badges */
        .subcategory-filter {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 45px;
            flex-wrap: wrap;
            padding: 18px;
            background: rgba(255, 255, 255, 0.55);
            border-radius: 16px;
            border: 1px solid rgba(194, 164, 93, 0.15);
            backdrop-filter: blur(4px);
        }

        .subcategory-filter a {
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.35s ease;
            border: 1px solid transparent;
            background: rgba(255, 255, 255, 0.8);
            color: var(--dark-green);
            box-shadow: 0 4px 12px rgba(18, 51, 43, 0.06);
        }

        /* Subcategory colors inspired by style.css badge-normal (#D9EFE3 / #1E5A46) */
        .subcategory-filter a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(18, 51, 43, 0.12);
        }

        .subcategory-filter a.active-sub {
            background: #D9EFE3 !important;
            color: #1E5A46 !important;
            border-color: #1E5A46 !important;
            box-shadow: 0 6px 16px rgba(30, 90, 70, 0.15);
        }

        .subcategory-filter a:not(.active-sub):hover {
            background: var(--dark-green);
            color: var(--cream);
            border-color: var(--dark-green);
        }

        .subcategory-label {
            width: 100%;
            text-align: center;
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
            font-weight: bold;
        }

        .cars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 30px;
        }

        .car-card {
            background: rgba(255, 255, 255, 0.82);
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid rgba(194, 164, 93, 0.18);
            box-shadow: 0 16px 40px rgba(18, 51, 43, 0.10);
            transition: transform 0.4s ease, box-shadow 0.4s ease, border-color 0.3s ease;
            position: relative;
        }

        .car-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom right, rgba(194, 164, 93, 0.03), transparent 45%);
            pointer-events: none;
            z-index: 1;
        }

        .car-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 55px rgba(18, 51, 43, 0.18);
            border-color: rgba(194, 164, 93, 0.45);
        }

        .car-image {
            width: 100%;
            height: 230px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #EFE7D9 0%, #E7DDCA 100%);
        }

        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.55s ease;
        }

        .car-card:hover .car-image img {
            transform: scale(1.08);
        }

        .car-image .no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: var(--dark-green);
            font-size: 3rem;
            background: linear-gradient(135deg, #F1E7D2, #E5D6B6);
        }

        .car-image .no-image span {
            font-size: 1rem;
            color: #726A5B;
            margin-top: 8px;
        }

        .car-info {
            padding: 24px;
            position: relative;
            z-index: 2;
        }

        .car-info h3 {
            font-size: 1.45rem;
            margin-bottom: 12px;
            color: var(--dark-green);
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.76rem;
            text-transform: uppercase;
            margin-bottom: 14px;
            font-weight: bold;
            letter-spacing: 1px;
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

        /* Subcategory mini badge */
        .sub-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.72rem;
            text-transform: uppercase;
            margin-left: 8px;
            font-weight: bold;
            letter-spacing: 1px;
            background: rgba(194, 164, 93, 0.15);
            color: var(--dark-green);
            border: 1px solid rgba(194, 164, 93, 0.3);
        }

        .price {
            font-size: 1.7rem;
            font-weight: bold;
            color: var(--dark-green);
            margin: 10px 0 16px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: transparent;
            color: var(--dark-green);
            text-decoration: none;
            border-radius: 999px;
            border: 1px solid var(--gold);
            transition: all 0.35s ease;
            margin-top: 6px;
            font-weight: 700;
            letter-spacing: 0.4px;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            background: var(--gold);
            color: #1A1A1A;
            transform: translateX(5px);
            box-shadow: 0 10px 20px rgba(194, 164, 93, 0.22);
        }

        .empty {
            text-align: center;
            font-size: 1.15rem;
            color: #7A7A73;
            grid-column: 1 / -1;
            padding: 70px 20px;
            background: rgba(255,255,255,0.7);
            border-radius: 22px;
            box-shadow: 0 12px 30px rgba(18, 51, 43, 0.08);
        }

    /* ── Video Banner ── */
.video-banner {
    position: relative;
    width: 100%;
    height: 380px;
    overflow: hidden;
}
.video-banner .slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity 0.7s ease;
}
.video-banner .slide.active { opacity: 1; }
.video-banner video {
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    min-width: 100%; min-height: 100%;
    width: auto; height: auto;
    object-fit: cover;
}
.video-banner .video-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(18,51,43,0.35) 0%,
        rgba(18,51,43,0.1) 40%,
        rgba(246,240,228,0.45) 100%
    );
}
.video-banner .video-text {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 20px;
}
.video-banner .video-text span {
    color: #c2a45d;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 5px;
    text-transform: uppercase;
    font-family: Georgia, serif;
    margin-bottom: 12px;
    display: block;
}
.video-banner .video-text h2 {
    color: #f6f0e4;
    font-size: 2.4rem;
    font-family: Georgia, 'Times New Roman', serif;
    font-weight: bold;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin: 0;
    text-shadow: 0 2px 12px rgba(0,0,0,0.4);
}
.carousel-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(194,164,93,0.2);
    border: 1px solid rgba(194,164,93,0.5);
    color: #c2a45d;
    width: 42px; height: 42px;
    border-radius: 50%;
    font-size: 22px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    transition: background 0.3s;
}
.carousel-arrow:hover { background: rgba(194,164,93,0.45); }
.carousel-arrow.prev { left: 20px; }
.carousel-arrow.next { right: 20px; }
.carousel-dots {
    position: absolute;
    bottom: 14px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    z-index: 10;
}
.carousel-dots span {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: rgba(194,164,93,0.4);
    cursor: pointer;
    transition: background 0.3s;
    display: block;
}
.carousel-dots span.active { background: #c2a45d; }
@media (max-width: 900px) {
    .video-banner { height: 220px; }
    .video-banner .video-text h2 { font-size: 1.5rem; }
}
        @media (max-width: 900px) {
            .search-filter {
                grid-template-columns: 1fr;
            }

            .page-heading h1 {
                font-size: 38px;
            }

            .cars-page {
                padding: 40px 18px 60px;
            }

            .subcategory-filter {
                gap: 8px;
            }

            .subcategory-filter a {
                padding: 8px 16px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 768px) {
            .cars-grid {
                grid-template-columns: 1fr;
            }

            .car-image {
                height: 220px;
            }
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<!-- video banner feature-->
 
<div class="video-banner">

    <div class="slide active">
        <video autoplay muted loop playsinline>
            <source src="videos/cars-banner-11.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
        <div class="video-text">
            <span>Maison Élégance</span>
            <h2>Élégance intemporelle</h2>
        </div>
    </div>

    <div class="slide">
        <video muted loop playsinline>
            <source src="videos/cars-banner-2.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
        <div class="video-text">
            <span>Maison Élégance</span>
            <h2>Puissance maîtrisée</h2>
        </div>
    </div>

    <div class="slide">
        <video muted loop playsinline>
            <source src="videos/cars-banner-3.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
        <div class="video-text">
            <span>Maison Élégance</span>
            <h2>Charme de légende</h2>
        </div>
    </div>

    <button class="carousel-arrow prev" onclick="changeSlide(-1)">&#8249;</button>
    <button class="carousel-arrow next" onclick="changeSlide(1)">&#8250;</button>
    <div class="carousel-dots" id="carouselDots"></div>
</div>

<script>
(function() {
    const slides = document.querySelectorAll('.video-banner .slide');
    const dotsContainer = document.getElementById('carouselDots');
    let current = 0;
    let timer;

    slides.forEach((_, i) => {
        const dot = document.createElement('span');
        if (i === 0) dot.classList.add('active');
        dot.onclick = () => goTo(i);
        dotsContainer.appendChild(dot);
    });

    function goTo(n) {
        const prev = current;
        current = (n + slides.length) % slides.length;
        slides[prev].classList.remove('active');
        slides[current].classList.add('active');
        const video = slides[current].querySelector('video');
        if (video) { video.currentTime = 0; video.play(); }
        dotsContainer.querySelectorAll('span').forEach((d, i) => {
            d.classList.toggle('active', i === current);
        });
        resetTimer();
    }

    function changeSlide(dir) { goTo(current + dir); }
    window.changeSlide = changeSlide;

    function resetTimer() {
        clearInterval(timer);
        timer = setInterval(() => goTo(current + 1), 6000);
    }

    resetTimer();
})();
</script>

<main class="cars-page">

    <div class="page-heading">
        <span class="small-title">Maison Élégance</span>
        <h1>Notre Collection</h1>
        <p>
            Découvrez une sélection de véhicules soigneusement choisis,
            entre distinction classique, performance affirmée et héritage d'exception.
        </p>
    </div>

 <!------------------search---------------->

    <div class="search-box">
        <form method="GET" action="cars.php" class="search-filter">
            <?php if (!empty($category)): ?>
                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
            <?php endif; ?>
            <?php if (!empty($subcategory) && $category == 'normal'): ?>
                <input type="hidden" name="subcategory" value="<?php echo $subcategory; ?>">
            <?php endif; ?>
            <input
                type="text"
                name="search"
                placeholder="Rechercher un modèle, une icône, une signature..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <select name="sort">
                <option value="">Trier par prix</option>
                <option value="asc" <?php echo ($sort == 'asc') ? 'selected' : ''; ?>>Prix croissant</option>
                <option value="desc" <?php echo ($sort == 'desc') ? 'selected' : ''; ?>>Prix décroissant</option>
            </select>

            <button type="submit">Rechercher</button>
        </form>
    </div>
<!----------------button---------------->
    <div class="cars-category-links">
        <a href="cars.php<?php echo $sort_param; ?>"
           class="<?php echo empty($category) ? 'active' : ''; ?>">
            La Collection
        </a>

        <a href="cars.php?category=normal<?php echo $sort_param; ?>"
           class="<?php echo ($category == 'normal') ? 'active' : ''; ?>">
            Classiques
        </a>

        <a href="cars.php?category=sport<?php echo $sort_param; ?>"
           class="<?php echo ($category == 'sport') ? 'active' : ''; ?>">
            Performance
        </a>

        <a href="cars.php?category=collection<?php echo $sort_param; ?>"
           class="<?php echo ($category == 'collection') ? 'active' : ''; ?>">
            Héritage
        </a>
    </div>

    <?php if ($category == 'normal'): ?>
    <div class="subcategory-filter">
        <a href="cars.php?category=normal<?php echo $sort_param; ?>"
           class="<?php echo empty($subcategory) ? 'active-sub' : ''; ?>">
            Tous
        </a>
        <a href="cars.php?category=normal&subcategory=1<?php echo $sort_param; ?>"
           class="<?php echo ($subcategory == 1) ? 'active-sub' : ''; ?>">
            Compact
        </a>
        <a href="cars.php?category=normal&subcategory=2<?php echo $sort_param; ?>"
           class="<?php echo ($subcategory == 2) ? 'active-sub' : ''; ?>">
            Sedan
        </a>
        <a href="cars.php?category=normal&subcategory=3<?php echo $sort_param; ?>"
           class="<?php echo ($subcategory == 3) ? 'active-sub' : ''; ?>">
            SUV
        </a>
        <a href="cars.php?category=normal&subcategory=4<?php echo $sort_param; ?>"
           class="<?php echo ($subcategory == 4) ? 'active-sub' : ''; ?>">
            Pickup
        </a>
        <a href="cars.php?category=normal&subcategory=5<?php echo $sort_param; ?>"
           class="<?php echo ($subcategory == 5) ? 'active-sub' : ''; ?>">
            Luxury
        </a>
    </div>
    <?php endif; ?>

    <div class="cars-grid">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($car = mysqli_fetch_assoc($result)): ?>
                <?php
                $image_path = 'uploads/products/' . ($car['image'] ?? '');
                $image_exists = !empty($car['image']) && file_exists($image_path);

                if ($car['idcategorie'] == 1) {
                    $badge_class = 'normal';
                    $category_label = 'Classique';
                } elseif ($car['idcategorie'] == 2) {
                    $badge_class = 'sport';
                    $category_label = 'Performance';
                } else {
                    $badge_class = 'collection';
                    $category_label = 'Héritage';
                }

                $sub_name = !empty($car['subcategory_name']) ? $car['subcategory_name'] : '';
                ?>

                <div class="car-card">
                    <div class="car-image">
                        <?php if ($image_exists): ?>
                            <img src="<?php echo htmlspecialchars($image_path); ?>"
                                 alt="<?php echo htmlspecialchars($car['name']); ?>">
                        <?php else: ?>
                            <div class="no-image">
                                🚘
                                <span><?php echo htmlspecialchars($car['name']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="car-info">
                        <h3>
                            <?php echo htmlspecialchars($car['name']); ?>
                            <?php if (!empty($sub_name)): ?>
                                <span class="sub-badge"><?php echo htmlspecialchars($sub_name); ?></span>
                            <?php endif; ?>
                        </h3>

                        <span class="badge badge-<?php echo $badge_class; ?>">
                            <?php echo $category_label; ?>
                        </span>

                        <p class="price">
                            <?php echo number_format($car['price'], 0, ',', ' '); ?> €
                        </p>

                        <a href="car_details.php?id=<?php echo $car['id']; ?>" class="btn">
                            Voir les détails
                        </a>
                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>
            <p class="empty">
                Aucun véhicule ne correspond à votre recherche pour le moment.
            </p>
        <?php endif; ?>
    </div>

</main>

<?php include 'footer.php'; ?>

</body>
</html>