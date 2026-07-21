<?php
$servername = "Server name";
$username = "Username";
$password = "password";
$dbname = "Databese name";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// ---- Handle form submit (only if name/age were sent) ----
if (isset($_GET['name']) && isset($_GET['age'])) {
    $name = $_GET['name'];
    $age = $_GET['age'];

    $sql = "INSERT INTO persons (ID, name, age)
    VALUES ('', '$name', '$age')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
// NOTE: no $conn->close() here — we still need $conn below for the SELECT
?>
<!DOCTYPE html>
<html>
<head>
    <title>Name & Age Database</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: center; }
    </style>
</head>
<body>

<h2>HTML Forms</h2>

<form action="" method="get">
  <label for="fname"> name:</label><br>
  <input type="text" id="name" name="name" placeholder="عبدالله" ><br>
  <label for="lname">age:</label><br>
  <input type="number" id="age" name="age" placeholder="23"><br><br>
  <input type="submit" value="Submit">
</form> 

<h2>People List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM persons");
    while ($row = $result->fetch_assoc()) {
        echo "<tr id='row" . $row['ID'] . "'>";
        echo "<td>" . $row['ID'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['age'] . "</td>";
        echo "<td id='status" . $row['ID'] . "'>" . $row['status'] . "</td>";
        echo "<td><button onclick=\"toggleStatus(" . $row['ID'] . ")\">Toggle</button></td>";
        echo "</tr>";
    }
    $conn->close(); // now safely closed here, AFTER the SELECT is done
    ?>
</table>

<script>
function toggleStatus(id) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "Toggle.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById("status" + id).innerHTML = xhr.responseText;
        }
    };
    xhr.send("id=" + id);
}
</script>

</body>
</html>
