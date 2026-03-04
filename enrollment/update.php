<?php
include 'config/connection.php';

$id = $_POST['id'];
$student_id = $_POST['student_id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$course_name = $_POST['course_name'];
$enrollment_date = $_POST['enrollment_date'];

// Update student details
$student_sql = "UPDATE student SET
                FirstName='$first_name',
                LastName='$last_name',
                Email='$email'
                WHERE StudentId=$student_id";
if(!mysqli_query($conn, $student_sql)) {
    die("Error updating student: " . mysqli_error($conn));
}

// Update enrollment information
$sql = "UPDATE enrollment SET
        CourseName='$course_name',
        EnrollmentDate='$enrollment_date'
        WHERE EnrollmentId=$id";

if(!mysqli_query($conn, $sql)) {
    die("Error updating enrollment: " . mysqli_error($conn));
}

header("Location: index.php");
?>
