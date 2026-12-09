<?php
include("configASL.php");
require_admin();
$aid = $_SESSION['aid'];
$rows = db_rows(db($al, "select password from admin where aid=?", "s", $aid));
if (!$rows) {
    header("Location: logout.php");
    exit;
}
$old = $rows[0]['password'];
$msg = '';

if (!empty($_POST)) {
    csrf_check();
    $p1 = $_POST['p1'] ?? '';
    $p2 = $_POST['p2'] ?? '';
    if (!verify_password($p1, $old)) {
        $msg = 'Incorrect old password';
    } elseif (strlen($p2) < 8) {
        $msg = 'New password must be at least 8 characters';
    } elseif (db($al, "update admin set password=? where aid=?", "ss", password_hash($p2, PASSWORD_DEFAULT), $aid)) {
        $msg = 'Successfully changed password';
    } else {
        $msg = 'Could not change password';
    }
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
<br>
<br>
<br>
<br>

<?php if ($msg !== '') { ?>
<script type="application/javascript">
alert(<?php echo json_encode($msg); ?>);
</script>
<?php } ?>

<div id="content" align="center">
<br>
<br>
<span class="SubHead">Change Password</span>
<br>
<br>
<form method="post" action="">
<input type="hidden" name="csrf" value="<?php echo h(csrf_token()); ?>" />
<div id="table">
	<div class="tr">
		<div class="td">
        	<label>Old Password : </label>
        </div>
        <div class="td">
			<input type="password" name="p1" size="25" required placeholder="Enter Old Password" />
        </div>
    </div>
    <div class="tr">
		<div class="td">
        	<label>New Password : </label>
        </div>
        <div class="td">
			<input type="password" name="p2" size="25" required minlength="8" placeholder="Enter New Password" />
        </div>
    </div>
</div>

        <div class="tdd">
        	<input type="submit" value="CHANGE PASSWORD" />
        </div>

<br>
<br>

<input type="button" onClick="window.location='home.php'" value="BACK">
<br>
<br>
</form>
</div>
</body>
</html>
