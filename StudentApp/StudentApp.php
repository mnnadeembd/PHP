<?php
session_start();
include_once("student.class.php");

/* div controlling code */
$mode = "list";

if (isset($_GET['action'])) {
    $mode = $_GET['action'];
}

/* Delete logic */
if (isset($_GET['id'])) {
    Student::delete($_GET['id']);
    header("Location: StudentApp.php");
    exit;
}

/* Fetch signle row studnet data */
$search_student = null;

if (isset($_GET['EditId'])) {
    $mode = "edit";
    $search_student = Student::search($_GET['EditId']);
}

/* Save a new student data */
if (isset($_POST['btn_name'])) {
    $student = new Student($_POST['id'], $_POST['name'], $_POST['address']);
    $student->save();

    header("Location: StudentApp.php");
    exit;
}

/* Update student data */
if (isset($_POST['btn_update'])) {
    $student = new Student($_POST['id'], $_POST['name'], $_POST['address']);
    $student->update();

    header("Location: StudentApp.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student App</title>
    <link rel="stylesheet" href="studentApp.css">
</head>

<body>

<!-- Registration Form for new student -->
<?php if ($mode == "add") { ?>
<div>
    <h1>New Student Registration</h1>

    <form method="POST">
        <label>ID:</label>
        <input type="text" name="id" required>

        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Address:</label>
        <input type="text" name="address" required>

        <input type="submit" name="btn_name" value="Save" class="btn">
    </form>
</div>
<?php } ?>

<!-- List of student data -->
<?php if ($mode == "list") { ?>
<div>
    <h1>Students Data Table</h1>

    <a href="StudentApp.php?action=add">
        <button type="button" class="btn">Add New Student</button>
    </a>

    <?php echo Student::showStudent(); ?>
</div>
<?php } ?>

<!-- Edit Form -->
<?php if ($mode == "edit") { ?>
<div>
    <h1>Edit Student</h1>

    <form method="POST">

        <input type="hidden" name="id"
            value="<?php echo $search_student['id'] ?? ''; ?>">

        <label>Name:</label>
        <input type="text" name="name"
            value="<?php echo $search_student['name'] ?? ''; ?>">

        <label>Address:</label>
        <input type="text" name="address"
            value="<?php echo $search_student['address'] ?? ''; ?>">

        <input type="submit" name="btn_update" value="Update" class="btn">
    </form>
</div>
<?php } ?>

</body>
</html>