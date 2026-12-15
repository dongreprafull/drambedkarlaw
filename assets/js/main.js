// Back to top button
const backToTop = document.querySelector('.back-to-top');
if (backToTop) {
  window.addEventListener('scroll', () => {
    backToTop.classList.toggle('show', window.scrollY > 400);
  });
  backToTop.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// Duplicate notice marquee items so the CSS scroll loop is seamless
document.querySelectorAll('.notice-marquee ul').forEach((ul) => {
  const items = Array.from(ul.children);
  items.forEach((li) => ul.appendChild(li.cloneNode(true)));
});
