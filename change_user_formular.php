<?php
include_once("sql_connect_2.php");

// Wenn das Formular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Eingaben aus dem Formular holen
    $name = $_POST["name"];
    $email = $_POST["email"];

    // Prepared Statement (sicher!)
    $sql = "UPDATE testable 
            SET name = :name, email = :email
            WHERE name = 'Leon'";

    $stmt = $pdo->prepare($sql);

    // Werte binden und ausführen
    if ($stmt->execute([
        ':name' => $name,
        ':email' => $email
    ])) {
        echo "Benutzer wurde erfolgreich aktualisiert!";
    } else {
        echo "Fehler beim Update!";
    }
}
?>

<!-- HTML Formular -->
<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" placeholder="Neuer Name" required><br><br>

    <label>E-Mail:</label><br>
    <input type="email" name="email" placeholder="Neue E-Mail" required><br><br>

    <button type="submit">Benutzer aktualisieren</button>
</form>