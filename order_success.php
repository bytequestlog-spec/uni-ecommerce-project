<?php
session_start();
require_once 'connect.php';

// If someone tries to access this page directly without placing an order, kick them out
if (!isset($_SESSION['last_order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id   = (int)$_SESSION['last_order_id'];
$address    = $_SESSION['last_order_address'];

// Fetch order items for the summary
$items_query = "
    SELECT p.name, p.image, l.Quantite, l.PrixUnitaire
    FROM LIGNECOMMANDE l
    JOIN products p ON l.id = p.id
    WHERE l.IdCommande = $order_id
";
$items_result = mysqli_query($conn, $items_query);

$grand_total = 0;
$items = [];
while ($row = mysqli_fetch_assoc($items_result)) {
    $row['subtotal'] = $row['Quantite'] * $row['PrixUnitaire'];
    $grand_total += $row['subtotal'];
    $items[] = $row;
}

// Clear the session order data so the page can't be revisited
unset($_SESSION['last_order_id']);
unset($_SESSION['last_order_address']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande confirmée - Maison Élégance</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-section {
            min-height: 80vh;
            background-color: var(--cream);
            padding: 70px 8%;
            font-family: Georgia, 'Times New Roman', serif;
        }

        .success-container {
            max-width: 780px;
            margin: 0 auto;
        }

        /* Top confirmation banner */
        .success-banner {
            background-color: var(--dark);
            color: var(--cream);
            padding: 45px 40px;
            border-left: 4px solid var(--gold);
            box-shadow: 0 20px 50px rgba(18, 51, 43, 0.2);
            text-align: center;
            margin-bottom: 35px;
        }

        .success-banner .checkmark {
            font-size: 52px;
            display: block;
            margin-bottom: 18px;
        }

        .success-banner .order-label {
            color: var(--gold);
            font-size: 12px;
            letter-spacing: 5px;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
            margin-bottom: 14px;
        }

        .success-banner h1 {
            font-size: 38px;
            color: var(--cream);
            margin: 0 0 12px;
            letter-spacing: 1px;
        }

        .success-banner .order-number {
            font-size: 18px;
            color: var(--gold);
            font-weight: bold;
        }

        /* Info cards row */
        .success-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 35px;
        }

        .meta-card {
            background-color: var(--white);
            padding: 24px 28px;
            border-left: 3px solid var(--gold);
            box-shadow: 0 12px 30px rgba(18, 51, 43, 0.1);
        }

        .meta-card .meta-label {
            color: var(--gold);
            font-size: 11px;
            letter-spacing: 4px;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }

        .meta-card p {
            color: var(--dark);
            font-size: 16px;
            margin: 0;
            line-height: 1.6;
        }

        /* Order summary table */
        .success-summary {
            background-color: var(--white);
            border-left: 3px solid var(--gold);
            box-shadow: 0 12px 30px rgba(18, 51, 43, 0.1);
            margin-bottom: 35px;
            overflow: hidden;
        }

        .summary-title {
            background-color: var(--dark);
            color: var(--gold);
            padding: 16px 24px;
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table th {
            background-color: rgba(18, 51, 43, 0.06);
            color: var(--dark);
            padding: 14px 20px;
            text-align: left;
            font-size: 13px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .summary-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #e8e0d0;
            color: var(--text);
            font-size: 15px;
            vertical-align: middle;
        }

        .summary-table td img {
            width: 60px;
            height: 44px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 12px;
            vertical-align: middle;
            border: 1px solid #e0d8c8;
        }

        .summary-table td strong {
            color: var(--dark);
        }

        .summary-table tr:last-child td {
            border-bottom: none;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-top: 2px solid var(--gold);
            background-color: rgba(194, 164, 93, 0.06);
        }

        .summary-total span {
            color: var(--dark);
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .summary-total strong {
            color: var(--gold);
            font-size: 26px;
        }

        /* Action buttons */
        .success-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .success-actions a {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 15px 24px;
            font-family: Georgia, 'Times New Roman', serif;
            font-weight: bold;
            letter-spacing: 1px;
            transition: 0.3s ease;
            font-size: 15px;
        }

        .btn-primary-success {
            background-color: var(--dark);
            color: var(--cream);
            border: 1px solid var(--dark);
        }

        .btn-primary-success:hover {
            background-color: var(--gold);
            color: var(--dark);
            border-color: var(--gold);
        }

        .btn-secondary-success {
            background-color: transparent;
            color: var(--dark);
            border: 1px solid var(--gold);
        }

        .btn-secondary-success:hover {
            background-color: var(--gold);
            color: var(--dark);
        }

        @media (max-width: 600px) {
            .success-meta { grid-template-columns: 1fr; }
            .success-banner h1 { font-size: 28px; }
            .success-actions { flex-direction: column; }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="success-section">
    <div class="success-container">

        <!-- Confirmation banner -->
        <div class="success-banner">
            <span class="checkmark">✔</span>
            <span class="order-label">Commande confirmée</span>
            <h1>Merci pour votre confiance</h1>
            <p class="order-number">Commande n° #<?php echo $order_id; ?></p>
        </div>

        <!-- Meta info -->
        <div class="success-meta">
            <div class="meta-card">
                <span class="meta-label">Date de commande</span>
                <p><?php echo date('d/m/Y'); ?></p>
            </div>
            <div class="meta-card">
                <span class="meta-label">Adresse de livraison</span>
                <p><?php echo htmlspecialchars($address); ?></p>
            </div>
            <div class="meta-card">
                <span class="meta-label">Statut</span>
                <p>En cours de traitement</p>
            </div>
            <div class="meta-card">
                <span class="meta-label">Client</span>
                <p><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
            </div>
        </div>

        <!-- Order summary -->
        <div class="success-summary">
            <div class="summary-title">Récapitulatif de la commande</div>
            <table class="summary-table">
                <thead>
                    <tr>
                        <th>Véhicule</th>
                        <th>Prix unitaire</th>
                        <th>Qté</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <img src="uploads/products/<?php echo htmlspecialchars($item['image']); ?>"
                                     alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                            </td>
                            <td><?php echo number_format($item['PrixUnitaire'], 0, ',', ' '); ?> €</td>
                            <td><?php echo $item['Quantite']; ?></td>
                            <td><strong><?php echo number_format($item['subtotal'], 0, ',', ' '); ?> €</strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="summary-total">
                <span>Total de la commande</span>
                <strong><?php echo number_format($grand_total, 0, ',', ' '); ?> €</strong>
            </div>
        </div>

        <!-- Action buttons -->
        <div class="success-actions">
            <a href="cars.php" class="btn-secondary-success">Continuer la navigation</a>
            <a href="index.php" class="btn-primary-success">Retour à l'accueil</a>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
