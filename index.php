<?php
session_start();
if (isset($_POST['pseudo'])) {
    require_once __DIR__  . '/config.php';
    init_db();
    $pdo = get_db_connection();
    $stmt = $pdo->prepare('INSERT INTO connections (pseudo) VALUES (?)');
    $stmt->execute([$_POST['pseudo']]);
    $_SESSION['id'] = (int) $pdo->lastInsertId();
    header('Location: /second_page.php');
    exit;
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
    <form method="POST" class="flex-container">
        <input type="text" name="pseudo" id="pseudo" placeholder="Veuillez entrer un nom d'utilisateur / pseudo">
        <button type="submit">Valider</button>
    </form>
</body>
</html>