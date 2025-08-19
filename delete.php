<?php
require 'db.php';
$id = $_GET['id'];
$res = $conn->query("SELECT file FROM media WHERE id=$id");
if ($res->num_rows) {
    $file = $res->fetch_assoc()['file'];
    if (file_exists($file)) unlink($file);
}
$conn->query("DELETE FROM media WHERE id=$id");
header("Location: index.php?msg=deleted");
exit();
?>
