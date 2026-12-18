/* Ciclovia La Francescana — mappa e altimetria collegate
   - Passando sul grafico, il punto si muove sulla mappa.
   - Passando (o toccando) il tracciato sulla mappa, il cursore si muove sul grafico.
   - Il tracciato si legge dal GPX indicato in data-gpx su #mappa-percorso.
     Se il file non c'è (o la pagina è aperta da file:// senza server),
     viene usato un tracciato dimostrativo che passa per i comuni. */
(() => {
  'use strict';

  const mapEl = document.getElementById('mappa-percorso');
  const profEl = document.getElementById('altimetria');
  if (!mapEl || !profEl || !window.L) return;

  const infoEl = document.getElementById('alt-info');
  // Pagina di una singola tappa: <div id="mappa-percorso" data-tappa="3"> zooma e tiene evidenziata quella tappa
  const FISSA = Number(mapEl.dataset.tappa || 0) - 1;
  const statsEl = document.getElementById('alt-stats');
  const demoEl = document.getElementById('alt-demo');

  /* Comuni toccati dalla ciclovia, nell'ordine delle tappe.
     Coordinate e quote indicative: servono per i segnaposto e per il tracciato demo. */
  const COMUNI = [
    { nome: 'Foligno',           lat: 42.9561, lon: 12.7033, ele: 234 },
    { nome: 'Trevi',             lat: 42.8775, lon: 12.7470, ele: 412 },
    { nome: 'Campello sul Clitunno', lat: 42.8205, lon: 12.7770, ele: 290 },
    { nome: 'Spoleto',           lat: 42.7340, lon: 12.7380, ele: 396 },
    { nome: 'Castel Ritaldi',    lat: 42.8226, lon: 12.6727, ele: 296 },
    { nome: 'Giano dell’Umbria', lat: 42.8331, lon: 12.5783, ele: 546 },
    { nome: 'Gualdo Cattaneo',   lat: 42.9113, lon: 12.5566, ele: 446 },
    { nome: 'Montefalco',        lat: 42.8930, lon: 12.6517, ele: 472 },
    { nome: 'Bevagna',           lat: 42.9330, lon: 12.6100, ele: 225 },
    { nome: 'Cannara',           lat: 42.9950, lon: 12.5830, ele: 191 },
    { nome: 'Assisi',            lat: 43.0707, lon: 12.6175, ele: 424 },
    { nome: 'Spello',            lat: 42.9900, lon: 12.6720, ele: 280 },
    { nome: 'Foligno',           lat: 42.9561, lon: 12.7033, ele: 234 }
  ];

  /* Un colore per tratto (tappa), nell'ordine delle tappe. Cambiali qui. */
  const COLORI_TRATTI = [
    '#a4473d', // 01 Foligno – Trevi                   terracotta
    '#2f7f78', // 02 Trevi – Campello sul Clitunno     verde acqua
    '#c58b2b', // 03 Campello sul Clitunno – Spoleto   ocra
    '#3f6ea8', // 04 Spoleto – Castel Ritaldi          blu
    '#6f8a3a', // 05 Castel Ritaldi – Giano            oliva
    '#b5507a', // 06 Giano – Gualdo Cattaneo           rosa antico
    '#5b6470', // 07 Gualdo Cattaneo – Montefalco      ardesia
    '#d06a2c', // 08 Montefalco – Bevagna              arancio
    '#7b4f9d', // 09 Bevagna – Cannara                 viola
    '#4c9a5b', // 10 Cannara – Assisi                  verde
    '#8a5a2b', // 11 Assisi – Spello                   marrone
    '#2b5d8a'  // 12 Spello – Foligno                  blu notte
  ];
  /* Nomi dei comuni sempre visibili sulla mappa: da che lato del puntino si scrivono.
     I paesi sul lato ovest dell'anello vanno a sinistra, quelli a est a destra,
     così le scritte non coprono il tracciato e non si sovrappongono. */
  const DIREZIONE_ETICHETTA = {
    'Foligno': 'right', 'Trevi': 'right', 'Campello sul Clitunno': 'bottom', 'Spoleto': 'bottom',
    'Castel Ritaldi': 'top', 'Giano dell’Umbria': 'left', 'Gualdo Cattaneo': 'left', 'Montefalco': 'bottom',
    'Bevagna': 'left', 'Cannara': 'left', 'Assisi': 'top', 'Spello': 'right'
  };
  const SPOSTAMENTO = { right: [8, 0], left: [-8, 0], top: [0, -8], bottom: [0, 8] };
  const COLORE = getComputedStyle(document.documentElement).getPropertyValue('--terracotta').trim() || '#a4473d';
  const fmtKm = km => km.toLocaleString('it-IT', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
  const fmtM = m => Math.round(m).toLocaleString('it-IT');

  /* ---------- Geometria ---------- */
  const R = 6371; // km
  const rad = d => d * Math.PI / 180;
  function distKm(a, b) {
    const dLat = rad(b.lat - a.lat), dLon = rad(b.lon - a.lon);
    const h = Math.sin(dLat / 2) ** 2 + Math.cos(rad(a.lat)) * Math.cos(rad(b.lat)) * Math.sin(dLon / 2) ** 2;
    return 2 * R * Math.asin(Math.sqrt(h));
  }

  /* ---------- Caricamento tracciato ---------- */
  async function caricaGpx(url) {
    const r = await fetch(url);
    if (!r.ok) throw new Error('GPX non trovato');
    const xml = new DOMParser().parseFromString(await r.text(), 'application/xml');
    const pts = [...xml.querySelectorAll('trkpt, rtept')].map(p => ({
      lat: parseFloat(p.getAttribute('lat')),
      lon: parseFloat(p.getAttribute('lon')),
      ele: parseFloat(p.querySelector('ele')?.textContent ?? '0')
    })).filter(p => Number.isFinite(p.lat) && Number.isFinite(p.lon));
    if (pts.length < 2) throw new Error('GPX vuoto');
    return pts;
  }

  // Tracciato finto: unisce i comuni scendendo a valle tra un borgo e l'altro
  function tracciatoDemo() {
    const pts = [];
    for (let i = 0; i < COMUNI.length - 1; i++) {
      const a = COMUNI[i], b = COMUNI[i + 1];
      const n = Math.max(20, Math.round(distKm(a, b) / 0.15));
      const valle = Math.min(a.ele, b.ele) - 205;
      for (let k = 0; k < n; k++) {
        const t = k / n;
        const curva = Math.sin(t * Math.PI) * 0.012 * (i % 2 ? 1 : -1); // piccola deviazione laterale
        pts.push({
          lat: a.lat + (b.lat - a.lat) * t + curva * (b.lon - a.lon),
          lon: a.lon + (b.lon - a.lon) * t - curva * (b.lat - a.lat),
          ele: a.ele + (b.ele - a.ele) * t - Math.max(0, valle) * Math.sin(t * Math.PI) ** 0.6
               + Math.sin(t * 37 + i) * 6
        });
      }
    }
    pts.push({ ...COMUNI[COMUNI.length - 1] });
    return pts;
  }

  /* ---------- Avvio ---------- */
  (async () => {
    let pts, demo = false;
    try { pts = await caricaGpx(mapEl.dataset.gpx); }
    catch { pts = tracciatoDemo(); demo = true; }
    if (demoEl) demoEl.hidden = !demo;

    // distanze progressive
    let tot = 0;
    pts.forEach((p, i) => { if (i) tot += distKm(pts[i - 1], p); p.km = tot; });

    // dislivello positivo (con soglia per non contare il "rumore" del GPS)
    let salita = 0, base = pts[0].ele;
    pts.forEach(p => {
      if (p.ele - base > 3) { salita += p.ele - base; base = p.ele; }
      else if (base - p.ele > 3) base = p.ele;
    });
    const eles = pts.map(p => p.ele);
    const eMin = Math.min(...eles), eMax = Math.max(...eles);
    if (statsEl) statsEl.textContent = `${fmtKm(tot)} km · ↑ ${fmtM(salita)} m · max ${fmtM(eMax)} m`;
    // descrizione dell'altimetria per gli screen reader (il grafico in sé non è leggibile)
    profEl.setAttribute('aria-label',
      `Profilo altimetrico: ${fmtKm(tot)} km, salita totale ${fmtM(salita)} m, quota massima ${fmtM(eMax)} m`);

    // comuni proiettati sul tracciato (il punto più vicino)
    const nearestIdx = (lat, lon, da = 0) => {
      let best = da, bd = Infinity;
      for (let i = da; i < pts.length; i++) {
        const d = (pts[i].lat - lat) ** 2 + ((pts[i].lon - lon) * Math.cos(rad(lat))) ** 2;
        if (d < bd) { bd = d; best = i; }
      }
      return best;
    };
    // ogni comune si cerca solo dopo il precedente: così un tracciato che passa
    // due volte vicino allo stesso paese non confonde l'ordine delle tappe
    let ultimo = 0;
    const tappe = COMUNI.map((c, j) => {
      const idx = j === 0 ? 0 : j === COMUNI.length - 1 ? pts.length - 1 : nearestIdx(c.lat, c.lon, ultimo + 1);
      ultimo = idx;
      return { ...c, idx };
    });
    // tratti = tappe: dal comune k al comune k+1
    const tratti = tappe.slice(0, -1).map((t, k) => ({
      n: k + 1,
      da: t.nome, a: tappe[k + 1].nome,
      i0: t.idx, i1: tappe[k + 1].idx,
      colore: COLORI_TRATTI[k % COLORI_TRATTI.length]
    }));
    const trattoDi = i => {
      for (let k = tratti.length - 1; k >= 0; k--) if (i >= tratti[k].i0) return k;
      return 0;
    };

    /* ---------- Mappa ---------- */
    const map = L.map(mapEl, { scrollWheelZoom: false, zoomSnap: 0.25 });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 18,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    const latlngs = pts.map(p => [p.lat, p.lon]);
    const STILE = {
      normale:   { bordo: 7,  linea: 4, opacita: 1 },
      attivo:    { bordo: 12, linea: 8, opacita: 1 },
      attenuato: { bordo: 7,  linea: 4, opacita: .45 }
    };
    tratti.forEach(t => {
      const ll = latlngs.slice(t.i0, t.i1 + 1);
      t.bordo = L.polyline(ll, { color: '#fff', weight: STILE.normale.bordo, opacity: .9, interactive: false }).addTo(map);
      t.linea = L.polyline(ll, { color: t.colore, weight: STILE.normale.linea, interactive: false }).addTo(map);
    });
    /* Numero della tappa a metà di ogni tratto: le tappe si distinguono anche senza
       vedere i colori (daltonismo, stampa in bianco e nero). Cerchio bianco, bordo
       del colore della tappa, numero nero: contrasto sempre alto. Cliccabile. */
    const numeriTappe = tratti.map((t, k) => {
      const meta = (pts[t.i0].km + pts[t.i1].km) / 2;
      let im = t.i0; while (im < t.i1 && pts[im].km < meta) im++;
      return L.marker(latlngs[im], {
        icon: L.divIcon({ className: 'num-tappa', html: `<span style="border-color:${t.colore}">${t.n}</span>`, iconSize: [26, 26], iconAnchor: [13, 13] }),
        keyboard: false, title: `Tappa ${String(t.n).padStart(2, '0')}: ${t.da} – ${t.a}`
      }).on('click', () => attiva(im, 'mappa')).addTo(map);
    });
    function evidenzia(k) {
      tratti.forEach((t, j) => {
        const st = k < 0 ? STILE.normale : j === k ? STILE.attivo : STILE.attenuato;
        t.bordo.setStyle({ weight: st.bordo, opacity: .9 * st.opacita });
        t.linea.setStyle({ weight: st.linea, opacity: st.opacita });
      });
      if (k >= 0) { tratti[k].bordo.bringToFront(); tratti[k].linea.bringToFront(); }
      hit.bringToFront();
      tappaMarkers.forEach(m => m.bringToFront());
      numeriTappe.forEach((m, j) => m.getElement()?.classList.toggle('is-attenuato', k >= 0 && j !== k));
    }
    // linea invisibile più larga: rende facile "prendere" il tracciato col dito o il mouse
    const hit = L.polyline(latlngs, { opacity: 0, weight: 24 }).addTo(map);
    // margini più ampi ai lati: lasciano spazio ai nomi dei comuni
    const stretta = mapEl.clientWidth < 500;
    map.fitBounds(L.latLngBounds(latlngs), stretta
      ? { paddingTopLeft: [110, 24], paddingBottomRight: [70, 34] }
      : { paddingTopLeft: [110, 28], paddingBottomRight: [130, 36] });

    const visti = new Set();
    const tappaMarkers = [];
    tappe.forEach(t => {
      if (visti.has(t.nome)) return; visti.add(t.nome);
      const dir = DIREZIONE_ETICHETTA[t.nome] || 'right';
      const m = L.circleMarker([t.lat, t.lon], { radius: 5, color: '#1f1f1f', weight: 2, fillColor: '#fff', fillOpacity: 1 })
        .bindTooltip(t.nome, { permanent: true, direction: dir, offset: SPOSTAMENTO[dir], className: 'etichetta-comune' })
        .on('click', () => attiva(t.idx, 'mappa'))
        .addTo(map);
      tappaMarkers.push(m);
    });

    // Il disegno della mappa (tessere, tracciato, puntini, nomi dei comuni) non è
    // navigabile da screen reader: lo si nasconde e lo si sostituisce con la
    // descrizione testuale collegata a #mappa-percorso tramite aria-describedby.
    // I controlli di zoom e l'attribuzione restano accessibili.
    ['tilePane', 'overlayPane', 'shadowPane', 'markerPane', 'tooltipPane', 'popupPane']
      .forEach(p => map.getPane(p)?.setAttribute('aria-hidden', 'true'));

    const punto = L.circleMarker(latlngs[0], {
      radius: 8, color: '#fff', weight: 3, fillColor: COLORE, fillOpacity: 1, interactive: false
    });

    const daMappa = e => attiva(nearestIdx(e.latlng.lat, e.latlng.lng), 'mappa');
    hit.on('mousemove click', daMappa);

    /* ---------- Grafico altimetrico (SVG) ---------- */
    const NS = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(NS, 'svg');
    profEl.appendChild(svg);
    let W = 0, H = 0;
    const M = { t: 18, r: 12, b: 26, l: 42 };
    const x = km => M.l + (km / tot) * (W - M.l - M.r);
    const y = e => M.t + (1 - (e - yMin) / (yMax - yMin)) * (H - M.t - M.b);
    const yMin = Math.floor((eMin - 30) / 50) * 50;
    const yMax = Math.ceil((eMax + 30) / 50) * 50;
    let cursore;

    function disegna() {
      W = profEl.clientWidth; H = profEl.clientHeight;
      if (!W || !H) return;
      svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
      svg.setAttribute('width', W); svg.setAttribute('height', H);
      svg.innerHTML = '';

      // griglia quote
      const passo = (yMax - yMin) > 400 ? 100 : 50;
      for (let e = yMin; e <= yMax; e += passo) {
        svg.insertAdjacentHTML('beforeend',
          `<line class="alt-grid" x1="${M.l}" x2="${W - M.r}" y1="${y(e)}" y2="${y(e)}"/>` +
          `<text class="alt-ax" x="${M.l - 6}" y="${y(e) + 3}" text-anchor="end">${e}</text>`);
      }
      // km
      const passoKm = tot > 120 ? 25 : tot > 60 ? 10 : 5;
      for (let k = 0; k <= tot; k += passoKm) {
        if (x(tot) - x(k) < 34) continue; // lascia spazio alla scritta "km"
        svg.insertAdjacentHTML('beforeend',
          `<text class="alt-ax" x="${x(k)}" y="${H - 8}" text-anchor="middle">${k}</text>`);
      }
      svg.insertAdjacentHTML('beforeend', `<text class="alt-ax" x="${W - M.r}" y="${H - 8}" text-anchor="end">km</text>`);

      // profilo, un pezzo per tratto (riduce i punti a circa uno per pixel)
      const step = Math.max(1, Math.floor(pts.length / (W - M.l - M.r)));
      tratti.forEach((t, k) => {
        let d = '';
        for (let i = t.i0; i < t.i1; i += step) d += `${d ? 'L' : 'M'}${x(pts[i].km).toFixed(1)},${y(pts[i].ele).toFixed(1)}`;
        d += `L${x(pts[t.i1].km).toFixed(1)},${y(pts[t.i1].ele).toFixed(1)}`;
        const x0 = x(pts[t.i0].km).toFixed(1), x1 = x(pts[t.i1].km).toFixed(1);
        svg.insertAdjacentHTML('beforeend',
          `<g class="alt-tratto" data-k="${k}">` +
          `<path class="alt-area" d="${d}L${x1},${H - M.b}L${x0},${H - M.b}Z" style="fill:${t.colore}"/>` +
          `<path class="alt-line" d="${d}" style="stroke:${t.colore}"/></g>`);
      });

      // numero della tappa in alto, al centro del suo tratto (se c'è spazio)
      tratti.forEach((t, k) => {
        const x0 = x(pts[t.i0].km), x1 = x(pts[t.i1].km);
        if (x1 - x0 < 16) return;
        svg.insertAdjacentHTML('beforeend',
          `<text class="alt-num" data-k="${k}" x="${((x0 + x1) / 2).toFixed(1)}" y="${M.t - 3}" text-anchor="middle">${t.n}</text>`);
      });

      // comuni come tacche
      const vistiG = new Set();
      tappe.forEach((t, j) => {
        const key = t.nome + (j === tappe.length - 1 ? '-fine' : '');
        if (vistiG.has(key)) return; vistiG.add(key);
        const px = x(pts[t.idx].km);
        svg.insertAdjacentHTML('beforeend', `<line class="alt-tick" x1="${px}" x2="${px}" y1="${M.t}" y2="${H - M.b}"/>`);
      });

      // cursore
      svg.insertAdjacentHTML('beforeend',
        `<g class="alt-cursor" style="display:none"><line y1="${M.t}" y2="${H - M.b}"/><circle r="5" style="fill:${COLORE}"/></g>`);
      cursore = svg.querySelector('.alt-cursor');
      if (attivo >= 0) { muoviCursore(attivo); evidenziaGrafico(trattoDi(attivo)); }
      else if (FISSA >= 0) evidenziaGrafico(FISSA);
    }

    function evidenziaGrafico(k) {
      svg.classList.toggle('ha-attivo', k >= 0);
      svg.querySelectorAll('.alt-tratto, .alt-num').forEach(g => g.classList.toggle('is-attivo', Number(g.dataset.k) === k));
    }

    function muoviCursore(i) {
      if (!cursore) return;
      const p = pts[i];
      cursore.style.display = '';
      cursore.querySelector('line').setAttribute('x1', x(p.km));
      cursore.querySelector('line').setAttribute('x2', x(p.km));
      const c = cursore.querySelector('circle');
      c.setAttribute('cx', x(p.km)); c.setAttribute('cy', y(p.ele));
      c.style.fill = tratti[trattoDi(i)].colore;
    }

    // dal grafico alla mappa
    const idxDaKm = km => {
      let lo = 0, hi = pts.length - 1;
      while (lo < hi) { const mid = (lo + hi) >> 1; pts[mid].km < km ? lo = mid + 1 : hi = mid; }
      return lo;
    };
    function daGrafico(ev) {
      const r = svg.getBoundingClientRect();
      const km = Math.min(tot, Math.max(0, ((ev.clientX - r.left) - M.l) / (W - M.l - M.r) * tot));
      attiva(idxDaKm(km), 'grafico');
    }
    svg.addEventListener('pointermove', daGrafico);
    svg.addEventListener('pointerdown', daGrafico);

    // uscendo col mouse da grafico e tracciato, i tratti tornano tutti normali
    // (col dito invece l'ultima tappa toccata resta evidenziata)
    let timerUscita;
    const esci = () => {
      clearTimeout(timerUscita);
      timerUscita = setTimeout(() => {
        trattoAttivo = FISSA; evidenzia(FISSA); evidenziaGrafico(FISSA);
      }, 250);
    };
    const rientra = () => clearTimeout(timerUscita);
    svg.addEventListener('pointerleave', e => { if (e.pointerType === 'mouse') esci(); });
    svg.addEventListener('pointerenter', rientra);
    hit.on('mouseout', esci);
    hit.on('mouseover', rientra);

    /* ---------- Sincronizzazione ---------- */
    let attivo = -1, trattoAttivo = -1;
    function attiva(i, origine) {
      attivo = i;
      const p = pts[i];
      const k = trattoDi(i), t = tratti[k];
      // la mappa resta ferma: si muove solo il punto
      punto.setLatLng([p.lat, p.lon]);
      punto.setStyle({ fillColor: t.colore });
      if (!map.hasLayer(punto)) punto.addTo(map);
      if (k !== trattoAttivo) { trattoAttivo = k; evidenzia(k); evidenziaGrafico(k); }
      punto.bringToFront();
      muoviCursore(i);
      infoEl.innerHTML = `<span class="alt-sw" style="background:${t.colore}"></span>` +
        `Tappa ${String(t.n).padStart(2, '0')} · ${t.da} – ${t.a} · km ${fmtKm(p.km)} · ${fmtM(p.ele)} m`;
    }

    disegna();
    new ResizeObserver(() => disegna()).observe(profEl);

    // pagina della singola tappa: zoom sulla tappa e tappa evidenziata di partenza
    if (FISSA >= 0 && tratti[FISSA]) {
      const t = tratti[FISSA];
      map.fitBounds(L.latLngBounds(latlngs.slice(t.i0, t.i1 + 1)), { padding: [50, 50] });
      trattoAttivo = FISSA; evidenzia(FISSA); evidenziaGrafico(FISSA);
      if (statsEl) statsEl.textContent = `Tappa ${String(t.n).padStart(2, '0')} evidenziata · anello completo ${fmtKm(tot)} km`;
    }

    /* ---------- Esplora il percorso: mappa a tutto schermo ---------- */
    const wrap = document.getElementById('map-wrap');
    const btnApri = document.getElementById('btn-esplora'); // c'è solo su tappe.html
    const btnChiudi = document.getElementById('map-close');
    // A tutto schermo la mappa viene spostata direttamente nel <body>:
    // dentro le sezioni animate (transform) "position: fixed" non coprirebbe lo schermo.
    const segnaposto = document.createComment('map-wrap');
    const setFull = on => {
      if (on) { wrap.before(segnaposto); document.body.appendChild(wrap); }
      else { segnaposto.replaceWith(wrap); }
      wrap.classList.toggle('is-fullscreen', on);
      document.body.style.overflow = on ? 'hidden' : '';
      btnChiudi.hidden = !on;
      map.scrollWheelZoom[on ? 'enable' : 'disable']();
      setTimeout(() => map.invalidateSize(), 50);
      (on ? btnChiudi : btnApri)?.focus();
    };
    btnApri?.addEventListener('click', () => setFull(true));
    btnChiudi?.addEventListener('click', () => setFull(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && wrap.classList.contains('is-fullscreen')) setFull(false); });

    // la mappa nasce dentro un elemento animato: ricalcola le dimensioni quando compare
    new ResizeObserver(() => map.invalidateSize()).observe(mapEl);
  })();
})();