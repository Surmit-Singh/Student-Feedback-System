<?php
include("configASL.php");
require_admin();
$rows = db_rows(db($al, "select name from admin where aid=?", "s", $_SESSION['aid']));
$name = $rows ? $rows[0]['name'] : 'Admin';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Student Feedback System</title>
<link href="style.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div id="topHeader">
	<br />
    <span class="tag">STUDENT FEEDBACK SYSTEM</span>
</div>

<div id="navbar">
  <a href="feeds.php">Feedback</a>
  <a href="manageFaculty.php">Manage Faculty</a>
  <a href="changePass.php">Change Password</a>
  <a href="logout.php">Logout</a>
</div>

<div id="hero">
  <div id="hero-text">
    <h1>Welcome to the Dashboard, <?php echo h($name); ?></h1>
    <p>where you can Manage faculty, view student feedback, and more from the navbar above.</p>
  </div>
</div>

</body>
</html>
