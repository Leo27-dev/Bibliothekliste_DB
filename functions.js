console.log('functions.js geladen');

    /**
 * @file functions.js
 * @brief JavaScript-Logik für Modals, Buchverwaltung und Verleihsystem.
 *
 * @details
 * Diese Datei steuert:
 * - Öffnen und Schließen von Modals
 * - Bearbeiten und Löschen von Büchern
 * - Verwaltung von Verleihungen
 * - Formular-Submission via Fetch API
 * - Dynamisches Aktualisieren der Tabelle
 *
 * Funktionen:
 * - Event Delegation für Button-Clicks
 * - Formularverarbeitung mit AJAX
 * - Dynamische DOM-Manipulation
 *
 * @author Leo Hänsch
 * @version 1.0
 * @date 27.02.2026
 */

document.addEventListener('DOMContentLoaded', ()=>{
    console.log('JS Script gestartet');

    const verleihenTable = document.getElementById('verleihen_table');
    const verleihenNeuDialog = document.getElementById('verleihen_neu_modal');
    const verleihenDialog = document.getElementById('verliehen_modal');
    const abgebenModal = document.getElementById('abgebenModal');
    const buecherModal = document.getElementById('modal');
    const verleihenDebug = document.getElementById('verleihen_debug');

    function log(msg,obj=null){
        console.log(msg,obj||'');
        if(verleihenDebug){
            const p = document.createElement('div');
            p.textContent = `[${new Date().toLocaleTimeString()}] ${msg} ${obj?JSON.stringify(obj):''}`;
            verleihenDebug.appendChild(p);
            verleihenDebug.scrollTop = verleihenDebug.scrollHeight;
        }
    }

    // Event Delegation
    document.addEventListener('click', e=>{
        const btn = e.target.closest('button');
        if(!btn) return;

        const row = btn.closest('tr');

        //  Bücher Modal 
        if(btn.id==='open_modal_btn'){
            buecherModal?.showModal();
            log('Buch hinzufügen Modal geöffnet');
        }
        if(btn.id==='close_modal_btn'){
            buecherModal?.close();
            log('Buch Modal geschlossen');
        }

        if(btn.classList.contains('edit-buch-btn')){
            const inputs = buecherModal.querySelectorAll('input');
            inputs.forEach(input=>{
                const name = input.name;
                input.value = btn.dataset[name] || '';
            });
            buecherModal.showModal();
            log('Buch bearbeiten Modal geöffnet', btn.dataset);
        }

        if(btn.classList.contains('delete-buch-btn')){
            if(confirm('Buch wirklich löschen?')){
                const form = document.createElement('form');
                form.method='post';
                form.action='delete_product.php';
                const input = document.createElement('input');
                input.type='hidden';
                input.name='id';
                input.value = btn.dataset.id;
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }

        //  Verleihen Modal 
        if(btn.id==='open_verleihen_neu_btn'){
            verleihenNeuDialog?.showModal();
            log('Neues Verleihen Modal geöffnet');
        }
        if(btn.id==='closeAusleihenBtn'){
            verleihenNeuDialog?.close();
            log('Neues Verleihen Modal geschlossen');
        }

        if(btn.classList.contains('edit-verleihen-btn')){
            ['id','kunden_id','buecher_id','ausgeliehen','abgegeben'].forEach(f=>{
                const input = verleihenDialog.querySelector(`[name="${f}"]`);
                if(input) input.value = btn.dataset[f]||'';
            });
            verleihenDialog.showModal();
            log('Edit Verleihen Modal geöffnet', btn.dataset);
        }

        if(btn.classList.contains('abgeben-btn')){
            if(!row || !abgebenModal) return;
            const abgebenId = row.querySelector('input[name="abgeben_id"]').value;
            abgebenModal.querySelector('#modal_abgeben_id').value = abgebenId;
            abgebenModal.querySelector('#modal_buch_titel').innerText = row.children[2].innerText;
            abgebenModal.querySelector('#modal_ausgeliehen').value = row.children[3].innerText;
            abgebenModal.querySelector('#modal_ausgeliehen_text').innerText = row.children[3].innerText;
            abgebenModal.querySelector('#abgegeben').value = new Date().toISOString().split('T')[0];
            abgebenModal.showModal();
            log('Abgeben Modal geöffnet', {id: abgebenId, buch:row.children[2].innerText});
        }

        if(btn.id==='close_verleihen_modal_btn'){
            verleihenDialog?.close();
            log('Verleihen Modal geschlossen');
        }
        if(btn.id==='closeAbgebenBtn'){
            abgebenModal?.close();
            log('Abgeben Modal geschlossen');
        }
    });

    // Form Submit
    document.addEventListener('submit', e=>{
        const form = e.target;

        // Nur modalspezifische Formulare abfangen
        if(['verleihenForm','abgebenForm','buchForm'].includes(form.id)){
            e.preventDefault();
            const formData = new FormData(form);
            log('Form submit', Object.fromEntries(formData.entries()));

            fetch(form.action,{method:'POST',body:formData})
                .then(res=>res.json())
                .then(data=>{
                    log('Server Antwort', data);

                    if(form.id==='verleihenForm' && data.status==='success'){
                        const newRow = document.createElement('tr');
                        newRow.innerHTML=`
                            <td>${data.id}</td>
                            <td>${data.kunden_name}</td>
                            <td>${data.buch_titel}</td>
                            <td>${data.ausgeliehen}</td>
                            <td>${data.abgegeben||''}</td>
                            <td>
                                <button class="edit-verleihen-btn"
                                    data-id="${data.id}"
                                    data-kunden_id="${data.kunden_id}"
                                    data-buecher_id="${data.buecher_id}"
                                    data-ausgeliehen="${data.ausgeliehen}"
                                    data-abgegeben="${data.abgegeben||''}">Bearbeiten</button>
                                <button class="abgeben-btn">Abgeben</button>
                                <input type="hidden" name="abgeben_id" value="${data.id}">
                            </td>
                        `;
                        verleihenTable.querySelector('tbody').appendChild(newRow);
                        verleihenNeuDialog.close();
                    }
                })
                .catch(err=>log('Fetch Fehler',err));
        }
    });

    console.log('Event Delegation Setup abgeschlossen');
});

