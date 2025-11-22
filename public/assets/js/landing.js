// ========================================
// SPLASH SCREEN
// ========================================
window.addEventListener('load', () => {
  setTimeout(() => {
    document.getElementById('splash').style.display = 'none';
    document.getElementById('contenido').classList.remove('oculto');
  }, 2500);
});

// ========================================
// MODO OSCURO / CLARO
// ========================================
const modoToggle = document.getElementById('modoToggle');
const iconoModo = document.querySelector('.icono-modo');

// Cargar preferencia guardada
const temaGuardado = localStorage.getItem('tema') || 'light';
document.documentElement.setAttribute('data-theme', temaGuardado);
actualizarIcono(temaGuardado);

modoToggle.addEventListener('click', () => {
  const temaActual = document.documentElement.getAttribute('data-theme');
  const nuevoTema = temaActual === 'light' ? 'dark' : 'light';
  
  document.documentElement.setAttribute('data-theme', nuevoTema);
  localStorage.setItem('tema', nuevoTema);
  actualizarIcono(nuevoTema);
  
  // Animación del botón
  modoToggle.style.transform = 'rotate(360deg) scale(1.2)';
  setTimeout(() => {
    modoToggle.style.transform = 'rotate(0) scale(1)';
  }, 300);
});

function actualizarIcono(tema) {
  iconoModo.textContent = tema === 'light' ? '🌙' : '☀️';
}

// ========================================
// SCROLL SUAVE
// ========================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

// ========================================
// ANIMACIONES AL SCROLL
// ========================================
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

// Observar elementos para animación
const animatedElements = document.querySelectorAll(
  '.beneficio-card, .modulo-card, .acerca-grid'
);

animatedElements.forEach(el => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(30px)';
  el.style.transition = 'all 0.6s ease-out';
  observer.observe(el);
});

// ========================================
// HEADER AL SCROLL
// ========================================
let lastScroll = 0;
const header = document.querySelector('.header');

window.addEventListener('scroll', () => {
  const currentScroll = window.pageYOffset;
  
  if (currentScroll > 100) {
    header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
  } else {
    header.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
  }
  
  lastScroll = currentScroll;
});

// ========================================
// ANIMACIÓN DE CONTADORES (STATS)
// ========================================
function animateCounter(element, target, duration = 2000) {
  const start = 0;
  const increment = target / (duration / 16);
  let current = start;
  
  const timer = setInterval(() => {
    current += increment;
    if (current >= target) {
      current = target;
      clearInterval(timer);
    }
    
    const displayValue = element.textContent.includes('%') 
      ? `${Math.round(current)}%` 
      : Math.round(current);
    
    element.textContent = displayValue;
  }, 16);
}

// Observar stats y animar cuando sean visibles
const statsObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const statNumbers = entry.target.querySelectorAll('.stat-number');
      statNumbers.forEach(stat => {
        const text = stat.textContent;
        if (text.includes('%')) {
          animateCounter(stat, parseFloat(text));
        } else if (text.includes('+')) {
          stat.textContent = text; // Mantener el formato original
        }
      });
      statsObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

const statsSection = document.querySelector('.hero-stats');
if (statsSection) {
  statsObserver.observe(statsSection);
}

// ========================================
// EFECTO PARALLAX EN HERO
// ========================================
window.addEventListener('scroll', () => {
  const scrolled = window.pageYOffset;
  const hero = document.querySelector('.hero-content');
  
  if (hero && scrolled < 800) {
    hero.style.transform = `translateY(${scrolled * 0.3}px)`;
    hero.style.opacity = 1 - (scrolled / 800);
  }
});

// ========================================
// CONSOLE LOG PERSONALIZADO
// ========================================
console.log('%c🚀 Sistema DMC v1.0.0', 
  'color: #0d47a1; font-size: 20px; font-weight: bold;'
);
console.log('%cDesarrollado con ❤️', 
  'color: #009688; font-size: 14px;'
);









