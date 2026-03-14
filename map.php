<!DOCTYPE html>
<html>
<head>

<title>Punjab University Navigation</title>

<meta charset="utf-8">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>

body{
margin:0;
font-family:Arial;
display:flex;
height:100vh;
}

/* SIDEBAR */

.sidebar{
width:260px;
background:#1f2937;
color:white;
padding:20px;
overflow-y:auto;
}

.sidebar h2{
margin-bottom:20px;
}

.building{
padding:10px;
margin-bottom:8px;
background:#374151;
border-radius:6px;
cursor:pointer;
}

.building:hover{
background:#4b5563;
}

/* MAP AREA */

.map-container{
flex:1;
position:relative;
}

#map{
height:100%;
width:100%;
}

/* SEARCH BAR */

.search-box{
position:absolute;
top:15px;
left:15px;
z-index:1000;
}

.search-box input{
padding:8px 12px;
border-radius:6px;
border:none;
width:220px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>Campus Buildings</h2>

<div class="building" onclick="goToLocation(30.7612,76.7664)">
Library
</div>

<div class="building" onclick="goToLocation(30.7605,76.7680)">
Computer Science Dept
</div>

<div class="building" onclick="goToLocation(30.7598,76.7651)">
Admin Block
</div>

</div>


<!-- MAP -->

<div class="map-container">

<div class="search-box">
<input type="text" placeholder="Search building...">
</div>

<div id="map"></div>

</div>



<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

/* MAP LAYERS */

var normal = L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png'
);

var satellite = L.tileLayer(
'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png'
);


/* MAP INIT */

var map = L.map('map',{
center:[30.7612,76.7664],
zoom:16,
layers:[normal]
});


/* TOGGLE */

var baseMaps={
"Normal":normal,
"Satellite":satellite
};

L.control.layers(baseMaps).addTo(map);


/* MARKERS */

var library=L.marker([30.7612,76.7664]).addTo(map)
.bindPopup("Punjab University Library");

var cs=L.marker([30.7605,76.7680]).addTo(map)
.bindPopup("Computer Science Department");


/* SIDEBAR NAVIGATION */

function goToLocation(lat,lon){

map.setView([lat,lon],18);

}

</script>

</body>
</html>