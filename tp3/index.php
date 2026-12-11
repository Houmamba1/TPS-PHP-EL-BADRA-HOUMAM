<?php
session_start();

$file = __DIR__ . '/messages.json';
$maxMessages = 50;

function loadMessages(string $file): array {
    if (!file_exists($file)) {
        return [];
    }
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

// Changer de pseudonyme
if (isset($_GET['logout'])) {
    unset($_SESSION['pseudo']);
    header('Location: index.php');
    exit;
}

// Définir le pseudonyme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pseudo'])) {
    $pseudo = trim($_POST['pseudo']);
    if ($pseudo !== '') {
        $_SESSION['pseudo'] = mb_substr($pseudo, 0, 30);
    }
    header('Location: index.php');
    exit;
}

// Envoyer un message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'], $_SESSION['pseudo'])) {
    $text = trim($_POST['message']);
    if ($text !== '') {
        $messages = loadMessages($file);
        $messages[] = [
            'pseudo' => $_SESSION['pseudo'],
            'message' => $text,
            'time' => date('d/m/Y H:i:s'),
        ];
        // Limiter aux N plus récents
        $messages = array_slice($messages, -$maxMessages);
        file_put_contents($file, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
    header('Location: index.php');
    exit;
}

$pseudo = $_SESSION['pseudo'] ?? null;
$messages = array_slice(loadMessages($file), -$maxMessages);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP 03 — Mini Chat PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>TP 03 — Messagerie Instantanée</h1>
    <p class="subtitle">Mini-application de chat en PHP avec horodatage et actualisation</p>

    <div class="card">
        <?php if ($pseudo === null): ?>
            <h2 style="margin-bottom: 1rem; font-size: 1.1rem;">Choisissez votre pseudonyme</h2>
            <form method="POST" action="index.php" class="chat-form">
                <input type="text" name="pseudo" required maxlength="30" placeholder="Entrez votre pseudo..." autofocus>
                <button type="submit" class="btn btn-primary">Rejoindre le salon</button>
            </form>
        <?php else: ?>
            <div class="chat-header">
                <span class="user-badge">Connecté en tant que : <?= htmlspecialchars($pseudo) ?></span>
                <div class="header-actions">
                    <button type="button" class="btn btn-secondary" onclick="loadMessages()">↻ Actualiser</button>
                    <a href="index.php?logout=1" class="btn btn-secondary">Changer de pseudo</a>
                </div>
            </div>

            <div id="chat-messages" class="chat-messages">
                <?php if (empty($messages)): ?>
                    <p class="empty">Aucun message pour le moment. Soyez le premier à écrire !</p>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="msg <?= ($msg['pseudo'] === $pseudo) ? 'msg-own' : '' ?>">
                            <div class="msg-meta">
                                <span class="msg-author"><?= htmlspecialchars($msg['pseudo']) ?></span>
                                <span class="msg-time"><?= htmlspecialchars($msg['time']) ?></span>
                            </div>
                            <div class="msg-text"><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <form method="POST" action="index.php" class="chat-form">
                <input type="text" name="message" required placeholder="Écrivez votre message..." autocomplete="off" autofocus>
                <button type="submit" class="btn btn-primary">Envoyer</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if ($pseudo !== null): ?>
<script>
const currentPseudo = <?= json_encode($pseudo) ?>;
const chatBox = document.getElementById('chat-messages');
chatBox.scrollTop = chatBox.scrollHeight;

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

async function loadMessages() {
    try {
        const res = await fetch('messages.php');
        const data = await res.json();
        if (!Array.isArray(data) || data.length === 0) {
            chatBox.innerHTML = '<p class="empty">Aucun message pour le moment. Soyez le premier à écrire !</p>';
            return;
        }
        chatBox.innerHTML = data.map(msg => {
            const ownClass = msg.pseudo === currentPseudo ? ' msg-own' : '';
            return `
                <div class="msg${ownClass}">
                    <div class="msg-meta">
                        <span class="msg-author">${escapeHtml(msg.pseudo)}</span>
                        <span class="msg-time">${escapeHtml(msg.time)}</span>
                    </div>
                    <div class="msg-text">${escapeHtml(msg.message).replace(/\n/g, '<br>')}</div>
                </div>
            `;
        }).join('');
        chatBox.scrollTop = chatBox.scrollHeight;
    } catch (err) {
        console.error('Erreur lors de l\'actualisation :', err);
    }
}

setInterval(loadMessages, 3000);
</script>
<?php endif; ?>
</body>
</html>
