<?php
include 'config/connection.php';

$course_name = $_POST['course_name'];
$enrollment_date = $_POST['enrollment_date'];

// always create a new student entry
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];

$student_sql = "INSERT INTO student (FirstName, LastName, Email)
                VALUES ('$first_name', '$last_name', '$email')";

if(!mysqli_query($conn, $student_sql)) {
    die("Error inserting student: " . mysqli_error($conn));
}

$student_id = mysqli_insert_id($conn);

// Insert enrollment
$enrollment_sql = "INSERT INTO enrollment (StudentId, CourseName, EnrollmentDate)
                   VALUES ($student_id, '$course_name', '$enrollment_date')";

if(!mysqli_query($conn, $enrollment_sql)) {
    die("Error creating enrollment: " . mysqli_error($conn));
}

header("Location: index.php");
?>
