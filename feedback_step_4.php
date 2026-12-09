<?php
include "configASL.php";

// Remember what the student picked in step III (validated below)
if (isset($_POST['roll'])) {
    $r = valid_roll($_POST['roll']);
    if ($r !== false) $_SESSION['roll'] = $r;
}
if (isset($_POST['faculty_id'])) $_SESSION['faculty_id'] = (string)$_POST['faculty_id'];
if (isset($_POST['subject']))    $_SESSION['subject']    = (string)$_POST['subject'];

$roll    = $_SESSION['roll'] ?? false;
$fid     = $_SESSION['faculty_id'] ?? '';
$subject = $_SESSION['subject'] ?? '';
$fac     = get_faculty($al, $fid);

if (!$roll || !$fac || !in_array($subject, [$fac['s1'], $fac['s2']], true)) {
    header("Location: feedback_step_2.php");
    exit;
}
$_SESSION['name'] = $fac['name'];

// Block repeat submissions: same roll + same faculty + same subject
$dup = db_rows(db($al, "select id from feeds where roll=? and faculty_id=? and subject=?", "sss", (string)$roll, $fid, $subject));
if ($dup) {
    ?>
    <script type="text/javascript">
	alert('Feedback already submitted');
	window.location='feedback_step_3.php';
	</script>
    <?php
    exit;
}

// Fetch questions
$qrows = db_rows(db($al, "select * from questions where id = 1"));
$q = $qrows ? $qrows[0] : [];
$parameters = array("Poor", "Fair", "Good", "Very Good", "Excellent");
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
<span class="SubHead">Step IV</span>
<form method="post" action="feedback_step_5.php">
<div id="table">
    <div class="tr">
		<div class="td">
        	<label>Roll No : </label>
        </div>
        <div class="td">
			<input type="text" disabled size="5" value="<?php echo h($roll); ?>" />
            <input type="hidden" value="<?php echo h($roll); ?>" name="roll" />
        </div>
    </div>
    <div class="tr">
        <div class="td">
        	<label>Faculty : </label>
        </div>
        <div class="td">
			<input type="text" disabled size="25" value="<?php echo h($fac['name']); ?>" />
            <input type="hidden" value="<?php echo h($fid); ?>" name="faculty_id" />
        </div>
    </div>
    <div class="tr">
        <div class="td">
        	<label>Subject : </label>
        </div>
        <div class="td">
			<input type="text" disabled size="25" value="<?php echo h($subject); ?>" />
            <input type="hidden" value="<?php echo h($subject); ?>" name="subject" />
        </div>
    </div>
</div>
<hr style="width:100%;">

	<?php for ($i = 1; $i <= 10; $i++) { ?>
            <div class="tddd">
				<span class="text"><?php echo $i; ?>. <?php echo $q['q' . $i] ?? ''; ?> : <br>
                <?php for ($j = 1; $j <= 5; $j++) { ?>
                        <input type="radio" required value="<?php echo $j; ?>" name="q<?php echo $i; ?>" /><?php echo $parameters[$j - 1]; ?>&nbsp;&nbsp;
                <?php } ?></span>
            </div>
            <hr style="width:100%;">
	<?php } ?>

            <div class="tddd">
                <textarea name="comment" cols="40" maxlength="255" placeholder="Enter Comments"></textarea>
            </div>
            <input type="button" onClick="window.location='feedback_step_3.php'" value="BACK">&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" value="SUBMIT" onClick="return confirm('Are you sure?')" />
            <br>
            <br>
    <br>
</div>
</form>
<br>

</body>
</html>
