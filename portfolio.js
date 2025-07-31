document.addEventListener('DOMContentLoaded', () => {
  const items = document.querySelectorAll('.portfolio-item');
  items.forEach((item, i) => {
    setTimeout(() => {
      item.style.transition = 'all 0.8s ease';
      item.style.opacity = 1;
      item.style.transform = 'translateY(0)';
    }, i * 150);
  });
});