<?php
include_once 'Database.php';
include_once 'Ulduz.php';
include_once 'Planet.php';

$database = new Database();
$db = $database->getConnection();

 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    if (isset($_POST['ulduz_yarat'])) {
        $ulduz = new Ulduz($db, $_POST['ad'], $_POST['kutle'], $_POST['temp']);
        if($ulduz->yaddaSaxla()) {
            echo "<p style='color:orange;'>✨ Ulduz (".$_POST['ad'].") bazaya uçdu!</p>";
        }
    }

   
    if (isset($_POST['planet_yarat'])) {
 
        $heyat = isset($_POST['heyat']) ? 1 : 0;
        $planet = new Planet($db, $_POST['ad'], $_POST['kutle'], $heyat);
        if($planet->yaddaSaxla()) {
            echo "<p style='color:cyan;'>🌍 Planet (".$_POST['ad'].") orbitə oturdu!</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Kainatın İdarəetmə Paneli</title>
    <style>
        body { font-family: sans-serif; display: flex; gap: 50px; padding: 20px; background: #1a1a1a; color: white; }
        .form-box { border: 2px solid #444; padding: 20px; border-radius: 10px; background: #2a2a2a; width: 300px; }
        input, button { width: 100%; margin: 10px 0; padding: 8px; border-radius: 5px; border: none; }
        button { cursor: pointer; font-weight: bold; }
        .btn-ulduz { background: orange; }
        .btn-planet { background: cyan; }
    </style>
</head>
<body>

    <div class="form-box">
        <h3>🌟 Yeni Ulduz</h3>
        <form method="POST">
            <input type="text" name="ad" placeholder="Ulduzun adı" required>
            <input type="number" step="0.01" name="kutle" placeholder="Kütləsi" required>
            <input type="number" name="temp" placeholder="Temperatur (K)" required>
            <button type="submit" name="ulduz_yarat" class="btn-ulduz">Ulduzu Yarat</button>
        </form>
    </div>

    <div class="form-box">
        <h3>🌍 Yeni Planet</h3>
        <form method="POST">
            <input type="text" name="ad" placeholder="Planetin adı" required>
            <input type="number" step="0.000001" name="kutle" placeholder="Kütləsi" required>
            <label><input type="checkbox" name="heyat"> Həyat varmı?</label>
            <button type="submit" name="planet_yarat" class="btn-planet">Planeti Yarat</button>
        </form>
    </div>

</body>
</html>