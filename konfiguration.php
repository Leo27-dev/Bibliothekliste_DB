<?php
/**
 * @file konfiguration.php
 * @brief Stellt die Datenbankkonfiguration und Initialisierung bereit.
 *
 * @details
 * Diese Datei:
 * - Definiert die MySQL-Verbindungsparameter
 * - Baut eine Verbindung zum MySQL-Server auf
 * - Erstellt die Datenbank falls nicht vorhanden
 * - Wählt die Datenbank aus
 * - Setzt den Zeichensatz auf utf8mb4
 *
 * Funktionen:
 * - Automatische Datenbank-Erstellung
 * - Globale Bereitstellung der Datenbankverbindung
 *
 * Sicherheitsaspekte:
 * - Zentrale Verwaltung der DB-Zugangsdaten
 * - Verwendung sicherer Zeichensatzkonfiguration
 *
 * @author Leo Hänsch
 * @version 1.0
 * @date 27.02.2026
 */
define('MYSQL_HOST', 'localhost');
define('MYSQL_BENUTZER', 'root');
define('MYSQL_KENNWORT', '');
define('MYSQL_DATENBANK', 'BibliothekListe');

$db_link = mysqli_connect(MYSQL_HOST, MYSQL_BENUTZER, MYSQL_KENNWORT);

// Verbindung prüfen
if (!$db_link) {
    die("Verbindung fehlgeschlagen: " . mysqli_connect_error());
}

mysqli_set_charset($db_link, 'utf8mb4');

// Datenbank erstellen (falls nicht vorhanden)
$sql = "CREATE DATABASE IF NOT EXISTS " . MYSQL_DATENBANK . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
mysqli_query($db_link, $sql) or die("Datenbank erstellen fehlgeschlagen: " . mysqli_error($db_link));

mysqli_select_db($db_link, MYSQL_DATENBANK);
?>
