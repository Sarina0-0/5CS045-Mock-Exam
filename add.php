<?php
require 'connect.php';

$petName = '';
$species = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $petName = trim($_POST['name'] ?? '');
    $species = trim($_POST['species'] ?? '');

    if ($petName === '' || mb_strlen($petName) > 100) {

        $error = 'Enter a name of up to 100 characters.';

    } elseif (is_numeric($species) || $species < 0) {

        $error = 'Enter a species';

    } else {

        $stmt = $pdo->prepare(
            'INSERT INTO exam_pets (petname, species)
             VALUES (?, ?)'
        );

        $stmt->execute([$name, $price]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Pet</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Add Pet</h1>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <label>Pet Name:</label>

        <input type="text" name="name"
            value="<?= htmlspecialchars($name) ?>">

        <label>species:</label>

        <input type="text" name="species"
            value="<?= htmlspecialchars($species) ?>">

        <button type="submit">Add Pet</button>

    </form>

    <p>
        <a href="index.php">Back to pets</a>
    </p>

</div>

</body>