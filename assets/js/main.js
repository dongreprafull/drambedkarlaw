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

// Multi-level dropdown submenus: click/tap to open on touch & collapsed-menu view
document.querySelectorAll('.dropdown-submenu > a.dropdown-item').forEach((link) => {
  link.addEventListener('click', function (e) {
    const submenu = this.nextElementSibling;
    if (!submenu || !submenu.classList.contains('dropdown-menu')) return;
    // Only intercept on small screens or when the submenu isn't shown via hover
    if (window.innerWidth < 992 || !submenu.classList.contains('show')) {
      e.preventDefault();
      e.stopPropagation();
      document.querySelectorAll('.dropdown-submenu > .dropdown-menu.show').forEach((m) => {
        if (m !== submenu) m.classList.remove('show');
      });
      submenu.classList.toggle('show');
    }
  });
});

// Close open submenus when the parent dropdown closes
document.querySelectorAll('.navbar .dropdown').forEach((dd) => {
  dd.addEventListener('hidden.bs.dropdown', () => {
    dd.querySelectorAll('.dropdown-submenu > .dropdown-menu.show').forEach((m) => m.classList.remove('show'));
  });
});
