const formatter = new Intl.NumberFormat('es-CO', {
  style: 'currency',
  currency: 'COP',
  maximumFractionDigits: 0
});

const menuToggle = document.querySelector('[data-menu-toggle]');
const mainNav = document.querySelector('[data-main-nav]');
const siteHeader = document.querySelector('.site-header');

menuToggle?.addEventListener('click', () => {
  const isOpen = mainNav?.classList.toggle('open') ?? false;
  siteHeader?.classList.toggle('menu-open', isOpen);
  menuToggle.setAttribute('aria-expanded', String(isOpen));
});

document.querySelectorAll('.main-nav a, .account-link').forEach((link) => {
  link.addEventListener('mouseenter', () => link.classList.add('is-hover'));
  link.addEventListener('mouseleave', () => link.classList.remove('is-hover'));
  link.addEventListener('click', () => {
    mainNav?.classList.remove('open');
    siteHeader?.classList.remove('menu-open');
    menuToggle?.setAttribute('aria-expanded', 'false');
  });
});

document.querySelectorAll('.faq-list details').forEach((detail) => {
  detail.addEventListener('toggle', () => {
    if (!detail.open) return;
    document.querySelectorAll('.faq-list details').forEach((item) => {
      if (item !== detail) item.open = false;
    });
  });
});

const amountInput = document.querySelector('#amount');
const amountOutput = document.querySelector('#amountOutput');
const rateOutput = document.querySelector('#rateOutput');
const paymentOutput = document.querySelector('#paymentOutput');
const installments = document.querySelector('[data-installments]');
const applyLink = document.querySelector('#applyLink');
const simulator = document.querySelector('#simulador');
const automaticMonthlyRate = Number(simulator?.dataset.monthlyRate || 0);
let selectedTerm = 1;

/**
 * Calcula la cuota fija estimada segun monto, tasa mensual y plazo.
 */
function calculatePayment(amount, monthlyRate, months) {
  const rate = monthlyRate / 100;
  if (months === 1) {
    return amount * (1 + rate);
  }
  return amount * (rate * Math.pow(1 + rate, months)) / (Math.pow(1 + rate, months) - 1);
}

/**
 * Actualiza los valores visibles del simulador y el enlace de solicitud.
 */
function updateQuote() {
  if (!amountInput || !amountOutput || !paymentOutput || !rateOutput) return;
  const amount = Number(amountInput.value);
  const rate = automaticMonthlyRate;
  const payment = calculatePayment(amount, rate, selectedTerm);
  amountOutput.textContent = formatter.format(amount).replace('COP', '$');
  rateOutput.textContent = `${rate.toFixed(2)}% M.V.`;
  paymentOutput.textContent = formatter.format(payment).replace('COP', '$');
  if (applyLink) {
    applyLink.href = `index.php?page=solicitud&monto=${amount}&cuotas=${selectedTerm}`;
  }
}

amountInput?.addEventListener('input', updateQuote);
installments?.addEventListener('click', (event) => {
  const button = event.target.closest('button[data-term]');
  if (!button) return;
  selectedTerm = Number(button.dataset.term);
  installments.querySelectorAll('button').forEach((item) => item.classList.remove('active'));
  button.classList.add('active');
  updateQuote();
});

const modal = document.querySelector('[data-plan-modal]');
const planBody = document.querySelector('[data-plan-body]');
document.querySelector('[data-plan-open]')?.addEventListener('click', () => {
  if (!modal || !planBody || !amountInput) return;
  const amount = Number(amountInput.value);
  const rate = automaticMonthlyRate;
  const monthlyRate = rate / 100;
  const fixedPayment = calculatePayment(amount, rate, selectedTerm);
  let balance = amount;
  const rows = Array.from({ length: selectedTerm }, (_, index) => {
    const interest = balance * monthlyRate;
    const capital = index === selectedTerm - 1 ? balance : Math.max(0, fixedPayment - interest);
    const total = capital + interest;
    balance = Math.max(0, balance - capital);
    return `
      <tr>
        <td>${index + 1}</td>
        <td>${formatter.format(capital).replace('COP', '$')}</td>
        <td>${formatter.format(interest).replace('COP', '$')}</td>
        <td>${formatter.format(total).replace('COP', '$')}</td>
      </tr>
    `;
  });
  planBody.innerHTML = rows.join('');
  modal.hidden = false;
});

document.querySelector('[data-plan-close]')?.addEventListener('click', () => {
  if (modal) modal.hidden = true;
});

modal?.addEventListener('click', (event) => {
  if (event.target === modal) modal.hidden = true;
});

const brandbookModal = document.querySelector('[data-brandbook-modal]');
const brandbookOpen = document.querySelector('[data-brandbook-open]');
const brandbookClose = document.querySelector('[data-brandbook-close]');
const brandbookPrev = document.querySelector('[data-brandbook-prev]');
const brandbookNext = document.querySelector('[data-brandbook-next]');
const brandbookPage = document.querySelector('[data-brandbook-page]');
const brandbookCounter = document.querySelector('[data-brandbook-counter]');
const brandbookProgress = document.querySelector('[data-brandbook-progress]');
const brandbookShell = document.querySelector('.brandbook-page-shell');
const brandbookPages = [8, 6, 7];
const brandbookTotalPages = brandbookPages.length;
let brandbookCurrentPage = 0;

/**
 * Genera la ruta de imagen para una pagina del brandbook.
 */
function brandbookPageUrl(page) {
  return `landing-page/assets/img/brandbook/page-${String(page).padStart(2, '0')}.jpg`;
}

/**
 * Cambia la pagina visible del brandbook y sincroniza controles.
 */
function updateBrandbook(pageIndex) {
  brandbookCurrentPage = Math.max(0, Math.min(pageIndex, brandbookTotalPages - 1));
  const originalPage = brandbookPages[brandbookCurrentPage];
  const visiblePageIndex = brandbookCurrentPage + 1;
  if (brandbookShell) brandbookShell.classList.add('is-turning');
  window.setTimeout(() => {
    if (brandbookPage) {
      brandbookPage.src = brandbookPageUrl(originalPage);
      brandbookPage.alt = `Página ${visiblePageIndex} del brandbook EasyFund`;
    }
    if (brandbookCounter) {
      brandbookCounter.textContent = `Página ${visiblePageIndex} de ${brandbookTotalPages}`;
    }
    if (brandbookProgress) {
      brandbookProgress.style.width = `${(visiblePageIndex / brandbookTotalPages) * 100}%`;
    }
    if (brandbookPrev) brandbookPrev.disabled = brandbookCurrentPage === 0;
    if (brandbookNext) brandbookNext.disabled = brandbookCurrentPage === brandbookTotalPages - 1;
    if (brandbookShell) brandbookShell.classList.remove('is-turning');
  }, 120);
}

brandbookOpen?.addEventListener('click', () => {
  if (!brandbookModal) return;
  brandbookModal.hidden = false;
  updateBrandbook(brandbookCurrentPage);
});

brandbookClose?.addEventListener('click', () => {
  if (brandbookModal) brandbookModal.hidden = true;
});

brandbookModal?.addEventListener('click', (event) => {
  if (event.target === brandbookModal) brandbookModal.hidden = true;
});

brandbookPrev?.addEventListener('click', () => updateBrandbook(brandbookCurrentPage - 1));
brandbookNext?.addEventListener('click', () => updateBrandbook(brandbookCurrentPage + 1));

document.addEventListener('keydown', (event) => {
  if (!brandbookModal || brandbookModal.hidden) return;
  if (event.key === 'Escape') brandbookModal.hidden = true;
  if (event.key === 'ArrowLeft') updateBrandbook(brandbookCurrentPage - 1);
  if (event.key === 'ArrowRight') updateBrandbook(brandbookCurrentPage + 1);
});

const testimonialCarousel = document.querySelector('[data-testimonial-carousel]');
if (testimonialCarousel) {
  const track = testimonialCarousel.querySelector('[data-testimonial-track]');
  const prev = testimonialCarousel.querySelector('[data-testimonial-prev]');
  const next = testimonialCarousel.querySelector('[data-testimonial-next]');
  const dots = testimonialCarousel.querySelector('[data-testimonial-dots]');
  const cards = Array.from(testimonialCarousel.querySelectorAll('[data-testimonial-card]'));
  let testimonialIndex = 0;
  let activeFilter = 'all';

  /**
   * Devuelve los testimonios que no estan ocultos por el filtro activo.
   */
  function visibleTestimonials() {
    return cards.filter((card) => !card.classList.contains('is-hidden'));
  }

  /**
   * Cierra el detalle expandido de todos los testimonios.
   */
  function closeTestimonials() {
    cards.forEach((card) => {
      card.classList.remove('is-active');
      card.querySelector('.testimonial-button')?.setAttribute('aria-expanded', 'false');
    });
  }

  /**
   * Renderiza los puntos de navegacion del carrusel de testimonios.
   */
  function renderTestimonialDots(visibleCards) {
    if (!dots) return;
    dots.innerHTML = visibleCards.map((_, index) => (
      `<button type="button" class="${index === testimonialIndex ? 'active' : ''}" data-testimonial-dot="${index}" aria-label="Ver testimonio ${index + 1}"></button>`
    )).join('');
  }

  /**
   * Recalcula el desplazamiento del carrusel segun el ancho disponible.
   */
  function updateTestimonialCarousel() {
    const visibleCards = visibleTestimonials();
    const viewport = testimonialCarousel.querySelector('.testimonial-viewport');
    const firstCard = visibleCards[0];
    const cardWidth = firstCard?.getBoundingClientRect().width || 1;
    const viewportWidth = viewport?.getBoundingClientRect().width || cardWidth;
    const visibleSlots = Math.max(1, Math.floor((viewportWidth + 18) / (cardWidth + 18)));
    const maxIndex = Math.max(0, visibleCards.length - visibleSlots);
    testimonialIndex = Math.max(0, Math.min(testimonialIndex, maxIndex));
    const target = visibleCards[testimonialIndex];
    const baseOffset = firstCard?.offsetLeft || 0;
    if (track) {
      track.style.transform = target ? `translateX(${-(target.offsetLeft - baseOffset)}px)` : 'translateX(0)';
    }
    if (prev) prev.disabled = testimonialIndex === 0;
    if (next) next.disabled = testimonialIndex >= maxIndex;
    renderTestimonialDots(Array.from({ length: maxIndex + 1 }));
  }

  /**
   * Filtra testimonios por calificacion y reinicia el carrusel.
   */
  function applyTestimonialFilter(filter) {
    activeFilter = filter;
    cards.forEach((card) => {
      const rating = Number(card.dataset.rating || 0);
      const show = filter === 'all' || (filter === '5' && rating === 5) || (filter === '4' && rating >= 4 && rating < 5);
      card.classList.toggle('is-hidden', !show);
    });
    closeTestimonials();
    testimonialIndex = 0;
    updateTestimonialCarousel();
  }

  cards.forEach((card) => {
    const button = card.querySelector('.testimonial-button');
    button?.addEventListener('click', () => {
      const isActive = card.classList.contains('is-active');
      closeTestimonials();
      if (!isActive) {
        card.classList.add('is-active');
        button.setAttribute('aria-expanded', 'true');
      }
    });
  });

  prev?.addEventListener('click', () => {
    testimonialIndex -= 1;
    closeTestimonials();
    updateTestimonialCarousel();
  });

  next?.addEventListener('click', () => {
    testimonialIndex += 1;
    closeTestimonials();
    updateTestimonialCarousel();
  });

  dots?.addEventListener('click', (event) => {
    const dot = event.target.closest('[data-testimonial-dot]');
    if (!dot) return;
    testimonialIndex = Number(dot.dataset.testimonialDot);
    closeTestimonials();
    updateTestimonialCarousel();
  });

  document.querySelectorAll('[data-testimonial-filter]').forEach((filterButton) => {
    filterButton.addEventListener('click', () => {
      document.querySelectorAll('[data-testimonial-filter]').forEach((button) => button.classList.remove('active'));
      filterButton.classList.add('active');
      applyTestimonialFilter(filterButton.dataset.testimonialFilter || 'all');
    });
  });

  window.addEventListener('resize', () => updateTestimonialCarousel());
  applyTestimonialFilter(activeFilter);
}

updateQuote();
