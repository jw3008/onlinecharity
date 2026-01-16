<?php
require_once "connect.php";

// SECURE: Ensure user is authenticated
if (!isset($_SESSION['user1'])) {
    error_log("Unauthenticated access attempt to editCharity.php");
    header("Location: login.php");
    exit();
}

if (isset($_POST['delete'])){
    if( isset($_POST['selected']) ){
        $id=$_POST['selected'];
        $founder = $_SESSION['user1'];  // Get authenticated user
        
        foreach ($id as $item){
            // SECURE: Validate input - ensure it's an integer
            $charity_id = filter_var($item, FILTER_VALIDATE_INT);
            
            if ($charity_id === false) {
                error_log("Invalid charity ID attempted: " . $item);
                continue;  // Skip invalid IDs
            }
            
            // SECURE: Verify ownership before deletion using prepared statement
            $stmt = mysqli_prepare($link, "DELETE FROM charities WHERE id = ? AND founder = ?");
            
            if (!$stmt) {
                error_log("Prepare failed: " . mysqli_error($link));
                $_SESSION['form']='error';
                header("Location: deleteCharity.php");
                exit();
            }
            
            mysqli_stmt_bind_param($stmt, "is", $charity_id, $founder);
            mysqli_stmt_execute($stmt);
            
            // SECURE: Check if any rows were actually deleted
            $affected = mysqli_stmt_affected_rows($stmt);
            
            if ($affected === 0) {
                // This means either charity doesn't exist or user doesn't own it
                error_log("IDOR attempt: User $founder tried to delete charity $charity_id they don't own");
                mysqli_stmt_close($stmt);
                $_SESSION['error'] = "Access denied: You can only delete your own charities.";
                header("Location: deleteCharity.php");
                exit();
            }
            
            mysqli_stmt_close($stmt);
        }
        
        $_SESSION['success']='Successfully deleted.';
        header("Location: deleteCharity.php");
        exit();
    }
    else{
        $_SESSION['form']='error';
        header("Location: deleteCharity.php");
        exit();
    }
}
?>
