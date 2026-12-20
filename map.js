document.addEventListener('DOMContentLoaded', () => {
  const mapElement = document.getElementById('library-map');
  if (!mapElement || typeof L === 'undefined') return;
  // Ενδεικτικές συντεταγμένες κέντρου Αθήνας. Αντικαταστήστε τις με την πραγματική θέση.
  const libraryPosition = [37.9838, 23.7275];
  const map = L.map('library-map').setView(libraryPosition, 14);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    maxZoom: 19
  }).addTo(map);
  L.marker(libraryPosition).addTo(map).bindPopup('<strong>Δημοτική Βιβλιοθήκη</strong><br>Ενδεικτική τοποθεσία');
});
