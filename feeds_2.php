<?php
include("configASL.php");
require_admin();

if (empty($_POST['faculty_id']) || empty($_POST['subject'])) {
    header("Location: feeds.php");
    exit;
}
$faculty_id = $_POST['faculty_id'];
$subject    = $_POST['subject'];

$fac = get_faculty($al, $faculty_id);
$facName = $fac ? $fac['name'] : 'Unknown';

// Add up the ratings for each question
$sum = array_fill(1, 10, 0);
$s = 0;
$feeds = db_rows(db($al, "select * from feeds where faculty_id=? and subject=?", "ss", $faculty_id, $subject));
foreach ($feeds as $z) {
    for ($i = 1; $i <= 10; $i++) {
        $sum[$i] += (int)$z['q' . $i];
    }
    $s++;
}
$total = array_sum($sum);

$comments = db_rows(db($al, "select comment from comments where faculty_id=? order by id desc", "s", $faculty_id));

$labels = [
    1  => 'Description of course objectives &amp; assignments',
    2  => 'Communication of ideas &amp; information',
    3  => 'Expression of expectations for performance',
    4  => 'Availability to assist students in or out of class',
    5  => 'Respect or concern for students',
    6  => 'Stimulation of interest in course',
    7  => 'Facilitation of learning',
    8  => 'Enthusiasm for the subject',
    9  => 'Encourage students to think independently, creatively &amp; critically',
    10 => 'Overall rating',
];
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

<div id="content" align="center" style="width:600px;">
<br>
<br>
<span class="SubHead">Student Feedback</span>
<br>
<br>

<table border="0" cellpadding="4" cellspacing="4">
<tr><td style="font-weight:bold;">Faculty Name : </td><td><?php echo h($facName); ?></td></tr>
<tr><td style="font-weight:bold;">Subject : </td><td><?php echo h($subject); ?></td></tr>
<?php foreach ($labels as $n => $label) { ?>
<tr><td style="font-weight:bold;"><?php echo $n; ?>. <?php echo $label; ?> : </td><td><?php echo $sum[$n]; ?></td></tr>
<?php } ?>
<tr><td style="font-weight:bold;">Total Students :</td><td><?php echo $s; ?></td></tr>
<tr><td style="font-weight:bold;">Total :</td><td><?php echo $total; ?></td></tr>
<tr><td style="font-weight:bold;" colspan="2" align="center">Comments</td></tr>
	<tr><td colspan="2">
    	<?php foreach ($comments as $pr) { echo "~" . h($pr['comment']) . "~ "; } ?>
    </td>
    </tr>
</table>
<br>
<br>
<input type="button" onClick="window.print();" value="PRINT">&nbsp;<input type="button" onClick="window.location='feeds.php'" value="BACK">
<br>
<br>

</div>
</body>
</html>
