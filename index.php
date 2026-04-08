<?php
session_start();  
if (!isset($_SESSION['lista'])) {
    $_SESSION['lista'] = [];
}
if (isset($_POST['tareas']) && trim($_POST['tareas']) != "") {
    $_SESSION['lista'] [] = htmlspecialchars($_POST['tareas']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="tareas" placeholder="Ingrese Una Tarea" required>
        <br>
        <br>
        <button type="submit">Agregar</button>
    </form>
    <ul>
        <?php foreach ($_SESSION['lista'] as $item): ?>         
            <li>
                <?php echo $item; ?>
            </li>   
        <?php endforeach; ?>
    </ul>
</body>
</html>





