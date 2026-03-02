<?php
/**
 * @file functions.php
 * @brief Hilfsfunktionen für Buchverwaltung, Kategorien und Autoren.
 *
 * @details
 * Diese Datei enthält zentrale Datenbanklogik für das Projekt:
 * - Prüfung auf doppelte Bücher
 * - Limitprüfung pro Kategorie
 * - Automatisches Erstellen oder Abrufen von Autoren
 * - Automatisches Erstellen oder Abrufen von Kategorien
 * - Speichern und Aktualisieren von Büchern
 *
 * Alle Funktionen arbeiten mit Prepared Statements zur Vermeidung von SQL-Injection.
 *
 * @author Leo Hänsch
 * @version 1.0
 * @date 27.02.2026
 */
declare(strict_types=1);

function a() {
  echo "x";
}
function isDuplicateBook(mysqli $db_link, string $titel, string $isbn, ?int $excludeId = null): bool {
    $sql = "SELECT COUNT(*) as cnt FROM buecher WHERE titel = ? AND isbn = ?";
    if ($excludeId !== null) {
        $sql .= " AND id != ?";
        $stmt = mysqli_prepare($db_link, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $titel, $isbn, $excludeId);
    } else {
        $stmt = mysqli_prepare($db_link, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $titel, $isbn);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    a($count);
    return $count > 0;
}


function checkCategoryLimit(mysqli $db_link, int $kategorie_id, int $menge, ?int $excludeId = null): ?string {
    $stmt = mysqli_prepare($db_link, "SELECT SUM(menge) FROM buecher WHERE kategorie_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $kategorie_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $totalInCategory);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($excludeId !== null) {
        $resOld = mysqli_query($db_link, "SELECT menge FROM buecher WHERE id = $excludeId");
        $rowOld = mysqli_fetch_assoc($resOld);
        $alteMenge = (int)($rowOld['menge'] ?? 0);
        $totalInCategory -= $alteMenge;
    }

    if (($totalInCategory + $menge) > 20) {
        return "Limit erreicht: Maximal 20 Bücher in dieser Kategorie erlaubt!";
    }

    return null;
}

// Prüft, ob ein Autor existiert, ansonsten neu anlegen
function getOrCreateAutor(mysqli $db_link, string $vorname, string $nachname): int {
    $stmt = mysqli_prepare($db_link, "SELECT id FROM autoren WHERE vorname = ? AND nachname = ?");
    mysqli_stmt_bind_param($stmt, "ss", $vorname, $nachname);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id);
    if (mysqli_stmt_fetch($stmt)) {
        mysqli_stmt_close($stmt);
        return (int)$id;
    }
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($db_link, "INSERT INTO autoren (vorname, nachname) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $vorname, $nachname);
    mysqli_stmt_execute($stmt);
    $newId = mysqli_insert_id($db_link);
    mysqli_stmt_close($stmt);
    return $newId;
}

// Prüft, ob Kategorie existiert, ansonsten neu anlegen
 
function getOrCreateKategorie(mysqli $db_link, string $name): int {
    $stmt = mysqli_prepare($db_link, "SELECT id FROM kategorien WHERE Genre = ?");
    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id);
    if (mysqli_stmt_fetch($stmt)) {
        mysqli_stmt_close($stmt);
        return (int)$id;
    }
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($db_link, "INSERT INTO kategorien (Genre) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);
    $newId = mysqli_insert_id($db_link);
    mysqli_stmt_close($stmt);
    return $newId;
}

// Speichert oder aktualisiert ein Buch
 
function saveBook(mysqli $db_link, string $titel, int $autoren_id, int $kategorie_id, string $isbn, int $menge, ?int $id = null): void {
    if ($id === null) {
        $stmt = mysqli_prepare($db_link, "INSERT INTO buecher (titel, autoren_id, kategorie_id, isbn, menge) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siisi", $titel, $autoren_id, $kategorie_id, $isbn, $menge);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $stmt = mysqli_prepare($db_link, "UPDATE buecher SET titel = ?, autoren_id = ?, kategorie_id = ?, isbn = ?, menge = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "siisii", $titel, $autoren_id, $kategorie_id, $isbn, $menge, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}