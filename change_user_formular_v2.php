<?php
include_once("sql_connect_2.php");

// Wenn das Formular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Eingaben holen
    $old_name = $_POST["old_name"]; // welcher User geändert werden soll
    $name = $_POST["name"];         // neuer Name
    $email = $_POST["email"];       // neue E-Mail

    // Prepared Statement
    $sql = "UPDATE testable 
            SET name = :name, email = :email
            WHERE name = :old_name";

    $stmt = $pdo->prepare($sql);

    // Ausführen
    if ($stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':old_name' => $old_name
    ])) {

        if ($stmt->rowCount() > 0) {
            echo "Benutzer wurde erfolgreich aktualisiert!";
        } else {
            echo "Kein passender Benutzer gefunden.";
        }

    } else {
        echo "Fehler beim Update!";
    }
}
?>

<!-- HTML Formular -->
<form method="POST">
    <label>Welcher Benutzer soll geändert werden?</label><br>
    <input type="text" name="old_name" placeholder="Alter Name (z.B. Hans)" required><br><br>

    <label>Neuer Name:</label><br>
    <input type="text" name="name" placeholder="Neuer Name" required><br><br>

    <label>Neue E-Mail:</label><br>
    <input type="email" name="email" placeholder="Neue E-Mail" required><br><br>

    <button type="submit">Benutzer aktualisieren</button>
</form>