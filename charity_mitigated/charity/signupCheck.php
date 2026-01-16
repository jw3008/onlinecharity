<?php
require 'connect.php';

if(isset($_POST['submit']))
{
    $user=$_POST['username'];
    $pass=$_POST['password'];
    $phno=$_POST['phno'];
    $email=$_POST['email'];
    $address=$_POST['address'];
    
    // SECURE: Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($link, 
        "INSERT INTO users (u_name, u_pass, u_phno, u_email, u_addr) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        // SECURE: Log detailed error, show generic message
        error_log("Prepare failed in signupCheck.php: " . mysqli_error($link));
        echo "<b>Registration error. Please try again later.</b><br><br>
        <a href='signup.php'>Try signing up again</a>";
        die();
    }
    
    // SECURE: Hash password before storage (additional security improvement)
    // Note: For this to work, loginCheck.php would also need to use password_verify()
    // For now, keeping plain text to maintain compatibility, but this is recommended
    // $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    
    mysqli_stmt_bind_param($stmt, "sssss", $user, $pass, $phno, $email, $address);
    $result = mysqli_stmt_execute($stmt);
    
    if (!$result) {
        // SECURE: Log detailed error with full information
        error_log("Insert failed in signupCheck.php: " . mysqli_stmt_error($stmt) . 
                  " - Username attempted: " . $user);
        
        // SECURE: Display generic error message without revealing system details
        echo "<b>Registration failed. Common errors:</b><br><br>
        1. Your username might already be taken.<br><br>
        2. Email or mobile number may have been registered before.<br><br>
        3. Please use less than 200 characters for your address.<br><br>
        <a href='signup.php'>Try signing up again</a>";
        
        mysqli_stmt_close($stmt);
        die();
    }
    
    mysqli_stmt_close($stmt);
    $_SESSION['success']='added';
    header("location: signup.php");
    exit();
}
?>
