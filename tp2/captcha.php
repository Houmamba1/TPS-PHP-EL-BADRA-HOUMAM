<?php
session_start();

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
$code = '';
for ($i = 0; $i < 6; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}

$_SESSION['captcha_code'] = $code;

header('Content-Type: image/svg+xml');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$width = 200;
$height = 60;

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<svg xmlns="http://www.w3.org/2000/svg" width="<?= $width ?>" height="<?= $height ?>" viewBox="0 0 <?= $width ?> <?= $height ?>">
    <rect width="100%" height="100%" fill="#f3f4f6" rx="6" />
    <?php for ($i = 0; $i < 6; $i++): ?>
        <line
            x1="<?= random_int(0, $width) ?>"
            y1="<?= random_int(0, $height) ?>"
            x2="<?= random_int(0, $width) ?>"
            y2="<?= random_int(0, $height) ?>"
            stroke="#cbd5e1"
            stroke-width="1.5"
        />
    <?php endfor; ?>
    <?php for ($i = 0; $i < strlen($code); $i++): ?>
        <?php
        $x = 20 + $i * 28;
        $y = random_int(36, 46);
        $angle = random_int(-18, 18);
        $colors = ['#1e3a8a', '#0f766e', '#7c2d12', '#4c1d95', '#be123c'];
        $color = $colors[array_rand($colors)];
        ?>
        <text
            x="<?= $x ?>"
            y="<?= $y ?>"
            fill="<?= $color ?>"
            font-family="monospace, sans-serif"
            font-size="26"
            font-weight="bold"
            transform="rotate(<?= $angle ?> <?= $x ?> <?= $y ?>)"
        ><?= htmlspecialchars($code[$i]) ?></text>
    <?php endfor; ?>
</svg>
