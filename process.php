<?php

$conn = new mysqli("localhost","root","","studentInfo");

if($conn->connect_error){
    echo "Database error : ". $conn->connect_error;
}
echo "Database connected successfully";






if(isset($_POST['registration'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $fatherName = $_POST['fatherName'];
    $motherName = $_POST['motherName'];
    $dob = $_POST['dob'];
    $roll = $_POST['roll'];
    $street = $_POST['street'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip = $_POST['zip'];
    $country = $_POST['country'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $course = $_POST['course'];
    $admissionDate = $_POST['admissionDate'];
    $photo = $_FILES['photo']['name'];
    $marksheet = $_FILES['marksheet']['name']; 
    $signature = $_FILES['signature']['name'];

    $photo_tmp = $_FILES['photo']['tmp_name'];
    $marksheet_tmp = $_FILES['marksheet']['tmp_name'];
    $signature_tmp = $_FILES['signature']['tmp_name'];
    move_uploaded_file($photo_tmp, "uploads/$photo");
    move_uploaded_file($marksheet_tmp, "uploads/$marksheet");
    move_uploaded_file($signature_tmp, "uploads/$signature");

    $sql = "INSERT INTO users (username,password,fname, mname, lname, fatherName, motherName, dob, roll, street, city, state, zip, country, email, tel, course, admissionDate, photo, marksheet, signature) 
    VALUES ('$username','$password','$fname', '$mname', '$lname', '$fatherName', '$motherName', '$dob', '$roll', '$street', '$city', '$state', '$zip', '$country', '$email', '$tel', '$course', '$admissionDate', '$photo', '$marksheet', '$signature')";
    if($conn->query($sql) === TRUE){
        echo "New record created successfully";
    } else {
        echo "Error: ". $sql . "<br>" . $conn->error;
    }
}

if(isset($_POST['signin'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){

        echo "Login successful";
         $row = $result->fetch_assoc();
        session_start();
        // Store all user data in session
        $_SESSION['username']      = $row['username'];
        $_SESSION['fname']         = $row['fname'];
        $_SESSION['mname']         = $row['mname'];
        $_SESSION['lname']         = $row['lname'];
        $_SESSION['fatherName']    = $row['fatherName'];
        $_SESSION['motherName']    = $row['motherName'];
        $_SESSION['dob']           = $row['dob'];
        $_SESSION['roll']          = $row['roll'];
        $_SESSION['street']        = $row['street'];
        $_SESSION['city']          = $row['city'];
        $_SESSION['state']         = $row['state'];
        $_SESSION['zip']           = $row['zip'];
        $_SESSION['country']       = $row['country'];
        $_SESSION['email']         = $row['email'];
        $_SESSION['tel']           = $row['tel'];
        $_SESSION['course']        = $row['course'];
        $_SESSION['admissionDate'] = $row['admissionDate'];
        $_SESSION['photo']         = $row['photo'];
        $_SESSION['marksheet']     = $row['marksheet'];
        $_SESSION['signature']     = $row['signature'];
        header("Location: dashboard.php");

    } else {
        echo "Invalid username or password";
    }
}


?>