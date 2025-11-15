<?php
$title = "Client Form";
require_once "./includes/header.php";
?>
<h1 class="mb-4">Enter Client Information</h1>
<form method="post" action="/project/receive.php">

<div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
<div class="mb-3"><label>Address</label><input type="text" name="address" class="form-control" required></div>
<div class="mb-3"><label>City</label><input type="text" name="city" class="form-control" required></div>
<div class="mb-3"><label>Province</label>
<select name="province" class="form-control" required>
<option value="" disabled selected>Select Province/Territory</option>
<option>Alberta</option><option>British Columbia</option><option>Manitoba</option>
<option>New Brunswick</option><option>Newfoundland and Labrador</option>
<option>Northwest Territories</option><option>Nova Scotia</option>
<option>Nunavut</option><option>Ontario</option><option>Prince Edward Island</option>
<option>Quebec</option><option>Saskatchewan</option><option>Yukon</option>
</select></div>
<div class="mb-3"><label>Postal Code</label><input type="text" name="postalcode" class="form-control" required></div>
<button type="submit" class="btn btn-primary w-100">Submit</button>
</form>
<div class="mt-4"><a href="viewrecords.php" class="btn btn-info w-100">View Records</a></div>
<?php require_once "./includes/footer.php"; ?>