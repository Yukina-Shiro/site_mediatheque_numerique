document.addEventListener("DOMContentLoaded", () => {
  const container = document.getElementById('cardContainer');
  const leftBtn = document.querySelector('.scroll-btn.left');
  const rightBtn = document.querySelector('.scroll-btn.right');

  leftBtn.addEventListener('click', () => {
    container.scrollBy({ left: -400, behavior: 'smooth' });
  });

  rightBtn.addEventListener('click', () => {
    container.scrollBy({ left: 400, behavior: 'smooth' });
  });
});
