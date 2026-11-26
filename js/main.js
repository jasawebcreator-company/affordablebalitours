/* Affordable Bali Tours: functioning WhatsApp inquiry + simple enhancements. */
(function () {
  'use strict';
  const WA_NUMBER = '6285735860993';
  const form = document.getElementById('customTourForm');
  const chips = Array.from(document.querySelectorAll('.interest-chip'));
  const waUrl = message => 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(message);

  const yearLabel = document.getElementById('currentYear');
  if (yearLabel) yearLabel.textContent = String(new Date().getFullYear());
  const dateInput = document.getElementById('tourDate');
  // Avoid selecting a date before today's local calendar day.
  const now = new Date();
  const localDate = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  if (dateInput) dateInput.min = localDate;

  chips.forEach(chip => chip.addEventListener('click', () => {
    const selected = chip.getAttribute('aria-pressed') === 'true';
    chip.setAttribute('aria-pressed', String(!selected));
  }));

  function getValue(id) { return (document.getElementById(id).value || '').trim(); }
  function cleanForWhatsapp(value) { return value.replace(/[\r\n]+/g, ' ').trim(); }
  function openWhatsApp(message) {
    // Direct navigation is more reliable than pop-up windows on mobile browsers.
    window.open(waUrl(message), '_blank', 'noopener,noreferrer');
  }
  if (form) {
    form.addEventListener('submit', event => {
      event.preventDefault();
      form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
      const requiredIds = ['guestCount', 'tourDuration'];
      const missing = requiredIds.map(id => document.getElementById(id)).filter(el => !el.value);
      if (missing.length) { missing.forEach(el => el.classList.add('is-invalid')); missing[0].focus(); return; }
      const interests = chips.filter(el => el.getAttribute('aria-pressed') === 'true').map(el => el.dataset.interest);
      const message = [
        'Hello Affordable Bali Tours! I would like to plan a Custom Bali Tour.',
        '',
        'Name: ' + (cleanForWhatsapp(getValue('guestName')) || 'Not provided'),
        'Travel date: ' + (getValue('tourDate') || 'Flexible / not decided'),
        'Number of guests: ' + getValue('guestCount'),
        'Tour duration: ' + getValue('tourDuration'),
        'Pickup location: ' + (cleanForWhatsapp(getValue('pickupArea')) || 'Not decided'),
        'Travel interests: ' + (interests.length ? interests.join(', ') : 'Open to suggestions'),
        'Special requests: ' + (cleanForWhatsapp(getValue('tourNotes')) || 'None at the moment'),
        '',
        'Could you suggest an itinerary and send me a personalized quote? Thank you!'
      ].join('\n');
      openWhatsApp(message);
    });
  }
  const carousel = document.getElementById('heroCarousel');
  if (carousel) {
    carousel.addEventListener('slid.bs.carousel', () => {
      const current = document.getElementById('slideCurrent');
      const active = carousel.querySelector('.carousel-item.active');
      if (current && active) current.textContent = String(Array.from(active.parentElement.children).indexOf(active) + 1).padStart(2, '0');
    });
  }
  document.querySelectorAll('.vehicle-inquiry').forEach(button => {
    button.addEventListener('click', () => {
      const vehicle = button.dataset.vehicle;
      openWhatsApp('Hello Affordable Bali Tours! I would like to ask about your ' + vehicle + ' with a private driver (10 hours). Could you share availability, inclusions and the final price for my travel date?');
    });
  });
  // Close expanded Bootstrap mobile navigation after following an in-page link.
  document.querySelectorAll('#mainNav a[href^="#"]').forEach(link => {
    link.addEventListener('click', () => {
      const expanded = document.getElementById('mainNav');
      if (window.bootstrap && expanded.classList.contains('show')) {
        window.bootstrap.Collapse.getOrCreateInstance(expanded).hide();
      }
    });
  });
})();
