document.addEventListener('DOMContentLoaded', () => {
  const cards = Array.from(document.querySelectorAll('.js-card'));
  cards.forEach((card) => {
    card.classList.add('opacity-0', 'translate-y-2');
  });

  requestAnimationFrame(() => {
    cards.forEach((card, index) => {
      card.style.transitionDelay = `${index * 70}ms`;
      card.classList.add('transition-all', 'duration-500', 'ease-out', 'opacity-100', 'translate-y-0');
      card.classList.remove('opacity-0', 'translate-y-2');
    });
  });

  const buttons = document.querySelectorAll('.btn');
  buttons.forEach((button) => {
    button.classList.add('transition-transform', 'duration-150');
    button.addEventListener('mousedown', () => button.classList.add('scale-95'));
    button.addEventListener('mouseup', () => button.classList.remove('scale-95'));
    button.addEventListener('mouseleave', () => button.classList.remove('scale-95'));
  });

  const toasts = document.querySelectorAll('[data-toast]');
  toasts.forEach((toast) => {
    setTimeout(() => {
      toast.classList.add('opacity-0', 'translate-y-1');
      setTimeout(() => toast.remove(), 400);
    }, 2800);
  });
});
