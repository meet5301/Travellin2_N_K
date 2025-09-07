<?php
include 'dbconnect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $review_id = 'R' . rand(100, 999);
    $user_id = $_SESSION['user_id'];  
    $review_desc = mysqli_real_escape_string($conn, $_POST['R_decs']);
    $review_rate = (int)$_POST['R_rate'];
    $review_date = date('Y-m-d');

    $query = "INSERT INTO Review (R_id, R_decs, R_rate, R_date, U_id, approved)
              VALUES ('$review_id', '$review_desc', $review_rate, '$review_date', '$user_id', 0)";
    
    if (mysqli_query($conn, $query)) {
        echo "Review submitted successfully! Pending approval.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
