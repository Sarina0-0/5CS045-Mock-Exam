<?php
require 'connect.php';

$stmt = $pdo->query(
    'SELECT * FROM exam_pets ORDER BY PetID'
);

$petName = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pets</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Pets</h1>

    <p>
        <a class="add-btn" href="add.php">
            Add Pet
        </a>
    </p>

    <table>

        <tr>
            <th>petID</th>
            <th>petName</th>
            <th>species</th>
            <th>reg_date</th>
        </tr>

        <?php foreach ($pets as $row): ?>

        <tr>

            <td>
                <?= htmlspecialchars($row['petID']) ?>
            </td>

            <td>
                <?= htmlspecialchars($row['petName']) ?>
            </td>

            <td>
                <?= htmlspecialchars($row['species']) ?>
            </td>

            <td>
                <a href="edit.php?id=<?= (int) $row['petID'] ?>">
                    Edit
                </a>

                <a href="delete.php?id=<?= (int) $row['petID'] ?>">
                    Delete
                </a>
            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>

<form>
  <label for="petName">Pet name:</label><br>
  <input type="text" id="petName" name="petName"><br>
  <label for="species">Species:</label><br>
  <input type="text" id="species" name="species">
</form>

</html>