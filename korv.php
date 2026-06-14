<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: pood.php");
    exit();
}
$nimi = $_POST['toote_nimi'];
$hind = $_POST['toote_hind'];
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Tellimus edastatud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="p-5">
<div class="container text-center" style="max-width: 500px;">
    <div class="card p-4 shadow-sm border-top border-success border-4">
        <h3 class="text-success fw-bold mb-3">✅ Tellimus edastatud kööki</h3>
        <p class="text-muted">Toode: <strong><?php echo htmlspecialchars($nimi); ?></strong></p>
        <div class="bg-light p-3 rounded my-3">
            <span class="text-secondary small d-block">Arvestuslik kulu:</span>
            <span class="fs-4 fw-bold text-dark"><?php echo htmlspecialchars($hind); ?> €</span>
        </div>
        <a href="pood.php" class="btn btn-secondary btn-sm">Tagasi paneeli</a>
    </div>
</div>
</body>
</html>
