<?php
include "db.php";

$sql = "SELECT * FROM Employees";
$result = $conn->query($sql);
?>

<h2>All Employees</h2>
<table border="1" >
  <tr>
    <th>ID</th>
    <th>Firstname</th>
    <th>Lastname</th>
    <th>Email</th>
    <th>Gender</th>
    <th>UUID</th>
    <th>Phone</th>
    <th>Image</th>
  </tr>

<?php
while($row = $result->fetch_assoc()) {
  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['firstname']}</td>
    <td>{$row['lastname']}</td>
    <td>{$row['email']}</td>
    <td>{$row['gender']}</td>
    <td>{$row['uuid']}</td>
    <td>{$row['phone']}</td>
    <td><img src='uploads/{$row['image']}' width='50'></td>
  </tr>";
}
?>
</table>
