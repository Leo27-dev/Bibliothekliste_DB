<?php
/**
 * @file verleihen.php
 * @brief Verarbeitet das Ausleihen und die Rückgabe von Büchern.
 *
 * @details
 * Dieses Script steuert die komplette Verleih-Logik per AJAX:
 *
 * - Neues Buch ausleihen
 *   -> Prüft Verfügbarkeit
 *   -> Erstellt Eintrag in Tabelle `verliehen`
 *   -> Reduziert die Buchmenge
 *   -> Gibt JSON-Antwort zurück
 *
 * - Buch zurückgeben (Abgabe)
 *   -> Ermittelt zugehöriges Buch
 *   -> Erhöht die Buchmenge
 *   -> Setzt Abgabedatum
 *   -> Aktualisiert den Verleih-Eintrag
 *
 * Kommunikation:
 * - Erwartet POST-Requests
 * - Antwort erfolgt als JSON
 *
 * Sicherheitsaspekte:
 * - Verwendung von Prepared Statements (teilweise)
 * - Validierung von IDs als Integer
 * - JSON-basierte API-Antwort
 *
 * Hinweis:
 * Dieses Script wird durch JavaScript (fetch API) aufgerufen.
 *
 * @author Leo Hänsch
 * @version 1.0
 * @date 27.02.2026
 */
equire_once('konfiguration.php');

$db_link = mysqli_connect(MYSQL_HOST, MYSQL_BENUTZER, MYSQL_KENNWORT, MYSQL_DATENBANK);
mysqli_set_charset($db_link, 'utf8');

// Hilfsfunktion für JSON-Antwort
function json_response($status, $data = [], $message = ''){
    echo json_encode(array_merge(['status'=>$status,'message'=>$message], $data));
    exit;
}

// === Neues Verleihen ===
if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['kunden_id']) && !empty($_POST['buecher_id'])){
    $kunden_id = (int)$_POST['kunden_id'];
    $buecher_id = (int)$_POST['buecher_id'];
    $ausgeliehen = $_POST['ausgeliehen'] ?? date('Y-m-d');

    // Prüfen, ob Buch verfügbar
    $res = mysqli_query($db_link, "SELECT titel, menge FROM buecher WHERE id = $buecher_id");
    if(!$res || mysqli_num_rows($res)===0) json_response('error', [], 'Buch nicht gefunden');
    $row = mysqli_fetch_assoc($res);
    $menge = (int)$row['menge'];
    $titel = $row['titel'];

    if($menge<1) json_response('error', [], "'$titel' ist nicht verfügbar");

    // Kundenname holen
    $res_kunde = mysqli_query($db_link, "SELECT vorname, nachname FROM kunden WHERE id = $kunden_id");
    if(!$res_kunde || mysqli_num_rows($res_kunde)===0) json_response('error', [], 'Kunde nicht gefunden');
    $kunde_row = mysqli_fetch_assoc($res_kunde);
    $kunden_name = $kunde_row['vorname'].' '.$kunde_row['nachname'];

    // Eintrag in verliehen
    $stmt = mysqli_prepare($db_link, "INSERT INTO verliehen (kunden_id, buecher_id, ausgeliehen) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iis", $kunden_id, $buecher_id, $ausgeliehen);
    mysqli_stmt_execute($stmt);
    $verleihen_id = mysqli_insert_id($db_link);
    mysqli_stmt_close($stmt);

    // Menge verringern
    mysqli_query($db_link, "UPDATE buecher SET menge = menge - 1 WHERE id = $buecher_id AND menge > 0");

    json_response('success', [
        'id'=>$verleihen_id,
        'kunden_id'=>$kunden_id,
        'kunden_name'=>$kunden_name,
        'buecher_id'=>$buecher_id,
        'buch_titel'=>$titel,
        'ausgeliehen'=>$ausgeliehen,
        'abgegeben'=>null
    ]);
}

// === Abgabe ===
if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['abgeben_id'])){
    $verleihen_id = (int)$_POST['abgeben_id'];
    $abgabe_datum = $_POST['abgegeben'] ?? date('Y-m-d');

    // Buch-ID ermitteln
    $res = mysqli_query($db_link, "SELECT buecher_id FROM verliehen WHERE id = $verleihen_id");
    if(!$res || mysqli_num_rows($res)===0) json_response('error', [], 'Verleih-Eintrag nicht gefunden');
    $row = mysqli_fetch_assoc($res);
    $buecher_id = (int)$row['buecher_id'];

    // Menge wieder erhöhen
    mysqli_query($db_link, "UPDATE buecher SET menge = menge + 1 WHERE id = $buecher_id");

    // Abgabedatum eintragen
    mysqli_query($db_link, "UPDATE verliehen SET abgegeben = '$abgabe_datum' WHERE id = $verleihen_id");

    json_response('success', ['verliehen_id'=>$verleihen_id, 'abgegeben'=>$abgabe_datum]);
}

// Falls Anfrage nicht passt
json_response('error', [], 'Ungültige Anfrage');
?>