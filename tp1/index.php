<?php
require_once 'config.php';

$message = '';
$error = '';

// Suppression d'un enregistrement (DELETE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];
    if ($deleteId > 0) {
        $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
        $stmt->execute([':id' => $deleteId]);
        $message = "Étudiant supprimé avec succès.";
    }
}

// Ajout d'un nouvel élément (INSERT)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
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
            $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, email, filiere) VALUES (:nom, :prenom, :email, :filiere)");
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':filiere' => $filiere,
            ]);
            $message = "Étudiant ajouté avec succès !";
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = "Cet email est déjà utilisé.";
            } else {
                $error = "Erreur lors de l'ajout : " . $e->getMessage();
            }
        }
    }
}

// Message de retour après modification
if (isset($_GET['updated'])) {
    $message = "Enregistrement mis à jour avec succès !";
}

// Recherche et tri (SELECT)
$search = trim($_GET['search'] ?? '');
$allowedSorts = ['id', 'nom', 'prenom', 'filiere', 'created_at'];
$sort = in_array($_GET['sort'] ?? '', $allowedSorts, true) ? $_GET['sort'] : 'created_at';
$order = (($_GET['order'] ?? 'DESC') === 'ASC') ? 'ASC' : 'DESC';

$sql = "SELECT id, nom, prenom, email, filiere, created_at FROM etudiants";
$params = [];

if ($search !== '') {
    $sql .= " WHERE nom LIKE :search OR prenom LIKE :search OR email LIKE :search OR filiere LIKE :search";
    $params[':search'] = '%' . $search . '%';
}

$sql .= " ORDER BY $sort $order";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$etudiants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP 01 — CRUD PHP & MySQL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>TP 01 — Gestion des Étudiants (CRUD)</h1>
    <p class="subtitle">Interface web PHP &amp; MySQL avec PDO et requêtes préparées</p>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Ajouter un étudiant</h2>
        <form method="POST" action="index.php">
            <input type="hidden" name="action" value="add">
            <div class="form-grid">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" required placeholder="Ex: Dahmani">
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" required placeholder="Ex: Sondosse">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="exemple@ecole.ma">
                </div>
                <div class="form-group">
                    <label for="filiere">Filière</label>
                    <input type="text" id="filiere" name="filiere" required placeholder="Ex: Génie Informatique">
                </div>
            </div>
            <div style="margin-top: 1rem;">
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Liste des étudiants (<?= count($etudiants) ?>)</h2>
        <form method="GET" action="index.php" class="toolbar">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Rechercher par nom, prénom, email ou filière...">
            <select name="sort">
                <option value="created_at" <?= $sort === 'created_at' ? 'selected' : '' ?>>Trier par date</option>
                <option value="nom" <?= $sort === 'nom' ? 'selected' : '' ?>>Trier par nom</option>
                <option value="prenom" <?= $sort === 'prenom' ? 'selected' : '' ?>>Trier par prénom</option>
                <option value="filiere" <?= $sort === 'filiere' ? 'selected' : '' ?>>Trier par filière</option>
            </select>
            <select name="order">
                <option value="DESC" <?= $order === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
                <option value="ASC" <?= $order === 'ASC' ? 'selected' : '' ?>>Croissant</option>
            </select>
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn btn-secondary">Réinitialiser</a>
            <?php endif; ?>
        </form>

        <?php if (empty($etudiants)): ?>
            <p class="empty">Aucun enregistrement trouvé.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Filière</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($etudiants as $etudiant): ?>
                        <tr>
                            <td><?= (int) $etudiant['id'] ?></td>
                            <td><?= htmlspecialchars($etudiant['nom']) ?></td>
                            <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
                            <td><?= htmlspecialchars($etudiant['email']) ?></td>
                            <td><?= htmlspecialchars($etudiant['filiere']) ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?= (int) $etudiant['id'] ?>" class="btn btn-edit">Modifier</a>
                                <form method="POST" action="index.php" onsubmit="return confirm('Confirmer la suppression de cet étudiant ?');" style="display:inline;">
                                    <input type="hidden" name="delete_id" value="<?= (int) $etudiant['id'] ?>">
                                    <button type="submit" class="btn btn-delete">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
