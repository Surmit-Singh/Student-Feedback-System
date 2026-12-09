<?php
include("configASL.php");
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manageFaculty.php");
    exit;
}
csrf_check();
$id = (int)($_POST['id'] ?? 0);
db($al, "delete from faculty where id=?", "i", $id);
header("Location: manageFaculty.php?deleted=1");
exit;
?>
