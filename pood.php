<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['lisatoode'])) {
    $nimi = $_POST['nimi'];
    $kirjeldus = $_POST['kirjeldus'];
    $hind = $_POST['hind'];
    $pilt = !empty($_POST['pilt']) ? $_POST['pilt'] : 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=600&q=80';

    $insert_sql = "INSERT INTO products (name, description, price, image_url) VALUES ('$nimi', '$kirjeldus', '$hind', '$pilt')";
    mysqli_query($conn, $insert_sql);
}

$tooted_result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Paneel - Kesklinna Bistroo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-bistro mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold mb-0">🍽️ Menüü & Tellimuste Juhtpaneel</span>
        <div class="small text-end">
            <span class="text-muted">Kasutaja: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span> | 
            <a href="logout.php" class="text-danger text-decoration-none">Logi välja</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card p-4 shadow-sm">
                <h5 class="fw-bold mb-3 text-secondary">Lisa uus roog menüüsse</h5>
                <form method="POST">
                    <div class="mb-2">
                        <label class="small fw-bold">Toidu nimetus:</label>
                        <input type="text" name="nimi" class="form-control" placeholder="nt Päevapraad" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Kirjeldus / Koostis:</label>
                        <textarea name="kirjeldus" class="form-control" rows="3" placeholder="Toidu lühike kirjeldus..." required></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Pildi URL:</label>
                        <input type="text" name="pilt" class="form-control" placeholder="Otseviide pildile...">
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Hind (€):</label>
                        <input type="text" name="hind" class="form-control" value="8.50">
                    </div>
                    <button type="submit" name="lisatoode" class="btn text-white w-100 fw-bold" style="background-color: var(--primary-color);">Salvesta menüüsse</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <h4 class="fw-bold mb-3 text-secondary">Hetkel menüüs</h4>
            <div class="row">
                <?php while($row = mysqli_fetch_assoc($tooted_result)): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo $row['image_url']; ?>" class="product-img" alt="Toit">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($row['name']); ?></h6>
                                <span class="price-tag"><?php echo $row['price']; ?> €</span>
                            </div>
                            
                            <p class="text-muted small flex-grow-1 mb-3"><?php echo $row['description']; ?></p>
                            
                            <form method="POST" action="korv.php">
                                <input type="hidden" name="toote_nimi" value="<?php echo htmlspecialchars($row['name']); ?>">
                                <input type="hidden" name="toote_hind" value="<?php echo $row['price']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-secondary w-100 fw-bold">Saada kööki / Telli</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
