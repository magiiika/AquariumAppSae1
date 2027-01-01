function openSettingsModal() {
  document.getElementById('settingsModal').classList.add('open');
}
function closeSettingsModal() {
  document.getElementById('settingsModal').classList.remove('open');
}
function toggleDarkMode() {
  document.body.classList.toggle('dark-mode');
  const sw = document.getElementById('darkModeSwitch');
  const isDark = document.body.classList.contains('dark-mode');
  if (sw) sw.classList.toggle('on', isDark);
  localStorage.setItem('aquaDarkMode', isDark ? '1' : '0');
}

window.addEventListener('DOMContentLoaded', () => {
  // Restore dark mode
  if (localStorage.getItem('aquaDarkMode') === '1') {
    document.body.classList.add('dark-mode');
    const sw = document.getElementById('darkModeSwitch');
    if (sw) sw.classList.add('on');
  }

  // Date in top bar
  const now = new Date();
  const dd = String(now.getDate()).padStart(2, '0');
  const mm = String(now.getMonth() + 1).padStart(2, '0');
  const yy = String(now.getFullYear()).slice(-2);
  const dateEl = document.getElementById('currentDate');
  if (dateEl) dateEl.textContent = `Date : ${dd}/${mm}/${yy}`;

  const dateJour = document.getElementById('insertionDate');
  if (dateJour) dateJour.textContent = `${dd}/${mm}/${yy}`;
});

// Lina
