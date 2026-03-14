<!DOCTYPE html>
<html>
<head>

<title>About Project</title>
<link rel="stylesheet" href="style.css">

<style>

/* PAGE */

.about-page{
padding:60px 40px;
background:linear-gradient(135deg,#eef2ff,#f1f5f9);
min-height:100vh;
font-family:'Poppins',sans-serif;
}

/* HEADER */

.about-header{
text-align:center;
margin-bottom:50px;
}

.about-header h1{
font-size:36px;
color:#111827;
margin-bottom:10px;
}

.about-header p{
color:#6b7280;
font-size:16px;
}

/* ABOUT CARD */

.about-card{
max-width:900px;
margin:auto;
background:white;
padding:40px;
border-radius:14px;
box-shadow:0 10px 30px rgba(0,0,0,0.12);
line-height:1.7;
}

.about-card h2{
margin-bottom:15px;
color:#1f2937;
}

.about-card p{
margin-bottom:20px;
color:#4b5563;
}

/* TEAM SECTION */

.team-section{
margin-top:40px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
}

.team-card{
background:#f9fafb;
padding:25px;
border-radius:10px;
text-align:center;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
transition:0.3s;
}

.team-card:hover{
transform:translateY(-6px);
}

.team-avatar{
width:70px;
height:70px;
background:#3A6EA5;
color:white;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
font-size:26px;
font-weight:bold;
margin:auto;
margin-bottom:15px;
}

.team-card h3{
margin-bottom:5px;
}

.team-card p{
font-size:14px;
color:#6b7280;
}

/* HOME BUTTON */

.about-home{
display:inline-block;
margin-top:30px;
text-decoration:none;
background:#10B981;
color:white;
padding:10px 18px;
border-radius:8px;
box-shadow:0 5px 15px rgba(16,185,129,0.4);
transition:0.3s;
}

.about-home:hover{
background:#059669;
}

</style>

</head>

<body class="about-page">

<div class="about-header">

<h1>About This Project</h1>

<p>Punjab University Navigation System</p>

</div>


<div class="about-card">

<h2>Project Overview</h2>

<p>
The Punjab University Navigation System is a web‑based application designed to help students and visitors easily explore the campus and locate important buildings such as departments, libraries, hostels, and administrative offices.
</p>

<p>
This system provides an interactive map interface, building directory, and search functionality to make campus navigation simple and efficient.
</p>


<h2>Project Features</h2>

<p>
• Interactive campus map 
• Building directory with images  
• Building search functionality  
• User login and profile system  
• Navigation between campus locations
</p>


<h2>Development Team</h2>

<div class="team-section">

<div class="team-card">

<div class="team-avatar">D</div>

<h3>Daljeet Singh</h3>

<p>Roll No: 8121</p>

<p>BCA 3rd Year</p>

</div>


<div class="team-card">

<div class="team-avatar">I</div>

<h3>Ibran Khan</h3>

<p>Roll No: 8029</p>

<p>BCA 3rd Year</p>

</div>

</div>


<center>
<a href="index.php" class="about-home">Back to Home</a>
</center>

</div>

</body>
</html>