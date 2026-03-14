<!DOCTYPE html>
<html>
<head>

<title>PU Navigation Signup</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* PAGE LAYOUT */

.signup-container{
display:flex;
height:100vh;
}

/* LEFT SIDE FORM */

.signup-left{
width:35%;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#1e293b,#0f172a);
}

/* SIGNUP CARD */

.signup-card{
width:320px;
background:#111827;
padding:35px;
border-radius:12px;
box-shadow:0 15px 40px rgba(0,0,0,0.5);
}

.signup-card h2{
color:white;
margin-bottom:25px;
}

/* INPUT */

.signup-card input{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:8px;
border:none;
background:#374151;
color:white;
font-size:14px;
}

.signup-card input::placeholder{
color:#9ca3af;
}

/* BUTTON */

.signup-btn{
width:100%;
padding:12px;
background:#10b981;
border:none;
border-radius:8px;
color:white;
font-size:15px;
cursor:pointer;
margin-top:10px;
}

.signup-btn:hover{
background:#059669;
}

/* LOGIN LINK */

.login-link{
margin-top:15px;
text-align:center;
color:#9ca3af;
font-size:14px;
}

.login-link a{
color:#3b82f6;
text-decoration:none;
}

/* RIGHT SIDE IMAGE */

.signup-right{
width:65%;
background:url("https://i.pinimg.com/736x/9e/16/02/9e1602cf9640059bb028b0c431c54456.jpg") center/cover no-repeat;
position:relative;
display:flex;
align-items:flex-end;
}

/* OVERLAY */

.signup-right::before{
content:"";
position:absolute;
width:100%;
height:100%;
background:linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0.2));
}

/* TEXT ON IMAGE */

.right-content{
position:relative;
color:white;
padding:50px;
max-width:500px;
}

.right-content h1{
font-size:40px;
margin-bottom:10px;
}

.right-content p{
font-size:18px;
line-height:1.5;
color:#e5e7eb;
}

</style>

</head>

<body>

<div class="signup-container">

<!-- LEFT SIDE FORM -->

<div class="signup-left">

<div class="signup-card">

<h2>Create Account</h2>

<form action="signup_process.php" method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button class="signup-btn">Sign Up</button>

</form>

<div class="login-link">

Already have an account?  
<a href="login.php">Login</a>

</div>

</div>

</div>


<!-- RIGHT SIDE IMAGE -->

<div class="signup-right">

<div class="right-content">

<h1>Join the Campus Navigator</h1>

<p>
Create your account to start exploring Panjab University.
Discover buildings, departments, and campus locations easily.
</p>

</div>

</div>

</div>

</body>
</html>