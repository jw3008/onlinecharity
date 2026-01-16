<?php
require_once 'connect.php';
$flag=0;
if(isset($_POST['username1']))
{
    $flag=1;
    $username = mysqli_real_escape_string($link, $_POST['username1']);
    $password = mysqli_real_escape_string($link, $_POST['password']);
    
    // SECURE: Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($link, "Select * from `users` where u_name = ? And u_pass = ?");
    
    if (!$stmt) {
        error_log("Prepare failed: " . mysqli_error($link));
        $_SESSION['invalid']="invalid";
        header('Location: login.php');
        exit();
    }
    
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_num_rows($result);

    if($row==0){
        $_SESSION['invalid']="invalid";
        header('Location: login.php');
        exit();
    }
    else if($row==1){
        $rowuser = mysqli_fetch_assoc($result);
        
        // SECURE: Regenerate session ID to prevent session fixation attacks
        session_regenerate_id(true);
        
        // Now safe to set session variables with new session ID
        $_SESSION['user1']=$rowuser['u_name'];
        $_SESSION['login_time'] = time();
        $_SESSION['user_ip'] = $_SERVER['REMOTE_ADDR'];
        
        header('Location: charity.php');
        exit();
    }
    else
        echo 'Don\'t mess with me';
    
    mysqli_stmt_close($stmt);
}
else
{
    $username = mysqli_real_escape_string($link, $_POST['username']);
    $password = mysqli_real_escape_string($link, $_POST['password']);
    
    // SECURE: Use prepared statement for admin login too
    $stmt = mysqli_prepare($link, "Select * from `username` where u_name = ? And u_pass = ?");
    
    if (!$stmt) {
        error_log("Prepare failed: " . mysqli_error($link));
        $_SESSION['invalid']="invalid";
        header('Location: index.php');
        exit();
    }
    
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_num_rows($result);

    if($row==0){
        $_SESSION['invalid']="invalid";
        header('Location: index.php');
        exit();
    }
    else if($row==1){
        $rowuser = mysqli_fetch_assoc($result);
        
        // SECURE: Regenerate session ID for admin login too
        session_regenerate_id(true);
        
        $_SESSION['user']=$rowuser['u_name'];
        $_SESSION['login_time'] = time();
        $_SESSION['user_ip'] = $_SERVER['REMOTE_ADDR'];
        
        header('Location: admin.php');
        exit();
    }
    else
        echo 'Don\'t mess with me';
    
    mysqli_stmt_close($stmt);
}
?>
