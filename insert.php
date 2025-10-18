<?php
include 'db.php'; // Database connect

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$gender = $_POST['gender'];
$uuid = $_POST['uuid'];
$phone = $_POST['phone'];



// Image Upload
$image_name = $_FILES['image']['name'];
$image_tmp = $_FILES['image']['tmp_name'];
$target = "uploads" . basename($image_name);

if (move_uploaded_file($image_tmp, $target)) {
    // Insert query
    $sql = "INSERT INTO Employees (firstname, lastname, email, password, gender, image, uuid, phone)
    VALUES ('$firstname', '$lastname', '$email', '$password', '$gender', '$image_name', '$uuid', '$phone')";

    if ($conn->query($sql) === TRUE) {
      echo "data save suscessfully । <a href='show.php'>see all data</a>";
    } else {
      echo "error dada " . $conn->error;
    }

} else {
    echo "file upload unsuscessfully।";
}

$conn->close();
?>
