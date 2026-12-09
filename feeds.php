<?php
include("configASL.php");
require_admin();
$faculty = db_rows(db($al, "select faculty_id,name,s1,s2 from faculty order by name"));
$subjects = [];
foreach ($faculty as $f) {
    $subjects[] = $f['s1'];
    $subjects[] = $f['s2'];
}
$subjects = array_unique($subjects);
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
<span class="SubHead">Student Feedback</span>
<br>
<br>

<form method="post" action="feeds_2.php">
<div id="table">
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
        	<input type="button" onClick="window.location='home.php'" value="BACK">&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" value="NEXT" />
        </div>

    <br>
</form>

</div>
</body>
</html>
