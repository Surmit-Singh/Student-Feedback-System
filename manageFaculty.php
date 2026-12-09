<?php
include("configASL.php");
require_admin();

$error = '';
if (!empty($_POST)) {
    csrf_check();
    $fc   = trim($_POST['fc'] ?? '');
    $sub  = trim($_POST['sub'] ?? '');
    $subb = trim($_POST['subb'] ?? '');
    if ($fc === '' || $sub === '' || $subb === '') {
        $error = 'Please fill in all fields';
    } elseif (db($al, "insert into faculty(faculty_id,name,s1,s2) values(?,?,?,?)", "ssss", uniqid(), $fc, $sub, $subb)) {
        header("Location: manageFaculty.php?added=1");
        exit;
    } else {
        $error = 'Could not add faculty';
    }
}
$faculty = db_rows(db($al, "select id,name,s1,s2 from faculty order by id"));
$notice = '';
if (isset($_GET['added']))   $notice = 'Successfully added';
if (isset($_GET['deleted'])) $notice = 'Successfully deleted';
if ($error !== '')           $notice = $error;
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

<?php if ($notice !== '') { ?>
<script type="application/javascript">
alert(<?php echo json_encode($notice); ?>);
</script>
<?php } ?>

<div id="content" align="center">
<br>
<br>
<span class="SubHead">Add Faculty</span>
<br>
<br>
<form method="post" action="">
<input type="hidden" name="csrf" value="<?php echo h(csrf_token()); ?>" />
<div id="table">
	<div class="tr">
		<div class="td">
        	<label>Faculty : </label>
        </div>
        <div class="td">
			<input type="text" name="fc" size="25" required placeholder="Enter Faculty Name" />
        </div>
    </div>
    <div class="tr">
		<div class="td">
        	<label>Subject I : </label>
        </div>
        <div class="td">
			<input type="text" name="sub" size="25" required placeholder="Enter Subject" />
        </div>
    </div>
    <div class="tr">
		<div class="td">
        	<label>Subject II : </label>
        </div>
        <div class="td">
			<input type="text" name="subb" size="25" required placeholder="Enter Subject" />
        </div>
    </div>
</div>

        <div class="tdd">
        	<input type="submit" value="ADD FACULTY" />
        </div>
</form>

<br>
<br>

    <span class="SubHead">Manage Faculty</span>
    <br>
<br>

	<table border="0" cellpadding="3" cellspacing="3">
    <tr style="font-weight:bold;">
    <td>Sr. No.</td>
    <td>Name</td>
    <td>Subject I</td>
    <td>Subject II</td>
    <td>Delete</td>
    </tr>
    <?php
	$sr = 1;
	foreach ($faculty as $j) {
		?>
        <tr>
        <td><?php echo $sr; $sr++; ?></td>
        <td><?php echo h($j['name']); ?></td>
        <td><?php echo h($j['s1']); ?></td>
        <td><?php echo h($j['s2']); ?></td>
        <td align="center">
          <form method="post" action="delete.php" onsubmit="return confirm('Are you sure?')" style="display:inline;">
            <input type="hidden" name="csrf" value="<?php echo h(csrf_token()); ?>" />
            <input type="hidden" name="id" value="<?php echo (int)$j['id']; ?>" />
            <button type="submit" class="delbtn">[x]</button>
          </form>
        </td>
        </tr>
     <?php } ?>
     </table>
     <br>

<input type="button" onClick="window.location='home.php'" value="BACK">
<br>
<br>
</div>
</body>
</html>
