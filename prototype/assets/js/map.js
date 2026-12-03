// Leaflet map setup for the library homepage
document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('map');
    if (!mapElement || typeof L === 'undefined') {
        return;
    }

    const libraryCoords = [37.969077, 23.773512];
    const map = L.map('map').setView(libraryCoords, 16);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    L.marker(libraryCoords)
        .addTo(map)
        .bindPopup('<strong>Δημοτική Βιβλιοθήκη</strong><br>Τηλ: +30 210 727 7687')
        .openPopup();
});
