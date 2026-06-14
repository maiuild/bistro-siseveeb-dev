<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kasutaja = $_POST['username'];
    $parool = $_POST['password'];

    // SQL-süstele avatud päring
    $sql = "SELECT id, username, role FROM users WHERE password = '$parool' AND username = '$kasutaja'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        header("Location: pood.php");
        exit();
    } else {
        $error = "Vale kasutajatunnus või salasõna!";
    }
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Sisselogimine - Kesklinna Bistroo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light d-flex align-items-center vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Kesklinna Bistroo</h2>
                <p class="text-muted small">Töötajate siseveeb & tellimuste keskkond</p>
            </div>
            
            <div class="card p-4 shadow-sm">
                <?php if($error): ?>
                    <div class="alert alert-danger p-2 small text-center"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Kasutajatunnus</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Salasõna</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button type="submit" class="btn text-white w-100 fw-bold" style="background-color: var(--primary-color);">Sisene süsteemi</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
