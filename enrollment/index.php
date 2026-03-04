<?php include 'config/connection.php'; ?>
<?php include 'css/includes/header.php'; ?>

<link rel="stylesheet" href="css/style.css">

<div class="row">
    <div class="col-md-5">
        <div class="container-box">
            <h4>Enrollment Management</h4>
            
            


            <form action="insert.php" method="POST">
                        <input type="text" name="first_name" class="form-control mb-2" placeholder="First Name" required>
                        <input type="text" name="last_name" class="form-control mb-2" placeholder="Last Name" required>
                        <input type="email" name="email" class="form-control mb-2" placeholder="Email Address" required>
                        <input type="text" name="course_name" class="form-control mb-2" placeholder="Course Name" required>
                        <input type="date" name="enrollment_date" class="form-control mb-2" required>
                        <button type="submit" class="btn btn-primary w-100">Enroll Student</button>
                    </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="container-box">
            <h4>Enrollments</h4>
            <table class="table table-bordered">
            <tr>
             
                <th>Student</th>
                <th>Email</th>
                <th>Course</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>

            <?php
            $result = mysqli_query($conn, "SELECT e.EnrollmentId, e.StudentId, e.CourseName, e.EnrollmentDate, s.FirstName, s.LastName, s.Email FROM enrollment e JOIN student s ON e.StudentId = s.StudentId");

            while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr> 
                
                <td><?php echo $row['FirstName'] . " " . $row['LastName']; ?></td>
                <td><?php echo $row['Email']; ?></td>
                <td><?php echo $row['CourseName']; ?></td>
                <td><?php echo date('F j Y', strtotime($row['EnrollmentDate'])); ?></td>


                <!-- Edit and Delete -->
                <td>
                    <a href="edit.php?id=<?php echo $row['EnrollmentId']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form action="delete.php" method="POST" style="display:inline;"

                  onsubmit="return confirm('Are you sure you want to delete this enrollment?');">
                <input type="hidden" name="id" value="<?php echo $row['EnrollmentId']; ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
                <!------------->


                </td>
            </tr>
            <?php } ?>

            </table>
        </div>
    </div>
</div>

<?php include 'css/includes/footer.php'; ?>
