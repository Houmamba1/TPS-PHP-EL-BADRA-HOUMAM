<?php
require_once 'config.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $filiere = trim($_POST['filiere'] ?? '');

    if ($nom === '' || $prenom === '' || $email === '' || $filiere === '') {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE etudiants SET nom = :nom, prenom = :prenom, email = :email, filiere = :filiere WHERE id = :id");
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':filiere' => $filiere,
                ':id' => $id,
            ]);
            header('Location: index.php?updated=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = "Cet email est déjà utilisé.";
            } else {
                $error = "Erreur lors de la mise à jour : " . $e->getMessage();
            }
        }
    }
}

$stmt = $pdo->prepare("SELECT id, nom, prenom, email, filiere FROM etudiants WHERE id = :id");
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Étudiant — TP 01</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Modifier un étudiant</h1>
    <p class="subtitle">Mise à jour de l'enregistrement #<?= (int) $etudiant['id'] ?></p>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="edit.php?id=<?= (int) $etudiant['id'] ?>">
            <input type="hidden" name="id" value="<?= (int) $etudiant['id'] ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" required value="<?= htmlspecialchars($etudiant['nom']) ?>">
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" required value="<?= htmlspecialchars($etudiant['prenom']) ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($etudiant['email']) ?>">
                </div>
                <div class="form-group">
                    <label for="filiere">Filière</label>
                    <input type="text" id="filiere" name="filiere" required value="<?= htmlspecialchars($etudiant['filiere']) ?>">
                </div>
            </div>
            <div style="margin-top: 1rem; display: flex; gap: 0.75rem;">
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                <a href="index.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
