<?php
include "connect.php";

if(isset($_GET['emp_id'])) {
    $emp_id = $_GET['emp_id'];

    // Update the status to 'Approved' in the database
    $updateQuery = "UPDATE leaveform SET status = 'Approved' WHERE emp_id = '$emp_id'";
    $result = mysqli_query($con, $updateQuery);

    if ($result) {
        echo "Leave request approved successfully!";
    } else {
        echo "Error updating leave request: " . mysqli_error($con);
    }

    mysqli_close($con);
} else {
    echo "Invalid request!";
}
?>
