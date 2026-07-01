<?php
session_start();

if(!isset($_SESSION['username'])){
header("Location: login.html");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<style>

body{
margin:0;
padding:0;
font-family:Arial;
background:#f4f6f8;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.profile-box{
width:520px;          /* increased width */
background:white;
padding:60px;         /* more space inside */
border-radius:18px;
box-shadow:0 8px 20px rgba(0,0,0,0.15);
text-align:center;
}

.profile-box h2{
margin-bottom:40px;
color:#088178;
font-size:36px;
}

.profile-info{
font-size:24px;
margin:22px 0;
font-weight:bold;
}

.logout-btn{
background:#088178;
color:white;
border:none;
padding:14px 35px;
border-radius:8px;
cursor:pointer;
font-size:18px;
margin-top:30px;
}

.logout-btn:hover{
background:#066a65;
}

</style>

</head>

<body>

<div class="profile-box">

<h2>My Profile</h2>

<div class="profile-info">
Username :- <?php echo $_SESSION['username']; ?>
</div>

<div class="profile-info">
Email :- <?php echo $_SESSION['email']; ?>
</div>

<a href="logout.php">
<button class="logout-btn">Logout</button>
</a>

</div>

</body>
</html>