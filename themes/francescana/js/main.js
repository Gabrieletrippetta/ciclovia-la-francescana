/* Ciclovia La Francescana — interazioni */
(() => {
  'use strict';

  document.documentElement.classList.add('js');
  // movimento ridotto: dalle impostazioni del dispositivo OPPURE dalle Preferenze di lettura del sito
  const mqRidotto = window.matchMedia('(prefers-reduced-motion: reduce)');
  const fermo = () => mqRidotto.matches || document.documentElement.dataset.movimento === 'fermo';
  const reduceMotion = fermo();

  /* 1. Animate.css allo scroll ------------------------------------------
     Uso: <div data-animate="fadeInUp" data-delay="150">  (delay in ms) */
  const animated = document.querySelectorAll('[data-animate]');

  if (reduceMotion || !('IntersectionObserver' in window)) {
    animated.forEach(el => el.classList.add('animate__animated'));
  } else {
    const io = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const delay = el.dataset.delay;
        if (delay) el.style.animationDelay = delay + 'ms';
        el.classList.add('animate__animated', 'animate__' + el.dataset.animate);
        obs.unobserve(el); // anima una sola volta
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    animated.forEach(el => io.observe(el));
  }

  /* 2. Video decorativi: play solo quando visibili ------------------------
     Risparmia batteria/CPU su mobile. La Bacheca dei Sorrisi (con controls)
     viene solo messa in pausa quando esce dallo schermo. */
  const videos = document.querySelectorAll('video');
  const decorativi = [...document.querySelectorAll('video[autoplay]')];
  if (reduceMotion) decorativi.forEach(v => { v.removeAttribute('autoplay'); v.pause(); v.dataset.fermato = '1'; v.dataset.fermatoPref = '1'; });

  if ('IntersectionObserver' in window) {
    const vio = new IntersectionObserver(entries => {
      entries.forEach(({ target: v, isIntersecting }) => {
        const decorativo = decorativi.includes(v);
        if (isIntersecting) {
          // non riparte se l'utente l'ha messo in pausa
          if (decorativo && !v.dataset.fermato) v.play().catch(() => {});
        } else {
          v.pause();
        }
      });
    }, { threshold: 0.25 });
    videos.forEach(v => vio.observe(v));
  }

  /* 2b. Pulsante pausa sui video in loop (WCAG 2.2.2) ----------------------
     Ogni contenuto che si muove da solo per più di 5 secondi deve poter
     essere fermato. Il pulsante viene aggiunto subito dopo ogni video. */
  decorativi.forEach(v => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'video-pausa';
    const aggiorna = () => {
      const fermo = !!v.dataset.fermato;
      btn.setAttribute('aria-label', fermo ? 'Riproduci il video' : 'Metti in pausa il video');
      btn.innerHTML = fermo
        ? '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M4 2l10 6-10 6z" fill="currentColor"/></svg>'
        : '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 2h3.5v12H3zM9.5 2H13v12H9.5z" fill="currentColor"/></svg>';
    };
    btn.addEventListener('click', () => {
      delete v.dataset.fermatoPref;   // scelta esplicita della persona: vince sulla preferenza
      if (v.dataset.fermato) { delete v.dataset.fermato; v.play().catch(() => {}); }
      else { v.dataset.fermato = '1'; v.pause(); }
      aggiorna();
    });
    aggiorna();
    v._aggiornaPausa = aggiorna;
    v.after(btn);
  });

  /* 2c. "Ferma animazioni e video" dalle Preferenze di lettura, attivato o tolto mentre si è sulla pagina */
  document.addEventListener('preferenze:cambiate', () => {
    const f = fermo();
    decorativi.forEach(v => {
      if (f && !v.dataset.fermato) { v.dataset.fermato = '1'; v.dataset.fermatoPref = '1'; v.pause(); }
      else if (!f && v.dataset.fermatoPref) { delete v.dataset.fermato; delete v.dataset.fermatoPref; v.play().catch(() => {}); }
      v._aggiornaPausa?.();
    });
    if (f) animated.forEach(el => el.classList.add('animate__animated'));
  });

  /* 3. Header solido dopo lo scroll -------------------------------------- */
  const header = document.querySelector('.site-header');
  const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 60);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* 4. Chiudi l'offcanvas quando si clicca una voce del menu -------------- */
  const menuEl = document.getElementById('menu');
  if (menuEl && window.bootstrap) {
    menuEl.querySelectorAll('a[href^="#"]').forEach(a =>
      a.addEventListener('click', () => bootstrap.Offcanvas.getOrCreateInstance(menuEl).hide())
    );
  }

  /* 5. Tappe: frecce per lo scorrimento orizzontale ----------------------
     Ogni click scorre di una "pagina" (quante card sono visibili). */
  const track = document.getElementById('tappe-track');
  if (track) {
    const btns = document.querySelectorAll('.tappe-btn');
    const update = () => {
      const max = track.scrollWidth - track.clientWidth - 2;
      btns.forEach(b => {
        b.disabled = b.dataset.dir === '-1' ? track.scrollLeft <= 2 : track.scrollLeft >= max;
      });
    };
    btns.forEach(b => b.addEventListener('click', () => {
      track.scrollBy({ left: Number(b.dataset.dir) * track.clientWidth, behavior: fermo() ? 'auto' : 'smooth' });
    }));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  /* 6. Anno nel footer --------------------------------------------------- */
  const y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();
})();

/* Logo in filigrana: gira piano con lo scorrimento, come una ruota (vedi .filigrana in style.css) */
(() => {
  const el = document.querySelectorAll('.filigrana');
  if (!el.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  let attesa = false;
  const gira = () => {
    // ferma (e torna dritta) se nelle Preferenze di lettura è attivo "Ferma animazioni e video"
    const g = document.documentElement.dataset.movimento === 'fermo' ? 0 : window.scrollY * 0.06;   // gradi per pixel di scorrimento
    el.forEach(s => s.style.setProperty('--giro', (s.classList.contains('filigrana--sx') ? -g : g) + 'deg'));
    attesa = false;
  };
  window.addEventListener('scroll', () => { if (!attesa) { attesa = true; requestAnimationFrame(gira); } }, { passive: true });
  document.addEventListener('preferenze:cambiate', gira);
  gira();
})();
