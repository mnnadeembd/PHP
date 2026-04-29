<?php
session_start();
include_once("student.class.php");


//Thsi logic for new registration

// if(isset($_POST['btn_name'])){
//     $id = $_POST['id'];
//     $name = $_POST['name'];
//     $address = $_POST['address'];

//     $student = new Student($id,$name,$address);
//     $save = $student->save();

//     if ($save) {
//         echo "Data saved successfully.";
//     } else {
//         echo "Something went wrong.";
//     }
    
// }


// This logic for student data delete from database/studentdata.txt

if(isset($_GET['id'])){
    $id = $_GET['id'];
    Student::delete($id);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Application</title>
    <link rel="stylesheet" href="studentApp.css">

</head>

<body>
     

    <!-- <div>
        <h1>New Student Registration</h1>

        <form action="" method="POST">
            <label for="id">Id:</label>
            <input type="text" name="id" id="id">

            <label for="name">Name:</label>
            <input type="text" name="name" id="name">

            <label for="address">Address:</label>
            <input type="text" name="address" id="address">

            <input type="submit" value="Submit" name="btn_name">
        </form>
    </div> -->


    <div>
        <h1>Students Data Table</h1>
        <button type="button" class="btn">Add new Student</button>
        <?php
            echo Student::showStudent();


        ?>

    </div>

    <div>
        <h1>Update Student's Information</h1>
        <form action="" method="POST">
            <label for="id">ID:</label>
            <input type="text" name="id" id="id">

            <label for="name">Name:</label>
            <input type="text" name="name" id="name">

            <label for="address">Address</label>
            <input type="text" name="address" id="address">

            <button type="submit" class="btn-update">Update</button>
        </form>
    </div>



</body>

</html>