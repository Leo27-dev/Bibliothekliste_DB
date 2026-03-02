<?php
/**
 * @file db.php
 * @brief Baut die Verbindung zur MySQL-Datenbank auf.
 *
 * @details
 * Diese Datei stellt die Datenbankverbindung für das Projekt
 * BibliothekListe DB her.
 *
 * - Lädt die Datenbankkonfiguration
 * - Erstellt eine MySQLi-Verbindung
 * - Setzt den Zeichensatz auf UTF-8
 *
 * @author Leo Hänsch 
 * @version 1.0
 * @date 27.02.2026
 */
require_once('konfiguration.php');

// Verbindung aufbauen
$db_link = mysqli_connect(MYSQL_HOST, MYSQL_BENUTZER, MYSQL_KENNWORT, MYSQL_DATENBANK);

// Prüfen, ob die Verbindung funktioniert
if (!$db_link) {
    die("Verbindung fehlgeschlagen: " . mysqli_connect_error());
}

// Zeichensatz auf UTF-8 setzen
mysqli_set_charset($db_link, 'utf8');
?>
