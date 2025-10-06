<?php 
include 'connect.php'

if(isset($_POST['submit'])){
    $userName=$_POST['uName'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password=md5($password);

    $checkEmail=" SELECT * FROM kullanıcılar WHERE email='$email'";
    $result=$conn->query($checkEmail);
    if($result->num_rows>0){
      echo "Email Address Already Exists !";
    }
    else{
        $insertQuery="INSERT INTO kullanıcılar(userName,email,password)
                        VALUES('$userName','$email','$password')";
            if($conn->query($insertQuery)==TRUE){
                header("location: giris.php");
             }
                else{
                    echo "Error";
                }
    }
}
if(isset($_POST['signIn'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password=md5($password);

    $sql=" SELECT * FROM kullanıcılar WHERE email='$email' and password='$password'";
      $result=$conn->query($sql);
        if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['email']=$row['email'];
        header("location: homepage.php");
        exit();
        }
        else{
            echo "Not Found, Incorrect Email or Password";
        }
}
?>