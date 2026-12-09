<?php
include("configASL.php");
if (isset($_SESSION['aid'])) {
    header("Location: home.php");
    exit;
}
$failed = false;
if (!empty($_POST)) {
    $aid  = trim($_POST['aid'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $rows = db_rows(db($al, "select aid, password from admin where aid=?", "s", $aid));
    if (count($rows) == 1 && verify_password($pass, $rows[0]['password'])) {
        // Upgrade old SHA-1 hashes to a modern hash
        if (is_legacy_hash($rows[0]['password'])) {
            db($al, "update admin set password=? where aid=?", "ss", password_hash($pass, PASSWORD_DEFAULT), $rows[0]['aid']);
        }
        session_regenerate_id(true);
        $_SESSION['aid'] = $rows[0]['aid'];
        header("Location: home.php");
        exit;
    }
    $failed = true;
}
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
  <a href="feedback.php">Student Feedback</a>
  <a href="index.php">Admin Login</a>
</div>

<?php if ($failed) { ?>
<script type="text/javascript">
alert("Incorrect Admin ID or Password");
</script>
<?php } ?>

<div id="content-row">

  <div class="panel">
    <span class="SubHead">Admin Login</span>
    <br><br>
    <form method="post" action="">
    <div id="table">
      <div class="tr">
        <div class="td"><label>Admin ID : </label></div>
        <div class="td"><input type="text" name="aid" size="25" required /></div>
      </div>
      <div class="tr">
        <div class="td"><label>Password : </label></div>
        <div class="td"><input type="password" name="pass" size="25" required /></div>
      </div>
    </div>
    <div class="tdd">
      <input type="submit" value="Login" />
    </div>
    </form>
  </div>

  <div class="panel" style="text-align:center;">
    <span class="SubHead">Student Feedback</span>
    <br><br>
    <p style="color:#64748b; font-size:14px; margin-bottom:24px;">Submit your feedback for your teachers here.</p>
    <a href="feedback.php" class="button">Go to Feedback</a>
  </div>

</div>

</body>
</html>
