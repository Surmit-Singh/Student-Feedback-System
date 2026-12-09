<?php
include "configASL.php";
if (isset($_POST['roll'])) {
    $roll = valid_roll($_POST['roll']);
    if ($roll === false) {
        header("Location: feedback.php");
        exit;
    }
    $_SESSION['roll'] = $roll;
}
if (empty($_SESSION['roll'])) {
    header("Location: feedback.php");
    exit;
}
$faculty = db_rows(db($al, "select faculty_id,name from faculty order by name"));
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
<span class="SubHead">Step II</span>
<form method="post" action="feedback_step_3.php">
<div id="table">
    <div class="tr">
		<div class="td">
        	<label>Roll No : </label>
        </div>
        <div class="td">
			<input type="text" disabled size="5" value="<?php echo h($_SESSION['roll']); ?>" />
        </div>
    </div>
    <div class="tr">
        <div class="td">
        	<label>Faculty : </label>
        </div>
        <div class="td">
			<select name="faculty_id" required>
            <option value="" disabled selected> - - Select Faculty - -</option>
            <?php foreach ($faculty as $y) { ?>
             <option value="<?php echo h($y['faculty_id']); ?>"><?php echo h($y['name']); ?></option>
             <?php } ?>
            </select>
        </div>
    </div>
</div>

        <div class="tdd">
        	<input type="button" onClick="window.location='feedback.php'" value="BACK">&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" onClick="window.location='exit.php'" value="EXIT">&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" value="NEXT" />
        </div>

    <br>
</div>
</form>
<br>

</body>
</html>
