<?php
$title="Delete Record";
require_once "./includes/header.php";
require_once "./db/conn.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$id=mysqli_real_escape_string($conn,$_POST["client_id"]);
$sql="DELETE FROM client_info WHERE client_id=$id";
if(mysqli_query($conn,$sql)) echo "<h2>Record deleted (if existed).</h2>";
else echo "Error: ".mysqli_error($conn);
}
?>
<div class="mt-4"><a href="viewrecords.php" class="btn btn-info">Back to Records</a></div>
<?php require_once "./includes/footer.php"; ?>