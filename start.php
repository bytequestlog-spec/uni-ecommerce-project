<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maison Élégance - Bienvenue</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    :root {
        --dark: #12332B;
        --cream: #F6F0E4;
        --gold: #C2A45D;
        --text: #26302B;
        --white: #FFFFFF;
    }

    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        background:
            radial-gradient(circle at top left, rgba(194, 164, 93, 0.18), transparent 32%),
            linear-gradient(135deg, #F6F0E4 0%, #ECE2D0 45%, #F8F5ED 100%);
        font-family: Georgia, 'Times New Roman', serif;
    }

    .hero-section {
        text-align: center;
        padding: 60px 20px 30px;
    }

    .hero-title {
        color: var(--dark);
        font-size: 52px;
        font-weight: bold;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin: 0 0 15px;
        position: relative;
    }

    .hero-title::after {
        content: "";
        display: block;
        width: 90px;
        height: 2px;
        background-color: var(--gold);
        margin: 22px auto 0;
    }

    .hero-subtitle {
        color: var(--text);
        font-size: 24px;
        font-weight: bold;
        margin: 20px 0 15px;
    }

    .hero-description {
        max-width: 720px;
        margin: 0 auto 40px;
        font-size: 17px;
        line-height: 1.8;
        color: var(--text);
    }

    .carousel-container {
        margin-top: 40px;
        perspective: 1200px;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .carousel-fan {
        position: relative;
        width: 580px;
        height: 780px;
        display: flex;
        justify-content: center;
        align-items: center;
        transform-style: preserve-3d;
    }

    .item {
        position: absolute;
        width: 400px;
        height: 600px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(18, 51, 43, 0.2);
        cursor: pointer;
        transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .item.active {
        transform: translateZ(200px);
        z-index: 10;
        opacity: 1;
    }

    .item.left {
        transform: translateX(-250px) translateZ(-150px) rotateY(30deg);
        z-index: 5;
        opacity: 0.6;
    }

    .item.right {
        transform: translateX(250px) translateZ(-150px) rotateY(-30deg);
        z-index: 5;
        opacity: 0.6;
    }

    .item.hidden {
        transform: translateZ(-500px);
        opacity: 0;
        z-index: 1;
    }

    .cta-section {
        text-align: center;
        padding: 50px 20px 80px;
    }

    .cta-text {
        color: var(--dark);
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 35px;
        letter-spacing: 1px;
    }

    .start-btn {
        display: inline-block;
        padding: 18px 60px;
        background-color: var(--dark);
        color: var(--cream);
        font-size: 20px;
        font-weight: bold;
        letter-spacing: 1px;
        text-decoration: none;
        border-radius: 999px;
        border: 1px solid var(--gold);
        transition: all 0.3s ease;
        font-family: Georgia, 'Times New Roman', serif;
    }

    .start-btn:hover {
        background-color: var(--gold);
        color: var(--dark);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(194, 164, 93, 0.35);
    }

    @media screen and (max-width: 900px) {
        .hero-title {
            font-size: 34px;
        }

        .hero-subtitle {
            font-size: 20px;
        }

        .carousel-fan {
            width: 100%;
            height: 500px;
        }

        .item {
            width: 280px;
            height: 400px;
        }

        .item.left {
            transform: translateX(-150px) translateZ(-100px) rotateY(25deg);
        }

        .item.right {
            transform: translateX(150px) translateZ(-100px) rotateY(-25deg);
        }
    }

    @media screen and (max-width: 600px) {
        .hero-title {
            font-size: 28px;
        }

        .item {
            width: 220px;
            height: 320px;
        }

        .item.left {
            transform: translateX(-100px) translateZ(-80px) rotateY(20deg);
        }

        .item.right {
            transform: translateX(100px) translateZ(-80px) rotateY(-20deg);
        }

        .start-btn {
            padding: 15px 40px;
            font-size: 18px;
        }
    }
</style>
<body>
    <div class="hero-section">
        <h1 class="hero-title">bienvenue à Maison Élégance</h1>
        <h2 class="hero-subtitle">Votre prochaine voiture vous attend ici !</h2>
        <p class="hero-description">
            Nous ne vendons pas seulement des voitures - nous réalisons votre passion avec qualité,
            transparence et des garanties qui vous assurent une tranquillité totale dès le premier jour.
        </p>
    </div>

    <div class="carousel-container">
        <div class="carousel-fan">
            <img src="start/audi-r8.jpg" class="item left" alt="Voiture 1">
            <img src="start/normal-cars.jpg" class="item left" alt="Voiture 2">
            <img src="start/toyota-hilux.jpg" class="item left" alt="Voiture 3">
            <img src="start/toyota-corolla.jpg" class="item active" alt="Voiture 4">
            <img src="start/photo5.jpg" class="item right" alt="Voiture 5">
            <img src="start/photo6.jpg" class="item right" alt="Voiture 6">
            <img src="start/photo7.jpg" class="item right" alt="Voiture 7">
            <img src="start/photo8.jpg" class="item right" alt="Voiture 8">
        </div>
    </div>

    <div class="cta-section">
        <h2 class="cta-text">&lt; Parcourez notre collection dès maintenant et commencez votre voyage &gt;</h2>
        <a class="start-btn" href="index.php">Start</a>
    </div>

    <script>
        const items = document.querySelectorAll('.item');

        items.forEach((item, index) => {
            item.addEventListener('click', () => {
                moveCarousel(index);
            });
        });

        function moveCarousel(clickedIndex) {
            items.forEach((item, index) => {
                item.classList.remove('active', 'left', 'right', 'hidden');

                if (index === clickedIndex) {
                    item.classList.add('active');
                } else if (index === (clickedIndex - 1 + items.length) % items.length) {
                    item.classList.add('left');
                } else {
                    item.classList.add('right');
                }
            });
        }
    </script>
</body>
</html>