(() => {
  'use strict';
  const ui = document.getElementById('vig-analytics-consent');
  const manage = document.querySelector('[data-vig-cookie-settings]');
  if (!ui || !manage) return;
  const id = ui.dataset.measurementId;
  if (!/^G-[A-Z0-9]{6,20}$/.test(id)) return;
  const key = 'vig-analytics-consent-v1';
  const ttl = 180 * 86400000;
  const accept = ui.querySelector('[data-vig-accept]');
  const reject = ui.querySelector('[data-vig-reject]');
  let active = false;
  const readChoice = () => {
    try {
      const value = JSON.parse(localStorage.getItem(key));
      return value && value.until > Date.now() && ['yes', 'no'].includes(value.choice) ? value.choice : '';
    } catch { return ''; }
  };
  const record = (choice) => {
    try { localStorage.setItem(key, JSON.stringify({ choice, until: Date.now() + ttl })); } catch { }
  };
  const clearOurCookies = () => {
    const streamCookie = '_ga_' + id.slice(2);
    for (const name of ['_ga', streamCookie]) {
      const clear = name + '=; Max-Age=0; path=/; SameSite=Lax; Secure';
      document.cookie = clear;
      document.cookie = clear + '; domain=' + location.hostname;
      document.cookie = clear + '; domain=vigilus-guinee.com';
    }
  };
  const activate = () => {
    if (active) return;
    active = true;
    window['ga-disable-' + id] = false;
    window.dataLayer = window.dataLayer || [];
    window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
    window.gtag('consent', 'default', {
      analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied'
    });
    window.gtag('consent', 'update', { analytics_storage: 'granted' });
    window.gtag('js', new Date());
    window.gtag('config', id, {
      allow_google_signals: false, allow_ad_personalization_signals: false,
      page_location: location.origin + location.pathname,
      page_referrer: document.referrer ? new URL(document.referrer).origin : ''
    });
    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    document.head.appendChild(script);
  };
  manage.hidden = false;
  manage.addEventListener('click', () => {
    ui.hidden = false;
    accept.focus();
  });
  accept.addEventListener('click', () => {
    record('yes');
    activate();
    ui.hidden = true;
    manage.focus({preventScroll: true});
  });
  reject.addEventListener('click', () => {
    window['ga-disable-' + id] = true;
    record('no');
    clearOurCookies();
    ui.hidden = true;
    if (active) location.reload();
    else manage.focus({preventScroll: true});
  });
  const choice = readChoice();
  if (choice === 'yes') activate();
  else {
    window['ga-disable-' + id] = true;
    clearOurCookies();
    if (choice !== 'no') ui.hidden = false;
  }
})();
