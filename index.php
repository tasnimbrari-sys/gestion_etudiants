<?php
require "db.php";
$stmt = $pdo->query("SELECT * FROM etudiant");
$liste = $stmt->fetchAll($sql);
?>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Note</th>
    </tr>

    <?php foreach ($liste as $etudiant) { ?>
        <tr>
            <td><?= $etudiant["id"] ?></td>
            <td><?= $etudiant["nom"] ?></td>
            <td><?= $etudiant["note"] ?></td>
        </tr>
    <?php } ?>
</table>