<?php
session_start();
if (isset($_POST['message'])) {
    require_once __DIR__  . '/config.php';
    init_db();
    $pdo = get_db_connection();
    $stmt = $pdo->prepare('UPDATE connections SET text_message = ? WHERE id = ?');
    $stmt->execute([$_POST['message'], $_SESSION['id']]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kiklik</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body class="flex-container">
    <h2>Merci !</h2>
    <p>Ce site est en fait un peu nul, il ne fait rien... C'est juste pour voir qui clique vraiment sur mes liens. Ton pseudo est maintenant entegistré dans ma base de données. Je regarderai demain qui a vraiment fait le truc comme ça je serai fixé. (Je te vise pas tkt...)</p>
    <p>Hem stp dit pas aux autres que le site fait ça pour pas biaiser leur volonté de cliquer ou non 🤗</p>
    <form method="POST" class="flex-container">
        <textarea name="message" id="message">Tu peux me laisser un petit message dans cette boite de texte (c pas obligé). Fait gaffe si tu en a déjà envoyé un et que tu en renvoie un, le premier sera effacé.</textarea>
        <button type="submit">Envoyer</button>
    </form>
</body>
</html>