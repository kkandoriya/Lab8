<?php
$title="View Records";
require_once "./includes/header.php";
require_once "./db/conn.php";
echo "<h1>All Records</h1>";
$sql="SELECT * FROM client_info WHERE 1";
$result=mysqli_query($conn,$sql);
if($result && mysqli_num_rows($result)>0){
echo "<table class='table table-bordered mt-4'><tr>
<th>ID</th><th>Email</th><th>Address</th><th>City</th><th>Province</th><th>Postal Code</th>
</tr>";
while($row=mysqli_fetch_assoc($result)){
echo "<tr><td>{$row['client_id']}</td><td>{$row['email']}</td>
<td>{$row['address']}</td><td>{$row['city']}</td>
<td>{$row['province']}</td><td>{$row['postalcode']}</td></tr>";
}
echo "</table>";
} else echo "No records found.";
?>
<div class="container mt-5">
<h3>Delete a Record</h3>
<form action="delete.php" method="post">
<input type="number" name="client_id" class="form-control mb-3" placeholder="Enter Client ID to delete" style="background:#ccffcc;" required>
<button class="btn btn-danger w-100">Delete Record</button>
</form>
</div>
<?php require_once "./includes/footer.php"; ?>