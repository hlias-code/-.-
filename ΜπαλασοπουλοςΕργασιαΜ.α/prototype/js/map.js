var lat = 38.2466;
var lng = 21.7346;

var map = L.map("map").setView([lat, lng], 15);

L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap contributors"
}).addTo(map);

L.marker([lat, lng]).addTo(map)
    .bindPopup("Δημοτική Βιβλιοθήκη<br>Πλατεία Γεωργίου 1")
    .openPopup();
