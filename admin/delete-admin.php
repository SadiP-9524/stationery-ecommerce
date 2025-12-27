<?php
    // include constants.php file here
    include('../config/constants.php');
    //1.get the id of Admin to be deleted
    echo $id = $_GET['id'];
    //2.create sql query to delete admin
    $sql = "DELETE FROM tbl_admin WHERE id=$id" ;
    // Execute the Query
    $res = mysqli_query($conn,$sql);
    // check whether the query executed successfully or not
    if($res==TRUE){
        // query executed successfully and admin deleted
        // echo "Admin Deleted";
        // create session variable to display message
        $_SESSION['delete']="<div class='success'>Admin Deleted Successfully</div>";
        // redirect to manage admin page
        header('location:'.SITEURL.'admin/admin.php');
    }else{
        // failed to delete admin;
        // echo "Failed to delete Admin";

        $_SESSION['delete']="<div class='error'> Failed to delete Admin. Try Again later</div>";
        header('location:'.SITEURL.'admin/admin.php');
    }
    //3.redirect to manage admin page with message(success/error)
?>