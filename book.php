<?php
include 'db.php';

if ($_POST) {
    $name = $_POST['name'];
    $service = $_POST['service'];
    $date = $_POST['date'];

    $conn->query("INSERT INTO bookings (user_name,service,date)
                  VALUES ('$name','$service','$date')");
    echo "Service Booked!";
}
?>

<form method="POST">
<h2>Book Service</h2>
<input name="name" placeholder="Name"><br>

<select name="service">
<option>Plumber</option>
<option>Electrician</option>
<option>Cleaner</option>
</select><br>

<input type="date" name="date"><br>
<button>Book</button>
</form>