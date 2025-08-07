<?php
require_once "db_config.php";

// Create a default admin user
$username = "admin";
// Use a secure password. For this example, we'll use 'password'
$password = "password";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if the admin user already exists
$sql_check = "SELECT id FROM met_admin WHERE username = ?";
if($stmt_check = mysqli_prepare($link, $sql_check)){
    mysqli_stmt_bind_param($stmt_check, "s", $username);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_store_result($stmt_check);
    
    if(mysqli_stmt_num_rows($stmt_check) > 0){
        echo "Admin user already exists.";
    } else {
        // Insert the new admin user
        $sql_insert = "INSERT INTO met_admin (username, password) VALUES (?, ?)";
        if($stmt_insert = mysqli_prepare($link, $sql_insert)){
            mysqli_stmt_bind_param($stmt_insert, "ss", $username, $hashed_password);
            if(mysqli_stmt_execute($stmt_insert)){
                echo "Default admin user created successfully.<br>";
                echo "Username: admin<br>";
                echo "Password: password";
            } else{
                echo "Error creating admin user: " . mysqli_error($link);
            }
            mysqli_stmt_close($stmt_insert);
        }
    }
    mysqli_stmt_close($stmt_check);
}

mysqli_close($link);
?>