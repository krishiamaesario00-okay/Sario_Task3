
<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "hr";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM employee_details_view";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Details</title>
</head>

<body>

<h2>Employee Information</h2>

<table border="1" cellpadding="10">

<tr>
<th>Employee ID</th>
<th>Name</th>
<th>Job Title</th>
<th>Employment Date</th>
<th>Manager Name</th>
<th>Department Name</th>
<th>Location</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['Employee_ID']."</td>";
    echo "<td>".$row['Name']."</td>";
    echo "<td>".$row['Job_Title']."</td>";
    echo "<td>".$row['Employment_Date']."</td>";
    echo "<td>".$row['Manager_Name']."</td>";
    echo "<td>".$row['Department_Name']."</td>";
    echo "<td>".$row['Location']."</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>