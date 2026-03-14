<!DOCTYPE html>
<html>
<head>

<title>Campus Buildings</title>

<link rel="stylesheet" href="style.css">

<style>

.buildings-page{
padding:50px;
background:linear-gradient(135deg,#eef2ff,#f1f5f9);
min-height:100vh;
font-family:'Poppins',sans-serif;
}

/* HEADER */

.building-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
}

.building-header h1{
font-size:32px;
color:#1f2937;
font-weight:600;
}

/* HOME BUTTON */

.back-btn{
text-decoration:none;
background:#3A6EA5;
color:white;
padding:10px 18px;
border-radius:8px;
font-size:14px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
transition:0.3s;
}

.back-btn:hover{
background:#274c77;
transform:translateY(-2px);
}

/* SEARCH BAR */

.search-box{
margin-bottom:35px;
}

.search-box input{
width:100%;
max-width:420px;
padding:12px 15px;
border-radius:8px;
border:1px solid #d1d5db;
font-size:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.05);
}

/* GRID */

.building-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
gap:30px;
}

/* CARD */

.building-card{
background:white;
border-radius:14px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,0.12);
transition:all 0.3s ease;
}

.building-card:hover{
transform:translateY(-8px);
box-shadow:0 18px 35px rgba(0,0,0,0.15);
}

/* IMAGE */

.building-card img{
width:100%;
height:200px;
object-fit:cover;
}

/* CARD CONTENT */

.card-content{
padding:20px;
}

.card-content h3{
font-size:20px;
margin-bottom:10px;
color:#111827;
}

.card-content p{
font-size:14px;
color:#6b7280;
margin-bottom:18px;
line-height:1.5;
}

/* BUTTON */

.map-btn{
display:inline-block;
text-decoration:none;
background:#10B981;
color:white;
padding:10px 16px;
border-radius:8px;
font-size:14px;
box-shadow:0 4px 12px rgba(16,185,129,0.4);
transition:0.3s;
}

.map-btn:hover{
background:#059669;
transform:translateY(-2px);
}
</style>

</head>

<body class="buildings-page">

<div class="building-header">

<h1>Campus Buildings</h1>

<a href="index.php" class="back-btn">Home</a>

</div>


<div class="search-box">

<input type="text" id="searchInput" placeholder="Search building..." onkeyup="searchBuilding()">

</div>


<div class="building-grid" id="buildingGrid">


<!-- CARD -->

<div class="building-card">

<img src="https://media.istockphoto.com/id/1696781145/photo/modern-building-in-the-city-with-blue-sky.jpg?s=612x612&w=0&k=20&c=POfayTyDe06tGX4CeJgS8-fb896MUC46dl3ZbHXBqN4=">

<div class="card-content">

<h3>Library</h3>

<p>Main campus library with study halls.</p>

<p class="location">Punjab University Campus</p>

<a href="map.php" class="map-btn">View on Map</a>

</div>

</div>


<!-- CARD -->

<div class="building-card">

<img src="https://media.istockphoto.com/id/1696781145/photo/modern-building-in-the-city-with-blue-sky.jpg?s=612x612&w=0&k=20&c=POfayTyDe06tGX4CeJgS8-fb896MUC46dl3ZbHXBqN4=">

<div class="card-content">

<h3>Computer Science Department</h3>

<p>Department of Computer Science & Applications.</p>

<p class="location">Punjab University Campus</p>

<a href="map.php" class="map-btn">View on Map</a>

</div>

</div>


<!-- CARD -->

<div class="building-card">

<img src="https://media.istockphoto.com/id/1696781145/photo/modern-building-in-the-city-with-blue-sky.jpg?s=612x612&w=0&k=20&c=POfayTyDe06tGX4CeJgS8-fb896MUC46dl3ZbHXBqN4=">

<div class="card-content">

<h3>Admin Block</h3>

<p>Main administrative building of the campus.</p>

<p class="location">Punjab University Campus</p>

<a href="map.php" class="map-btn">View on Map</a>

</div>

</div>


<!-- CARD -->

<div class="building-card">

<img src="https://media.istockphoto.com/id/1696781145/photo/modern-building-in-the-city-with-blue-sky.jpg?s=612x612&w=0&k=20&c=POfayTyDe06tGX4CeJgS8-fb896MUC46dl3ZbHXBqN4=">

<div class="card-content">

<h3>Canteen</h3>

<p>Food court and student cafeteria.</p>

<p class="location">Punjab University Campus</p>

<a href="map.php" class="map-btn">View on Map</a>

</div>

</div>


</div>



<script>

function searchBuilding(){

let input=document.getElementById("searchInput").value.toLowerCase();

let cards=document.querySelectorAll(".building-card");

cards.forEach(card=>{

let text=card.innerText.toLowerCase();

if(text.includes(input)){
card.style.display="block";
}else{
card.style.display="none";
}

});

}

</script>


</body>
</html>