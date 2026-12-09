<?php
include "configASL.php";

if (empty($_POST)) {
    header("Location: feedback.php");
    exit;
}

$roll    = valid_roll($_POST['roll'] ?? '');
$fid     = (string)($_POST['faculty_id'] ?? '');
$subject = (string)($_POST['subject'] ?? '');
$fac     = get_faculty($al, $fid);

if ($roll === false || !$fac || !in_array($subject, [$fac['s1'], $fac['s2']], true)) {
    header("Location: feedback_step_2.php");
    exit;
}

// Every rating must be a whole number from 1 to 5
$q = [];
$total = 0;
for ($i = 1; $i <= 10; $i++) {
    $v = filter_var($_POST['q' . $i] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
    if ($v === false) {
        header("Location: feedback_step_4.php");
        exit;
    }
    $q[$i] = $v;
    $total += $v;
}
$per = round(($total / 50) * 100, 2);

$msg  = '';
$next = 'feedback_step_2.php';

$dup = db_rows(db($al, "select id from feeds where roll=? and faculty_id=? and subject=?", "sss", (string)$roll, $fid, $subject));
if ($dup) {
    $msg  = 'Feedback already submitted';
    $next = 'feedback_step_3.php';
} else {
    $sql = "insert into feeds(faculty_id,roll,name,subject,q1,q2,q3,q4,q5,q6,q7,q8,q9,q10,total,percent) values("
         . str_repeat('?,', 15) . "?)";
    $params = array_merge(
        [$fid, (string)$roll, $fac['name'], $subject],
        array_map('strval', array_values($q)),
        [(string)$total, (string)$per]
    );
    $ok = db($al, $sql, str_repeat('s', 16), ...$params);

    $comment = trim($_POST['comment'] ?? '');
    if ($ok && $comment !== '') {
        db($al, "insert into comments(faculty_id,comment) values(?,?)", "ss", $fid, mb_substr($comment, 0, 255));
    }
    $msg = $ok ? 'Feedback successfully submitted' : 'Could not save feedback, please try again';
    if (!$ok) $next = 'feedback_step_4.php';
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Student Feedback System</title></head>
<body>
<script type="text/javascript">
alert(<?php echo json_encode($msg); ?>);
window.location = <?php echo json_encode($next); ?>;
</script>
</body>
</html>
