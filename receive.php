<?php
$title = "Record Added";
require_once "./includes/header.php";
require_once "./db/conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Read and escape input values
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $city = mysqli_real_escape_string($conn, $_POST["city"]);
    $province = mysqli_real_escape_string($conn, $_POST["province"]);
    $postalcode = mysqli_real_escape_string($conn, $_POST["postalcode"]); // <-- FIXED

    // SQL insert query (matches your database column names exactly)
    $sql = "INSERT INTO client_info (email, address, city, province, postalcode)
            VALUES ('$email', '$address', '$city', '$province', '$postalcode')";

    // Execute the query
    if (mysqli_query($conn, $sql)) {
        echo "<h2>Record added successfully!</h2>";
    } else {
        echo "<h3>Error: " . mysqli_error($conn) . "</h3>";
    }
}

require_once "./includes/footer.php";
?>
