<?php
// ==========================================
// BRUTE FORCE PASSWORD - PHP WEB APPLICATION
// ==========================================

$passwordTarget = "p123";

$characters = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!$#@-";

$result = null;
$totalAttempts = 0;
$elapsedTime = 0;
$started = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $started = true;
    $startTime = microtime(true);

    $charLength = strlen($characters);
    $maxLength = 4;

    // Pencarian kombinasi password untuk demonstrasi lokal
    for ($length = 1; $length <= $maxLength; $length++) {
        $indexes = array_fill(0, $length, 0);

        while (true) {
            $combination = "";

            for ($i = 0; $i < $length; $i++) {
                $combination .= $characters[$indexes[$i]];
            }

            $totalAttempts++;

            if ($combination === $passwordTarget) {
                $result = $combination;
                break 2;
            }

            // Naikkan kombinasi berikutnya
            $position = $length - 1;

            while ($position >= 0) {
                $indexes[$position]++;

                if ($indexes[$position] < $charLength) {
                    break;
                }

                $indexes[$position] = 0;
                $position--;
            }

            if ($position < 0) {
                break;
            }
        }
    }

    $elapsedTime = microtime(true) - $startTime;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Brute Force Password Simulator</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: Arial, sans-serif;
    background: #0b1120;
    color: white;
    min-height: 100vh;
    padding: 30px 15px;
}
.container { max-width: 950px; margin: auto; }
.header { text-align: center; margin-bottom: 35px; }
.header h1 { font-size: 32px; color: #38bdf8; margin-bottom: 12px; }
.header p { color: #94a3b8; line-height: 1.6; }
.card {
    background: #172033;
    border: 1px solid #26364e;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
}
.card h2 { font-size: 19px; margin-bottom: 18px; }
.info { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
.info-box { background: #0f172a; padding: 20px; border-radius: 10px; }
.info-box span { display: block; color: #94a3b8; font-size: 13px; margin-bottom: 10px; }
.info-box strong { color: #38bdf8; font-size: 22px; }
.target { color: #facc15 !important; }
button {
    background: #0284c7;
    border: none;
    padding: 15px 25px;
    border-radius: 8px;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    width: 100%;
    transition: 0.2s;
}
button:hover { background: #0369a1; transform: translateY(-2px); }
.result { border: 1px solid #16a34a; background: #102c27; }
.success { color: #4ade80; font-size: 26px; font-weight: bold; margin: 15px 0; word-break: break-word; }
.stat {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #334155;
}
.stat span { color: #94a3b8; }
.stat strong { text-align: right; color: #38bdf8; }
.footer { text-align: center; color: #64748b; font-size: 12px; margin-top: 30px; }
@media (max-width: 600px) {
    .header h1 { font-size: 24px; }
    .info { grid-template-columns: 1fr; }
    .card { padding: 18px; }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>BRUTE FORCE SIMULATOR</h1>
        <p>Password Security Demonstration<br>PHP Algorithm &amp; Combination Search</p>
    </div>

    <div class="card">
        <h2>System Configuration</h2>
        <div class="info">
            <div class="info-box">
                <span>Target Password (Demo)</span>
                <strong class="target">p123</strong>
            </div>
            <div class="info-box">
                <span>Character Set</span>
                <strong>67 Characters</strong>
            </div>
            <div class="info-box">
                <span>Maximum Length</span>
                <strong>4 Characters</strong>
            </div>
            <div class="info-box">
                <span>Algorithm</span>
                <strong>Brute Force</strong>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Execution Control</h2>
        <form method="POST">
            <button type="submit">▶ START BRUTE FORCE</button>
        </form>
    </div>

    <?php if ($started): ?>
    <div class="card result">
        <h2>✓ Password Successfully Found</h2>
        <div class="success"><?= htmlspecialchars($result ?? "Not Found", ENT_QUOTES, "UTF-8") ?></div>
        <div class="stat"><span>Status</span><strong>SUCCESS</strong></div>
        <div class="stat"><span>Total Attempts</span><strong><?= number_format($totalAttempts) ?></strong></div>
        <div class="stat"><span>Execution Time</span><strong><?= number_format($elapsedTime, 6) ?> seconds</strong></div>
        <div class="stat"><span>Password Length</span><strong><?= strlen($result ?? "") ?> Characters</strong></div>
    </div>
    <?php endif; ?>

    <div class="card">
        <h2>How It Works</h2>
        <div class="stat"><span>01. Initialization</span><strong>Start</strong></div>
        <div class="stat"><span>02. Generate Combination</span><strong>Generate</strong></div>
        <div class="stat"><span>03. Compare Password</span><strong>Validate</strong></div>
        <div class="stat"><span>04. Password Matched</span><strong>Finish</strong></div>
    </div>

    <div class="footer">
        BRUTE FORCE PASSWORD SIMULATOR<br><br>
        Educational Project - PHP Version
    </div>
</div>
</body>
</html>
