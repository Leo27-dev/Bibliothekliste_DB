<?php
/**
 * @file delete_product.php
 * @brief Löscht ein Buch aus der Datenbank.
 *
 * @details
 * Diese Datei verarbeitet einen POST-Request
 * und löscht einen Datensatz aus der Tabelle `buecher`
 * anhand der übergebenen ID.
 *
 * Sicherheitsmechanismus:
 * - Prüft ob die ID numerisch ist
 * - Verwendet Prepared Statements (Schutz vor SQL-Injection)
 *
 * Danach wird zurück zur Startseite weitergeleitet.
 *
 * @author Leo Hänsch
 * @version 1.0
 * @date 27.02.2026
 */

require_once('konfiguration.php'); // DB-Verbindung laden

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if (!is_numeric($id)) {
        die("Ungültige ID");
    }

    $sql = "DELETE FROM buecher WHERE id = ?";
    $stmt = mysqli_prepare($db_link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        // 👉 Zurück zu index.php
        header("Location: index.php");
        exit;
    } else {
        die("Fehler beim Löschen");
    }
}