<?php
session_start();

$success = '';
$error = '';
$nom = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $captchaInput = trim($_POST['captcha'] ?? '');
    $expectedCaptcha = $_SESSION['captcha_code'] ?? '';

    if ($nom === '' || $email === '' || $message === '') {
        $error = "Veuillez remplir tous les champs.";
    } elseif ($expectedCaptcha === '' || $captchaInput !== $expectedCaptcha) {
        $error = "Code CAPTCHA incorrect (sensible à la casse). Un nouveau code a été généré.";
        // Renouvellement automatique en cas d'échec
        unset($_SESSION['captcha_code']);
    } else {
        $success = "Formulaire envoyé avec succès ! Merci " . htmlspecialchars($nom) . ".";
        unset($_SESSION['captcha_code']);
        $nom = $email = $message = '';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP 02 — Vérification CAPTCHA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>TP 02 — Système CAPTCHA</h1>
    <p class="subtitle">Vérification anti-robot avec $_SESSION et sensibilité à la casse</p>

    <div class="card">
        <?php if ($success !== ''): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="form-group">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" required value="<?= htmlspecialchars($nom) ?>" placeholder="Votre nom">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>" placeholder="vous@exemple.com">
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="3" required placeholder="Votre message..."><?= htmlspecialchars($message) ?></textarea>
            </div>

            <div class="form-group">
                <label>Vérification anti-robot</label>
                <div class="captcha-box">
                    <img id="captcha-img" class="captcha-img" src="captcha.php?t=<?= time() ?>" alt="Code CAPTCHA">
                    <button type="button" class="btn btn-refresh" onclick="refreshCaptcha()">↻ Rafraîchir</button>
                </div>
                <input type="text" name="captcha" required autocomplete="off" placeholder="Recopiez le code ci-dessus">
                <span class="hint">Attention : le code est sensible à la casse (majuscules/minuscules).</span>
            </div>

            <button type="submit" class="btn btn-primary">Envoyer le formulaire</button>
        </form>
    </div>
</div>

<script>
function refreshCaptcha() {
    document.getElementById('captcha-img').src = 'captcha.php?t=' + Date.now();
}
</script>
</body>
</html>
