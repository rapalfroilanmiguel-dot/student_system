<?php
include "db.php";

if (isset($_POST['add_student'])) {
    $name = $_POST['full_name'];
    $course = $_POST['course'];
    $year = $_POST['year_level'];

    mysqli_query($conn, "INSERT INTO students (full_name, course, year_level)
    VALUES ('$name', '$course', '$year')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Information System</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<div class="container">
    <h2>Student Information System</h2>

    <!-- ADD FORM -->
    <form method="POST" onsubmit="return validateForm();">
    <input type="text" id="full_name" name="full_name" placeholder="Full Name">
    <input type="text" id="course" name="course" placeholder="Course">
    <input type="text" id="year_level" name="year_level" placeholder="Year Level">
    <button type="submit" name="add_student">Add Student</button>
</form>

    <!-- STUDENT TABLE -->
   <table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Course</th>
        <th>Year Level</th>
        <th>Action</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM students");

    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr>
           <td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['year_level']; ?></td>
                <a href="delete.php?id=<?php echo $row['id']; ?>" 
   onclick="return confirm('Are you sure you want to delete this student?');">
   Delete
                </a>
            </td>
        </tr>
    <?php
    }
    ?>
</table>

</div>

</body>
</html>
