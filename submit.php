<?php
include'config.php';
if(isset($_POST['submit'])){
    $name=$email=$password=$mobile;
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $mobile=$_POST['mobile'];

    $sql = "INSERT INTO crud(name,email,password,mobile) VALUES('$name','$email','$password','$mobile')";
    $exe =mysqli_query($conn,$sql);
    if($exe === TRUE){
        echo "Data is inserted successfully";
    } else{
        echo "Data not inserted successfully";
    }
}
?>