<!DOCTYPE html>
<html>
<head>

<title>PU Navigation Login</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* PAGE LAYOUT */

.login-container{
display:flex;
height:100vh;
}

/* LEFT SIDE IMAGE */

.login-left{
width:65%;
background:url("https://i.pinimg.com/736x/9e/16/02/9e1602cf9640059bb028b0c431c54456.jpg") center/cover no-repeat;
position:relative;
display:flex;
align-items:flex-end;
}

/* IMAGE OVERLAY */

.login-left::before{
content:"";
position:absolute;
width:100%;
height:100%;
background:linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0.2));
}

/* TEXT ON IMAGE */

.left-content{
position:relative;
color:white;
padding:50px;
max-width:500px;
}

.left-content h1{
font-size:40px;
margin-bottom:10px;
}

.left-content p{
font-size:18px;
line-height:1.5;
color:#e5e7eb;
}

/* RIGHT SIDE LOGIN */

.login-right{
width:35%;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#1e293b,#0f172a);
}

/* LOGIN CARD */

.login-card{
width:320px;
background:#111827;
padding:35px;
border-radius:12px;
box-shadow:0 15px 40px rgba(0,0,0,0.5);
}

.login-card h2{
color:white;
margin-bottom:25px;
}

/* INPUT */

.login-card input{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:8px;
border:none;
background:#374151;
color:white;
font-size:14px;
}

.login-card input::placeholder{
color:#9ca3af;
}

/* BUTTON */

.login-btn{
width:100%;
padding:12px;
background:#2563eb;
border:none;
border-radius:8px;
color:white;
font-size:15px;
cursor:pointer;
margin-top:10px;
}

.login-btn:hover{
background:#1d4ed8;
}

/* SIGNUP LINK */

.signup-link{
margin-top:15px;
text-align:center;
color:#9ca3af;
font-size:14px;
}

.signup-link a{
color:#3b82f6;
text-decoration:none;
}

</style>

</head>

<body>

<div class="login-container">

<!-- LEFT SIDE -->

<div class="login-left">

<div class="left-content">

<<h1>Welcome Back</h1>

<p>
Access the Panjab University Navigation System and quickly find
campus buildings, departments, and important locations.
</p>

</div>

</div>


<!-- RIGHT SIDE -->

<div class="login-right">

<div class="login-card">

<h2>Login</h2>

<form action="login_process.php" method="POST">

<input type="text" name="email" placeholder="Email or Username" required>

<input type="password" name="password" placeholder="Password" required>

<button class="login-btn">Login</button>

</form>

<div class="signup-link">

Don't have an account?  
<a href="signup.php">Create account</a>

</div>

</div>

</div>

</div>

</body>
</html>