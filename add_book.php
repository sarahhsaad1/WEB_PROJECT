<?php
include 'db.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die('Access denied.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image = '';

    // handle simple image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/";
        $fname = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $fname;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = "images/" . $fname;
    }

    $sql = "INSERT INTO books (title, author, description, image) VALUES ('{$title}','{$author}','{$description}','{$image}')";
    if (mysqli_query($conn, $sql)) {
        header("Location: ../Pages/Admin/ManageBooks.html");
        exit();
    } else {
        echo "DB error: " . mysqli_error($conn);
    }
}
?>
