<?php
include "db.php";

$sql = "SELECT * FROM EquipeDW";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Equipe DW</title>
</head>
<body>

<h2>Liste des enseignants</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Rôle</th>
        <th>Groupes</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['Idenseignant'] ?></td>
        <td><?= $row['Nom'] ?></td>
        <td><?= $row['Prenom'] ?></td>
        <td><?= $row['Role'] ?></td>
        <td><?= $row['GroupesEn'] ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>