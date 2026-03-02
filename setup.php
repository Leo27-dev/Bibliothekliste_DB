<?php
/**
 * @file setup.php
 * @brief Erstellt alle benötigten Datenbanktabellen für das Projekt.
 *
 * @details
 * Diese Datei initialisiert die Datenbankstruktur für das
 * BibliothekListe DB System.
 *
 * Es werden folgende Tabellen automatisch erstellt:
 *
 * - autoren      → Speicherung von Autoren
 * - kategorien   → Speicherung von Buchkategorien
 * - buecher      → Speicherung von Büchern inkl. Fremdschlüssel
 * - kunden       → Speicherung von Bibliothekskunden
 * - verliehen    → Verwaltung von Ausleihvorgängen
 *
 * Eigenschaften:
 * - Verwendung von InnoDB
 * - UTF8mb4 Zeichensatz
 * - Fremdschlüssel mit ON DELETE SET NULL
 * - Automatische Tabellen-Erstellung bei Nicht-Existenz
 *
 * Sicherheitsaspekte:
 * - Strukturdefinition mit referenzieller Integrität
 * - Datenbank wird nur initial strukturell angelegt
 *
 * Hinweis:
 * Dieses Script wird einmalig zur Initialisierung ausgeführt.
 *
 * @author Leo Hänsch
 * @version 1.0
 * @date 27.02.2026
 */
declare(strict_types=1);

// DB-Verbindung laden
require_once('konfiguration.php');

// UTF-8 setzen
mysqli_set_charset($db_link, 'utf8mb4');

// --- TABELLEN ERSTELLEN ---

// 1. Autoren-Tabelle
$sql_autoren = "
CREATE TABLE IF NOT EXISTS autoren (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nachname VARCHAR(150) NOT NULL,
    vorname VARCHAR(150),
    geburtsdatum DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($db_link, $sql_autoren) or die(mysqli_error($db_link));

// 2. Kategorien-Tabelle
$sql_kategorien = "
CREATE TABLE IF NOT EXISTS kategorien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Genre VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($db_link, $sql_kategorien) or die(mysqli_error($db_link));

// 3. Bücher-Tabelle
$sql_buecher = "
CREATE TABLE IF NOT EXISTS buecher (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titel VARCHAR(150) NOT NULL,
    autoren_id INT NULL,
    kategorie INT NULL,
    isbn VARCHAR(20) NOT NULL,
    menge INT NULL,
    FOREIGN KEY (autoren_id) REFERENCES autoren(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    FOREIGN KEY (kategorie) REFERENCES kategorien(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($db_link, $sql_buecher) or die(mysqli_error($db_link));

// 4. Kunden-Tabelle
$sql_kunden = "
CREATE TABLE IF NOT EXISTS kunden (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nachname VARCHAR(150) NOT NULL,
    vorname VARCHAR(150),
    bibo_nummer INT NOT NULL,
    PLZ INT,
    Adresse VARCHAR(150)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($db_link, $sql_kunden) or die(mysqli_error($db_link));

// 5. Verliehen-Tabelle
$sql_verliehen = "
CREATE TABLE IF NOT EXISTS verliehen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kunden_id INT NULL,
    buecher_id INT NULL,
    ausgeliehen DATETIME NULL,
    abgegeben DATETIME NULL,
    FOREIGN KEY (kunden_id) REFERENCES kunden(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    FOREIGN KEY (buecher_id) REFERENCES buecher(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($db_link, $sql_verliehen) or die(mysqli_error($db_link));

echo "Tabellen erstellt oder existieren bereits!";
?>
