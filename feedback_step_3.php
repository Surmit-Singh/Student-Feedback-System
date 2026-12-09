<?php
include "configASL.php";
if (isset($_POST['roll'])) {
    $r = valid_roll($_POST['roll']);
    if ($r !== false) $_SESSION['roll'] = $r;
}
if (isset($_POST['faculty_id'])) {
    $_SESSION['faculty_id'] = (string)$_POST['faculty_id'];
}
if (empty($_SESSION['roll'])) {
    header("Location: feedback.php");
    exit;
}
$fac = empty($_SESSION['faculty_id']) ? null : get_faculty($al, $_SESSION['faculty_id']);
if (!$fac) {
    unset($_SESSION['faculty_id']);
    header("Location: feedback_step_2.php");
    exit;
}
$_SESSION['name'] = $fac['name'];
$subjects = array_unique([$fac['s1'], $fac['s2']]);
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

<div id="content" align="center">
<br>
<br>
<span class="SubHead">Step III</span>
<form method="post" action="feedback_step_4.php">
<div id="table">
    <div class="tr">
		<div class="td">
        	<label>Roll No : </label>
        </div>
        <div class="td">
			<input type="text" disabled size="5" value="<?php echo h($_SESSION['roll']); ?>" />
            <input type="hidden" value="<?php echo h($_SESSION['roll']); ?>" name="roll" />
        </div>
    </div>
    <div class="tr">
        <div class="td">
        	<label>Faculty : </label>
        </div>
        <div class="td">
			<input type="text" disabled size="25" value="<?php echo h($fac['name']); ?>" />
            <input type="hidden" value="<?php echo h($fac['faculty_id']); ?>" name="faculty_id" />
        </div>
    </div>
    <div class="tr">
        <div class="td">
        	<label>Subject : </label>
        </div>
        <div class="td">
			<select name="subject" required>
            <option value="" disabled selected> - - Select Subject - -</option>
            <?php foreach ($subjects as $sj) { ?>
             <option value="<?php echo h($sj); ?>"><?php echo h($sj); ?></option>
             <?php } ?>
            </select>
        </div>
    </div>
</div>

        <div class="tdd">
        	<input type="button" onClick="window.location='feedback_step_2.php'" value="BACK">&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" value="NEXT" />
        </div>

    <br>
</div>
</form>
<br>

</body>
</html>
