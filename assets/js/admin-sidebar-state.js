/* Runs before the page paints: restores a collapsed sidebar without a flicker. */
try {
  if (localStorage.getItem('vehl_admin_sidebar') === 'collapsed') document.documentElement.classList.add('sb-collapsed');
} catch (e) {}
