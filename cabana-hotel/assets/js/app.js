document.querySelector('.menu-toggle')?.addEventListener('click', () => {
  const nav = document.querySelector('.main-nav');
  nav.classList.toggle('open');
  document.querySelector('.menu-toggle').setAttribute('aria-expanded', nav.classList.contains('open'));
});

const form = document.querySelector('#booking-form');
if (form) {
  const checkin = document.querySelector('#checkin');
  const checkout = document.querySelector('#checkout');
  const roomId = document.querySelector('#room-id');
  const subtotal = document.querySelector('#subtotal');
  const taxes = document.querySelector('#taxes');
  const total = document.querySelector('#total');
  const summaryRoom = document.querySelector('#summary-room');
  const fee = 140;
  const taxRate = 0.12;
  const formatDate = date => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
  };
  const parseDate = value => {
    const [year, month, day] = value.split('-').map(Number);
    return new Date(year, month - 1, day);
  };
  const formatLkr = amount => `LKR ${amount.toLocaleString('en-LK', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  if (checkin) checkin.min = formatDate(tomorrow);

  function updateSummary() {
    const selected = document.querySelector('.cabana-option input:checked');
    if (!selected) return;
    document.querySelectorAll('.cabana-option').forEach(el => el.classList.remove('selected'));
    selected.closest('.cabana-option').classList.add('selected');
    const rate = Number(selected.dataset.rate);
    roomId.value = selected.value;
    summaryRoom.textContent = selected.closest('.cabana-option').querySelector('strong').textContent;
    let nights = 1;
    const validDates = checkin.value && checkout.value && parseDate(checkout.value) > parseDate(checkin.value);
    checkout.setCustomValidity(validDates || !checkout.value ? '' : 'Check-out must be after check-in.');
    if (validDates) nights = Math.round((parseDate(checkout.value) - parseDate(checkin.value)) / 86400000);
    const roomCost = rate*nights;
    const tax = Math.round((roomCost + fee) * taxRate * 100) / 100;
    subtotal.textContent = formatLkr(roomCost);
    document.querySelector('#fee').textContent = formatLkr(fee);
    taxes.textContent = formatLkr(tax);
    total.textContent = formatLkr(Math.round((roomCost + fee + tax) * 100) / 100);
  }
  document.querySelectorAll('.cabana-option input').forEach(input => input.addEventListener('change', updateSummary));
  [checkin,checkout].forEach(input => input?.addEventListener('change', () => {
    if (checkin.value) {
      const minimumCheckout = parseDate(checkin.value);
      minimumCheckout.setDate(minimumCheckout.getDate() + 1);
      checkout.min = formatDate(minimumCheckout);
    }
    updateSummary();
  }));
  form.addEventListener('submit', event => {
    updateSummary();
    if (!form.checkValidity()) {
      event.preventDefault();
      form.reportValidity();
    }
  });
  updateSummary();
}

const roomFilters = document.querySelector('#room-filters');
if (roomFilters) {
  roomFilters.querySelectorAll('button').forEach(btn => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.category;
      window.location.href = cat ? `?page=rooms&category=${encodeURIComponent(cat)}` : '?page=rooms';
    });
  });
}

const galleryCards = Array.from(document.querySelectorAll('.gallery-reference-card'));
const galleryLightbox = document.querySelector('#gallery-lightbox');
if (galleryCards.length && galleryLightbox) {
  const filters = document.querySelectorAll('.gallery-filter');
  const count = document.querySelector('#photo-count');
  const lightboxImage = document.querySelector('#gallery-lightbox-image');
  const lightboxTitle = document.querySelector('#gallery-lightbox-title');
  const lightboxCategory = document.querySelector('#gallery-lightbox-category');
  const lightboxCounter = document.querySelector('#gallery-lightbox-counter');
  let visibleCards = galleryCards.slice();
  let currentIndex = 0;

  function updateLightbox(index) {
    currentIndex = index;
    const card = visibleCards[currentIndex];
    if (!card) return;
    const image = card.querySelector('img');
    lightboxImage.src = image.src;
    lightboxImage.alt = image.alt;
    lightboxTitle.textContent = card.dataset.title;
    lightboxCategory.textContent = card.dataset.category === 'Nature' ? 'Nature & Surroundings' : card.dataset.category;
    lightboxCounter.textContent = `${currentIndex + 1} / ${visibleCards.length}`;
  }

  function closeLightbox() {
    galleryLightbox.classList.remove('open');
    galleryLightbox.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  filters.forEach(filter => filter.addEventListener('click', () => {
    const selected = filter.dataset.filter;
    filters.forEach(item => item.classList.toggle('active', item === filter));
    visibleCards = galleryCards.filter(card => selected === 'all' || card.dataset.category === selected);
    galleryCards.forEach(card => card.classList.toggle('is-hidden', !visibleCards.includes(card)));
    count.textContent = `${visibleCards.length} ${visibleCards.length === 1 ? 'Moment' : 'Moments'}`;
  }));

  galleryCards.forEach(card => card.addEventListener('click', () => {
    const index = visibleCards.indexOf(card);
    if (index < 0) return;
    updateLightbox(index);
    galleryLightbox.classList.add('open');
    galleryLightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }));

  document.querySelector('#gallery-lightbox-close').addEventListener('click', closeLightbox);
  galleryLightbox.addEventListener('click', event => {
    if (event.target === galleryLightbox) closeLightbox();
  });
  document.querySelector('#gallery-lightbox-prev').addEventListener('click', () => updateLightbox((currentIndex - 1 + visibleCards.length) % visibleCards.length));
  document.querySelector('#gallery-lightbox-next').addEventListener('click', () => updateLightbox((currentIndex + 1) % visibleCards.length));
  document.addEventListener('keydown', event => {
    if (!galleryLightbox.classList.contains('open')) return;
    if (event.key === 'Escape') closeLightbox();
    if (event.key === 'ArrowLeft') updateLightbox((currentIndex - 1 + visibleCards.length) % visibleCards.length);
    if (event.key === 'ArrowRight') updateLightbox((currentIndex + 1) % visibleCards.length);
  });
}
