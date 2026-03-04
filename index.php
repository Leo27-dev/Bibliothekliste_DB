<?php
/**
 * @file index.php
 * @brief Hauptseite der Bücher- und Verleihverwaltung.
 *
 * @details
 * Diese Datei:
 * - Baut die Datenbankverbindung auf
 * - Lädt Bücher, Kunden und Verleihdaten
 * - Führt Suchfunktionen aus
 * - Stellt Tabellen für Bücher und Verleihungen dar
 * - Bindet Modals für CRUD-Operationen ein
 *
 * Funktionen:
 * - Suchfilter über Titel, ISBN und Autor
 * - Anzeige aller Bücher mit Aktionen (Bearbeiten / Löschen)
 * - Anzeige aller Verleihungen mit Bearbeiten / Rückgabe
 *
 * Technologien:
 * - MySQL (mysqli)
 * - PHP 8+
 * - HTML5
 * - JavaScript (functions.js)
 *
 * Sicherheitsmaßnahmen:
 * - Prepared Statements für Datenbankabfragen
 * - HTML-Output Escaping über `htmlspecialchars`
 *
 * @author Leo Hänsch
 * @version 1.0
 * @date 27.02.2026
 */

declare(strict_types=1);

require_once('konfiguration.php');
require_once('functions.php');

// DB-Verbindung
$db_link = new mysqli("localhost", "root", "", "bibliothekliste");
if ($db_link->connect_error) {
    die("DB-Verbindung fehlgeschlagen: " . $db_link->connect_error);
}
mysqli_set_charset($db_link, 'utf8mb4');

function e($value) {
    return htmlspecialchars((string)($value ?? ''));
}
// Suche
$suche = $_GET['suche'] ?? '';
$sucheLike = "%$suche%";


// Bücher filtern
$sucheLike = '%' . ($suche ?? '') . '%'; // $suche kommt ggf. aus GET/POST oder leer

$sql = "SELECT 
            b.*, 
            a.vorname AS autor_vorname, 
            a.nachname AS autor_nachname, 
            k.genre AS kategorie   -- Alias jetzt 'kategorie', nicht 'kategorie_name'
        FROM buecher b
        LEFT JOIN autoren a ON b.autoren_id = a.id
        LEFT JOIN kategorien k ON b.kategorie_id = k.id
        WHERE b.titel LIKE ? 
           OR b.isbn LIKE ? 
           OR a.vorname LIKE ? 
           OR a.nachname LIKE ?
        ORDER BY b.titel ASC";

$stmt = mysqli_prepare($db_link, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $sucheLike, $sucheLike, $sucheLike, $sucheLike);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$buecher_data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $buecher_data[] = $row;
}


// Kunden
$kunden = [];
$res = mysqli_query($db_link, "SELECT id, CONCAT(vorname,' ',nachname) AS name FROM kunden ORDER BY nachname, vorname");
while ($row = mysqli_fetch_assoc($res)) $kunden[] = $row;

// Verleihen
$verliehen_data = [];
$sql = "SELECT v.id AS verliehen_id, v.kunden_id, v.buecher_id, v.ausgeliehen, v.abgegeben,
        k.nachname AS kunden_nachname, k.vorname AS kunden_vorname,
        b.titel AS buch_titel
        FROM verliehen v
        LEFT JOIN kunden k ON v.kunden_id = k.id
        LEFT JOIN buecher b ON v.buecher_id = b.id
        ORDER BY v.ausgeliehen DESC";
$res = mysqli_query($db_link, $sql);
while ($row = mysqli_fetch_assoc($res)) $verliehen_data[] = $row;
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>Bücherverwaltung</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-controls">
    <!-- Suche -->
    <form method="GET" class="search-form">
        <input type="text" name="suche" placeholder="Titel, Autor oder ISBN" value="<?= htmlspecialchars($suche, ENT_QUOTES) ?>">
        <button type="submit">Suchen</button>
        <button type="reset" onclick="window.location='index.php'">Zurücksetzen</button>
    </form>

    <!-- Action Buttons links -->
    <div class="action-buttons">
        <button id="open_modal_btn">Buch hinzufügen</button>
        <button id="open_verleihen_neu_btn">Neues Verleihen</button>
    </div>
</div>

<!-- Bücher-Tabelle -->
<div class="container">
    <h1>Bücher</h1>
    <table class="buecher-tabelle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titel</th>
                <th>Autor Vorname</th>
                <th>Autor Nachname</th>
                <th>Kategorie</th>
                <th>ISBN</th>
                <th>Menge</th>
                <th>Aktionen</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($buecher_data as $buch): ?>
            <tr>
                <td><?= e($buch['id']) ?></td>
                <td><?= e($buch['titel']) ?></td>
                <td><?= e($buch['autor_vorname']) ?></td>
                <td><?= e($buch['autor_nachname']) ?></td>
                <td><?= e($buch['kategorie']) ?></td>
                <td><?= e($buch['isbn']) ?></td>
                <td><?= e($buch['menge']) ?></td>
                <td class="action-buttons">
                    <button class="edit-buch-btn"
                            data-id="<?= e($buch['id']) ?>"
                            data-titel="<?= e($buch['titel']) ?>"
                            data-autoren_n1="<?= e($buch['autor_vorname']) ?>"
                            data-autoren_n2="<?= e($buch['autor_nachname']) ?>"
                            data-kategorie="<?= e($buch['kategorie']) ?>"
                            data-isbn="<?= e($buch['isbn']) ?>"
                            data-menge="<?= e($buch['menge']) ?>">
                        Bearbeiten
                    </button>
                    <button class="delete-buch-btn" data-id="<?= e($buch['id']) ?>">Löschen</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Verleihen-Tabelle -->
<div class="container">
    <h2>Verleihen</h2>
    <table id="verleihen_table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kunde</th>
                <th>Buch</th>
                <th>Ausgeliehen</th>
                <th>Abgegeben</th>
                <th>Aktionen</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($verliehen_data as $v): ?>
            <tr>
                <td><?= e($v['verliehen_id']) ?></td>
                <td><?= e($v['kunden_vorname'].' '.$v['kunden_nachname']) ?></td>
                <td><?= e($v['buch_titel']) ?></td>
                <td><?= e($v['ausgeliehen']) ?></td>
                <td><?= e($v['abgegeben'] ?? '') ?></td>
                <td>
                    <button class="edit-verleihen-btn"
                        data-id="<?= e($v['verliehen_id']) ?>"
                        data-kunden_id="<?= e($v['kunden_id']) ?>"
                        data-buecher_id="<?= e($v['buecher_id']) ?>"
                        data-ausgeliehen="<?= e($v['ausgeliehen']) ?>"
                        data-abgegeben="<?= e($v['abgegeben'] ?? '') ?>">
                        Bearbeiten
                    </button>
                    <button class="abgeben-btn">Abgeben</button>
                    <input type="hidden" name="abgeben_id" value="<?= e($v['verliehen_id']) ?>">
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<h2>Feature Branch Änderung</h2>

<h1>neue Überschrift</h1>
<?php include('modals.php'); ?>
<script src="functions.js" defer></script>
</body>
</html>