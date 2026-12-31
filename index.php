<?php
$n = 0;
try{
session_start();
$n = 1;
if (isset($_POST['pseudo'])) {
    require_once __DIR__  . '/config.php';
    $n=2;
    init_db();
    $n=3;
    $pdo = get_db_connection();
    $n=4;
    $stmt = $pdo->prepare('INSERT INTO connections (pseudo) VALUES (?)');
    $n=5;
    $stmt->execute([$_POST['pseudo']]);
    $n=6;
    $_SESSION['id'] = (int) $pdo->lastInsertId();
    $n=7;
    header('Location: ' . __DIR__ . '/second_page.php');
    exit;
}
} catch (Exception $e) {
    echo 'Erreur: ' . $e . '. n = ' . (string) $n;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kiklik</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="pseudo" id="pseudo" placeholder="Veuillez entrer un nom d'utilisateur / pseudo">
        <button type="submit">Valider</button>
    </form>
</body>
</html>