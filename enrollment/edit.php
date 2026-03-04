<?php
include 'config/connection.php';
include 'css/includes/header.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT e.EnrollmentId, e.StudentId, e.CourseName, e.EnrollmentDate, s.FirstName, s.LastName, s.Email FROM enrollment e JOIN student s ON e.StudentId = s.StudentId WHERE e.EnrollmentId=$id");
$row = mysqli_fetch_assoc($result);
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="container-box">
                <h4>Edit Enrollment</h4>
                

                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['EnrollmentId']; ?>">
                    <input type="hidden" name="student_id" value="<?php echo $row['StudentId']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" 
                            value="<?php echo $row['FirstName']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" 
                            value="<?php echo $row['LastName']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?php echo $row['Email']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Course Name</label>
                        <input type="text" name="course_name" class="form-control"
                            value="<?php echo $row['CourseName']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Enrollment Date</label>
                        <input type="date" name="enrollment_date" class="form-control"
                            value="<?php echo $row['EnrollmentDate']; ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">Update Enrollment</button>
                    <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'css/includes/footer.php'; ?>
