<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'connect.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Maison Élégance - Start</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* -------------------------- START PAGE STYLE VOYAGE -------------------------- */

.start-voyage-body {
    margin: 0;
    background: #071713;
    overflow-x: hidden;
}

.voyage-start {
    position: relative;
    min-height: calc(100vh - 72px);
    background:
        radial-gradient(circle at center, rgba(194, 164, 93, 0.15), transparent 35%),
        linear-gradient(135deg, #061411 0%, #12332B 50%, #050D0B 100%);
    overflow: hidden;
    font-family: Georgia, 'Times New Roman', serif;
    color: #F6F0E4;
    padding: 55px 6% 65px;
}

.voyage-dark-bg {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(to bottom, rgba(5, 13, 11, 0.35), rgba(5, 13, 11, 0.96)),
        url("images/mercedes-sclass.jpg");
    background-size: cover;
    background-position: center;
    opacity: 0.18;
    filter: blur(3px);
    transform: scale(1.07);
}

.voyage-header-text {
    position: relative;
    z-index: 5;
    text-align: center;
    margin-bottom: 35px;
}

.voyage-header-text span {
    display: block;
    color: #C2A45D;
    letter-spacing: 7px;
    text-transform: uppercase;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 14px;
}

.voyage-header-text h1 {
    color: #F6F0E4;
    font-size: 58px;
    letter-spacing: 4px;
    text-transform: uppercase;
    margin: 0;
    line-height: 1;
}

.voyage-header-text h1::after {
    content: "";
    display: block;
    width: 90px;
    height: 2px;
    background: #C2A45D;
    margin: 22px auto 0;
}

.voyage-header-text p {
    color: #D8C9A7;
    max-width: 720px;
    margin: 22px auto 0;
    font-size: 17px;
    line-height: 1.7;
}

/* Carousel central */

.voyage-carousel {
    position: relative;
    z-index: 5;
    height: 430px;
    max-width: 1120px;
    margin: 0 auto;
}

.voyage-card {
    position: absolute;
    top: 50%;
    overflow: hidden;
    background: #F6F0E4;
    border: 1px solid rgba(194, 164, 93, 0.38);
    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.55);
    transition: 0.65s ease;
}

.voyage-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Carte centrale verticale */

.card-center {
    width: 330px;
    height: 405px;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 6;
    border-radius: 8px;
}

.card-center.changing {
    opacity: 0.45;
    transform: translate(-50%, -50%) scale(0.94);
}

/* Cartes proches */

.card-left,
.card-right {
    width: 265px;
    height: 335px;
    z-index: 4;
    opacity: 0.72;
    filter: brightness(0.72);
    border-radius: 6px;
}

.card-left {
    left: 27%;
    transform: translate(-50%, -50%) rotate(-3deg);
}

.card-right {
    right: 27%;
    transform: translate(50%, -50%) rotate(3deg);
}

/* Cartes éloignées */

.card-far-left,
.card-far-right {
    width: 210px;
    height: 280px;
    z-index: 2;
    opacity: 0.38;
    filter: brightness(0.55);
    border-radius: 6px;
}

.card-far-left {
    left: 10%;
    transform: translate(-50%, -50%) rotate(-7deg);
}

.card-far-right {
    right: 10%;
    transform: translate(50%, -50%) rotate(7deg);
}

/* Texte sur la carte */

.voyage-card-text {
    position: absolute;
    inset: auto 0 0 0;
    padding: 26px 20px;
    text-align: center;
    background: linear-gradient(to top, rgba(6, 20, 17, 0.95), transparent);
}

.voyage-card-text h2 {
    margin: 0;
    color: #F6F0E4;
    font-size: 27px;
    letter-spacing: 1px;
}

.voyage-card-text p {
    color: #C2A45D;
    text-transform: uppercase;
    letter-spacing: 3px;
    font-size: 12px;
    font-weight: bold;
    margin: 8px 0;
}

.voyage-card-text span {
    display: block;
    color: #E6DBC8;
    font-size: 13px;
    line-height: 1.45;
}

/* Flèches */

.voyage-arrow {
    position: absolute;
    top: 50%;
    z-index: 10;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 1px solid rgba(194, 164, 93, 0.65);
    background: rgba(6, 20, 17, 0.68);
    color: #C2A45D;
    font-size: 42px;
    line-height: 0.8;
    cursor: pointer;
    transition: 0.3s ease;
}
.voyage-arrow:hover {
    background: #C2A45D;
    color: #12332B;
}

.voyage-arrow.left {
    left: 1%;
}

.voyage-arrow.right {
    right: 1%;
}

/* Bas */

.voyage-bottom {
    position: relative;
    z-index: 5;
    text-align: center;
    margin-top: 20px;
}

.voyage-bottom p {
    color: #F6F0E4;
    font-size: 21px;
    font-weight: bold;
    margin-bottom: 22px;
}

.voyage-bottom a {
    display: inline-block;
    background: #C2A45D;
    color: #12332B;
    padding: 15px 54px;
    border-radius: 999px;
    text-decoration: none;
    font-weight: bold;
    font-size: 18px;
    letter-spacing: 1px;
    transition: 0.3s ease;
}

.voyage-bottom a:hover {
    background: #F6F0E4;
    transform: translateY(-4px);
}

/* Responsive */

@media screen and (max-width: 950px) {
    .voyage-header-text h1 {
        font-size: 36px;
    }

    .voyage-carousel {
        height: 350px;
    }

    .card-center {
        width: 280px;
        height: 350px;
    }

    .card-left,
    .card-right {
        width: 220px;
        height: 290px;
    }

    .card-far-left,
    .card-far-right {
        display: none;
    }

    .card-left {
        left: 18%;
    }

    .card-right {
        right: 18%;
    }
}

@media screen and (max-width: 650px) {
    .voyage-card:not(.card-center) {
        display: none;
    }

    .card-center {
        width: 290px;
        height: 365px;
    }

    .voyage-header-text h1 {
        font-size: 30px;
    }

    .voyage-bottom p {
        font-size: 16px;
    }
    /* -------------------------- START BOTTOM PREMIUM -------------------------- */

.luxury-bottom {
    max-width: 760px;
    margin: 28px auto 0;
    padding: 26px 30px;
    border-top: 1px solid rgba(194, 164, 93, 0.35);
    text-align: center;
}

.luxury-bottom span {
    display: block;
    color: #C2A45D;
    text-transform: uppercase;
    letter-spacing: 4px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 10px;
}

.luxury-bottom h3 {
    color: #F6F0E4;
    font-size: 28px;
    margin: 0 0 12px;
}

.luxury-bottom p {
    color: #D8C9A7;
    font-size: 16px;
    line-height: 1.7;
    margin: 0 0 22px;
}

.start-actions {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.start-btn{
    display: inline-block;
    text-decoration: none;
    padding: 13px 34px;
    border-radius: 999px;
    font-family: Georgia, 'Times New Roman', serif;
    font-weight: bold;
    letter-spacing: 1px;
    transition: 0.3s ease;
}

.start-primary-btn {
    background-color: #C2A45D;
    color: #12332B;
    border: 1px solid #C2A45D;
}

.start-primary-btn:hover {
    background-color: #F6F0E4;
    border-color: #F6F0E4;
    transform: translateY(-3px);
}

.start-secondary-btn {
    background-color: transparent;
    color: #C2A45D;
    border: 1px solid rgba(194, 164, 93, 0.7);
}

.start-secondary-btn:hover {
    background-color: #C2A45D;
    color: #12332B;
    transform: translateY(-3px);
}
}
    </style>
</head>

<body class="start-voyage-body">

<?php include 'navbar.php'; ?>

<section class="voyage-start">

    <div class="voyage-dark-bg"></div>

    <div class="voyage-header-text">
        <span>Maison Élégance</span>
        <h1 id="voyageTitle">Porsche 911</h1>
        <p id="voyageSubtitle">Performance maîtrisée, élégance intemporelle.</p>
    </div>

    <div class="voyage-carousel">

        <button class="voyage-arrow left" onclick="prevVoyageCar()">‹</button>

        <div class="voyage-card card-far-left">
            <img id="imgFarLeft" src="images/jaguar-etype-1961.jpg" alt="">
        </div>

        <div class="voyage-card card-left">
            <img id="imgLeft" src="images/ford-mustang-1969.jpg" alt="">
        </div>

        <div class="voyage-card card-center">
            <img id="imgCenter" src="images/porsche-911.jpg" alt="">

            <div class="voyage-card-text">
                <h2 id="carName">Porsche 911</h2>
                <p id="carCategory">Performance</p>
                <span id="carDescription">
                    Une icône sportive pensée pour ceux qui recherchent puissance, précision et distinction.
                </span>
            </div>
        </div>

        <div class="voyage-card card-right">
            <img id="imgRight" src="images/audi-r8.jpg" alt="">
        </div>

        <div class="voyage-card card-far-right">
            <img id="imgFarRight" src="images/mercedes-sclass.jpg" alt="">
        </div>

        <button class="voyage-arrow right" onclick="nextVoyageCar()">›</button>

    </div>

    <div class="voyage-bottom luxury-bottom">
        <span>Votre parcours commence ici</span>

        <h3>Explorez l’univers Maison Élégance</h3>

        <p>
            Une sélection confidentielle de véhicules classiques, sportifs et d’héritage.
        </p>

        <div class="start-actions">
            <a href="index.php" class="start-btn">Entrer</a>
        </div>
    </div>

</section>

<script>
const voyageCars = [
    {
        name: "Porsche 911",
        category: "Performance",
        description: "Une icône sportive pensée pour ceux qui recherchent puissance, précision et distinction.",
        image: "images/porsche-911.jpg"
    },
    {
        name: "Audi R8",
        category: "Performance",
        description: "Une supercar raffinée, entre technologie, puissance et présence remarquable.",
        image: "images/audi-r8.jpg"
    },
    {
        name: "Mercedes S-Class",
        category: "Classique",
        description: "Le confort exécutif dans sa forme la plus élégante et la plus silencieuse.",
        image: "images/mercedes-sclass.jpg"
    },
    {
        name: "Ford Mustang 1969",
        category: "Héritage",
        description: "Une légende américaine, brute, rare et chargée d’histoire automobile.",
        image: "images/ford-mustang-1969.jpg"
    },
    {
        name: "Jaguar E-Type 1961",
        category: "Héritage",
        description: "Une silhouette mythique, symbole de charme, de finesse et de patrimoine.",
        image: "images/jaguar-etype-1961.jpg"
    }
];

let currentVoyage = 0;

function updateVoyageCarousel() {
    const total = voyageCars.length;

    const farLeft = (currentVoyage - 2 + total) % total;
    const left = (currentVoyage - 1 + total) % total;
    const center = currentVoyage;
    const right = (currentVoyage + 1) % total;
    const farRight = (currentVoyage + 2) % total;

    document.querySelector(".card-center").classList.add("changing");

    setTimeout(() => {
        document.getElementById("imgFarLeft").src = voyageCars[farLeft].image;
        document.getElementById("imgLeft").src = voyageCars[left].image;
        document.getElementById("imgCenter").src = voyageCars[center].image;
        document.getElementById("imgRight").src = voyageCars[right].image;
        document.getElementById("imgFarRight").src = voyageCars[farRight].image;
        document.getElementById("voyageTitle").textContent = voyageCars[center].name;
        document.getElementById("voyageSubtitle").textContent = voyageCars[center].description;

        document.getElementById("carName").textContent = voyageCars[center].name;
        document.getElementById("carCategory").textContent = voyageCars[center].category;
        document.getElementById("carDescription").textContent = voyageCars[center].description;

        document.querySelector(".card-center").classList.remove("changing");
    }, 250);
}

function nextVoyageCar() {
    currentVoyage = (currentVoyage + 1) % voyageCars.length;
    updateVoyageCarousel();
}

function prevVoyageCar() {
    currentVoyage = (currentVoyage - 1 + voyageCars.length) % voyageCars.length;
    updateVoyageCarousel();
}

setInterval(nextVoyageCar, 3500);
</script>

</body>
</html>