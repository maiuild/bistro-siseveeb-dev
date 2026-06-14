<?php
// Keelame PHP 8-l automaatsed krahhid, et saaksime ise vigu püüda ja kuvada
mysqli_report(MYSQLI_REPORT_OFF);

$db_host = "localhost";
$db_user = "veebikasutaja";
$db_pass = "KoolitusParool123";
$db_name = "epood_db";

// @ märk käsu ees takistab ekraanile koledate süsteemivigade pildumist
$conn = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("<div style='background:#f8d7da; color:#721c24; padding:20px; border-radius:8px; margin:30px; font-family:sans-serif; border: 1px solid #f5c6cb;'>
            <h3 style='margin-top:0;'>🚨 Andmebaasi ühenduse tõrge!</h3>
            <p>Veebiserver sai edukalt käima, kuid kood ei suuda luua ühendust andmebaasiga aadressil <strong>$db_host</strong>.</p>
            <small>Vihje: Kontrolli, kas su andmebaasi masin (IP-ga .67) on sisse lülitatud ja samas võrgus.</small>
         </div>");
}
mysqli_set_charset($conn, "utf8mb4");
?>
