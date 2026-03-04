<?php
include 'config/connection.php';

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    
    // find associated student id
    $result = mysqli_query($conn, "SELECT StudentId FROM enrollment WHERE EnrollmentId = $id");
    if($row = mysqli_fetch_assoc($result)){
        $student_id = $row['StudentId'];
    } else {
        die('Enrollment not found');
    }
    
    // delete enrollment first
    $stmt = $conn->prepare("DELETE FROM enrollment WHERE EnrollmentId = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()){
        // also remove the student record permanently
        $stmt2 = $conn->prepare("DELETE FROM student WHERE StudentId = ?");
        $stmt2->bind_param("i", $student_id);
        $stmt2->execute();
        $stmt2->close();

        header("Location: index.php?deleted=success");
        exit();
    } else {
        echo "Error deleting enrollment: " . $stmt->error;
    }
    
    $stmt->close();
}
?>