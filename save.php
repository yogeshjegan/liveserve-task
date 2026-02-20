<?php
require_once "db.php";

if(isset($_POST['save'])) {

$id = $_POST['id'];
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$designation = $_POST['designation'];


if($id == "") {

    $stmt = $conn->prepare("SELECT id FROM employees WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        echo "<script>
                alert('Email already exists!');
                window.location.href='index.php';
              </script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO employees 
    (firstname, lastname, phone, email, designation)
    VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssss", $firstname, $lastname, $phone, $email, $designation);
    $stmt->execute();

    echo "<script>
            alert('Employee Added Successfully');
            window.location.href='index.php';
          </script>";
    exit();

} else {



    $stmt = $conn->prepare("SELECT id FROM employees WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        echo "<script>
                alert('Email already exists!');
                window.location.href='index.php';
              </script>";
        exit();
    }

    $stmt = $conn->prepare("UPDATE employees SET
    firstname=?, lastname=?, phone=?, email=?, designation=?
    WHERE id=?");

    $stmt->bind_param("sssssi", $firstname, $lastname, $phone, $email, $designation, $id);
    $stmt->execute();

    echo "<script>
            alert('Employee Updated Successfully');
            window.location.href='index.php';
          </script>";
    exit();
}
}
?>