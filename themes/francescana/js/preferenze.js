/* Ciclovia La Francescana — Preferenze di lettura
   Pulsante "Aa" nell'header + pannello laterale con:
   carattere, dimensione del testo, spaziatura, movimento, link sottolineati.

   - Le scelte si salvano nel browser della persona (localStorage, chiave "cf-preferenze")
     e valgono su tutte le pagine.
   - Si applicano come attributi su <html> (es. data-carattere="opendyslexic"):
     i colori e le regole sono in css/style.css, sezione "Preferenze di lettura".
   - Lo script nel <head> di ogni pagina applica le scelte salvate PRIMA che la pagina
     compaia, così non si vede il "salto" da un carattere all'altro.
   - Il pulsante e il pannello li crea questo file: senza JavaScript non compaiono
     (e non resta un pulsante che non fa niente).
   Va caricato dopo bootstrap.bundle.min.js e prima di main.js. */
(() => {
  'use strict';
  const CHIAVE = 'cf-preferenze';
  const html = document.documentElement;

  const OPZIONI = {
    carattere: {
      titolo: 'Carattere',
      voci: [
        ['', 'Lexend', 'predefinito'],
        ['atkinson', 'Atkinson Hyperlegible', 'lettere ben distinte, per ipovisione'],
        ['opendyslexic', 'OpenDyslexic', 'lettere appesantite in basso'],
        ['sistema', 'Carattere del dispositivo', 'quello che usi di solito']
      ]
    },
    testo: {
      titolo: 'Dimensione del testo',
      voci: [['', 'Normale'], ['120', 'Grande'], ['140', 'Molto grande']]
    },
    spaziatura: {
      titolo: 'Spazio tra lettere e righe',
      voci: [['', 'Normale'], ['ampia', 'Ampio']]
    }
  };
  const INTERRUTTORI = {
    movimento: ['fermo', 'Ferma animazioni e video', 'Niente comparse animate, video fermi, logo in filigrana immobile.'],
    link: ['sottolineati', 'Sottolinea tutti i link', 'Più facile capire cosa si può cliccare.']
  };

  const leggi = () => { try { return JSON.parse(localStorage.getItem(CHIAVE) || '{}'); } catch { return {}; } };
  const scrivi = p => { try { localStorage.setItem(CHIAVE, JSON.stringify(p)); } catch { /* navigazione privata: vale solo per questa pagina */ } };
  let pref = leggi();

  function applica() {
    [...Object.keys(OPZIONI), ...Object.keys(INTERRUTTORI)].forEach(k => {
      if (pref[k]) html.dataset[k] = pref[k]; else delete html.dataset[k];
    });
    // main.js ascolta questo evento (video, animazioni, filigrana)
    document.dispatchEvent(new CustomEvent('preferenze:cambiate', { detail: { ...pref } }));
  }
  applica();

  /* ---------- Pulsante nell'header ---------- */
  const menuBtn = document.querySelector('.site-header .btn-menu');
  if (!menuBtn || !window.bootstrap) return;
  const btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'btn-preferenze';
  btn.setAttribute('data-bs-toggle', 'offcanvas');
  btn.setAttribute('data-bs-target', '#preferenze');
  btn.setAttribute('aria-controls', 'preferenze');
  btn.innerHTML = '<span class="btn-preferenze__icona" aria-hidden="true">Aa</span><span class="visually-hidden">Preferenze di lettura</span>';
  const gruppo = document.createElement('div');
  gruppo.className = 'header-azioni';
  menuBtn.replaceWith(gruppo);
  gruppo.append(btn, menuBtn);

  /* ---------- Pannello ---------- */
  const riduciSistema = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const gruppiRadio = Object.entries(OPZIONI).map(([k, o]) => `
      <fieldset class="pref-gruppo">
        <legend>${o.titolo}</legend>
        <div class="pref-scelte${k === 'carattere' ? ' pref-scelte--colonna' : ''}">
          ${o.voci.map(([v, nome, nota], i) => `
          <label class="pref-scelta"${k === 'carattere' ? ` data-anteprima="${v || 'lexend'}"` : ''}>
            <input type="radio" name="pref-${k}" value="${v}">
            <span class="pref-scelta__nome">${nome}</span>${nota ? `<span class="pref-scelta__nota">${nota}</span>` : ''}
          </label>`).join('')}
        </div>
      </fieldset>`).join('');
  const gruppiCheck = Object.entries(INTERRUTTORI).map(([k, [v, nome, nota]]) => `
      <div class="pref-interruttore form-switch">
        <input class="form-check-input" type="checkbox" role="switch" id="pref-${k}" name="pref-${k}" value="${v}" aria-describedby="pref-${k}-nota">
        <label for="pref-${k}">${nome}</label>
        <p id="pref-${k}-nota" class="pref-scelta__nota">${nota}${k === 'movimento' && riduciSistema ? ' <strong>Già attivo dalle impostazioni del tuo dispositivo.</strong>' : ''}</p>
      </div>`).join('');

  const pannello = document.createElement('div');
  pannello.className = 'offcanvas offcanvas-end pref-pannello';
  pannello.id = 'preferenze';
  pannello.tabIndex = -1;
  pannello.setAttribute('aria-labelledby', 'preferenze-titolo');
  pannello.innerHTML = `
    <div class="offcanvas-header">
      <h2 class="offcanvas-title h4" id="preferenze-titolo">Preferenze di lettura</h2>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Chiudi le preferenze"></button>
    </div>
    <div class="offcanvas-body">
      <p class="pref-intro">Le modifiche si vedono subito e restano valide su tutte le pagine di questo sito, su questo dispositivo.</p>
      <form class="pref-form">${gruppiRadio}
        <fieldset class="pref-gruppo"><legend>Altro</legend>${gruppiCheck}</fieldset>
        <button type="button" class="btn btn-fr w-100 mt-2" data-azione="ripristina">Ripristina le impostazioni iniziali</button>
        <p class="visually-hidden" aria-live="polite" data-ruolo="stato"></p>
      </form>
    </div>`;
  document.body.appendChild(pannello);

  const form = pannello.querySelector('form');
  const stato = pannello.querySelector('[data-ruolo="stato"]');
  function sincronizza() {
    Object.keys(OPZIONI).forEach(k => {
      form.querySelectorAll(`[name="pref-${k}"]`).forEach(r => { r.checked = r.value === (pref[k] || ''); });
    });
    Object.keys(INTERRUTTORI).forEach(k => {
      const c = form.querySelector(`[name="pref-${k}"]`);
      c.checked = !!pref[k] || (k === 'movimento' && riduciSistema);
      if (k === 'movimento' && riduciSistema) c.disabled = true;   // il dispositivo lo impone già
    });
  }
  sincronizza();

  form.addEventListener('change', e => {
    const k = e.target.name.replace('pref-', '');
    if (e.target.type === 'checkbox') pref[k] = e.target.checked ? e.target.value : '';
    else pref[k] = e.target.value;
    Object.keys(pref).forEach(c => { if (!pref[c]) delete pref[c]; });
    scrivi(pref); applica();
  });
  form.querySelector('[data-azione="ripristina"]').addEventListener('click', () => {
    pref = {}; scrivi(pref); applica(); sincronizza();
    stato.textContent = 'Impostazioni iniziali ripristinate.';
  });

  // le altre schede aperte del sito si aggiornano da sole
  window.addEventListener('storage', e => { if (e.key === CHIAVE) { pref = leggi(); applica(); sincronizza(); } });
})();
