<?php
include('../connection.php');

if(isset($_POST['submit_register']))  {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];


    $sql = "INSERT INTO register (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: ../../frontend/index.php"); // Redirect after register
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
