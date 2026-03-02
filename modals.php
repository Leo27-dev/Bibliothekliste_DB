<!-- 
 * @file modals.php
 * @brief Enthält alle Dialog-Module (Modals) für Buch- und Verleihverwaltung.
 *
 * @details
 * Diese Datei definiert die HTML5 <dialog>-Elemente für:
 * - Buch hinzufügen / bearbeiten
 * - Verleihung bearbeiten
 * - Neues Buch verleihen
 * - Buchrückgabe (Abgeben)
 *
 * Enthält dynamische PHP-Elemente für:
 * - Kundenliste
 * - Bücherliste
 *
 * Funktionen der Modals:
 * - Formularübermittlung via POST
 * - Integration mit JavaScript (functions.js)
 * - Dynamische Befüllung der Select-Felder
 *
 * Abhängigkeiten:
 * - $kunden (Array mit Kunden-Daten)
 * - $buecher_data (Array mit Buch-Daten)
 *
 * @author Leo Hänsch
 * @version 1.0
 * @date 27.02.2026
 
-->

<!-- Modal: Buch hinzufügen / bearbeiten -->
<!-- Buch Modal -->
<dialog id="modal">
  <form id="buchForm" method="post">
    <input type="hidden" name="id">
    <label>Titel<input type="text" name="titel" required></label>
    <label>Autor Vorname<input type="text" name="autoren_n1"></label>
    <label>Autor Nachname<input type="text" name="autoren_n2"></label>
    <label>Kategorie<input type="text" name="kategorie"></label>
    <label>ISBN<input type="text" name="isbn"></label>
    <label>Menge<input type="number" name="menge" min="0"></label>
    <div class="modal-actions">
      <button type="submit">Speichern</button>
      <button type="button" id="close_modal_btn">Abbrechen</button>
    </div>
  </form>
</dialog>

<!-- Modal: Verleihen bearbeiten -->
<dialog id="verliehen_modal">
  <h2>Verleihen bearbeiten</h2>
  <form id="verleihenEditForm" method="post"> 
    <input type="hidden" name="id">
    <label>Kunde</label>
    <select name="kunden_id" required>
      <option value="">-- Kunde wählen --</option>
      <?php foreach($kunden as $kunde): ?>
        <option value="<?= $kunde['id'] ?>"><?= htmlspecialchars($kunde['name'],ENT_QUOTES) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Buch</label>
    <select name="buecher_id" required>
      <option value="">-- Buch wählen --</option>
      <?php foreach($buecher_data as $buch): ?>
        <option value="<?= $buch['id'] ?>"><?= htmlspecialchars($buch['titel'],ENT_QUOTES) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Ausgeliehen</label>
    <input type="date" name="ausgeliehen" required>
    <label>Abgegeben</label>
    <input type="date" name="abgegeben">
    <div class="modal-actions">
      <button type="submit">Speichern</button>
      <button type="button" id="close_verleihen_modal_btn">Abbrechen</button>
    </div>
  </form>
</dialog>

<!-- Modal: Neues Verleihen -->
<dialog id="verleihen_neu_modal">
  <h2>Neues Buch ausleihen</h2>
  <form id="verleihenForm" method="post" action="verleihen.php">
    <label>Kunde</label>
    <select id="kunde" name="kunden_id" required>
      <option value="">-- wählen --</option>
      <?php foreach($kunden as $kunde): ?>
        <option value="<?= $kunde['id'] ?>"><?= htmlspecialchars($kunde['name'],ENT_QUOTES) ?></option>
      <?php endforeach; ?>
    </select>

    <label>Buch</label>
    <select id="buch" name="buecher_id" required>
      <option value="">-- wählen --</option>
      <?php foreach($buecher_data as $buch): ?>
        <option value="<?= $buch['id'] ?>"><?= htmlspecialchars($buch['titel'],ENT_QUOTES) ?></option>
      <?php endforeach; ?>
    </select>

    <label>Ausgeliehen</label>
    <input type="date" id="ausgeliehen" name="ausgeliehen" required>

    <div class="modal-actions">
      <button type="submit">Ausleihen</button>
      <button type="button" id="closeAusleihenBtn">Abbrechen</button>
    </div>
  </form>
</dialog>

<!-- Modal: Buch abgeben -->
<dialog id="abgebenModal">
  <h2>Buch abgeben</h2>
  <form method="post">
    <input type="hidden" name="abgeben_id" id="modal_abgeben_id">
    <p id="modal_buch_titel"></p>
    <input type="hidden" name="ausgeliehen" id="modal_ausgeliehen">
    <p>Ausgeliehen am: <span id="modal_ausgeliehen_text"></span></p>
    <label>Abgabedatum</label>
    <input type="date" name="abgegeben" id="abgegeben" required>
    <div class="modal-actions">
      <button type="submit">Abgeben</button>
      <button type="button" id="closeAbgebenBtn">Abbrechen</button>
    </div>
  </form>
</dialog>