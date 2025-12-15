<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    die('Not logged in.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = intval($_SESSION['user_id']);
    $book_id = intval($_POST['book_id']);

    // check if exists
    $q = "SELECT id FROM favorites WHERE user_id={$user_id} AND book_id={$book_id}";
    $r = mysqli_query($conn, $q);
    if ($r && mysqli_num_rows($r) > 0) {
        // remove
        $row = mysqli_fetch_assoc($r);
        mysqli_query($conn, "DELETE FROM favorites WHERE id=" . intval($row['id']));
        echo 'removed';
    } else {
        // add
        mysqli_query($conn, "INSERT INTO favorites (user_id, book_id) VALUES ({$user_id}, {$book_id})");
        echo 'added';
    }
    exit();
}
?>
