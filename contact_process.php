<?php

     if(!empty($_POST))
    {
         extract($_POST);
        $error=array();

          if(empty($nm)){
             $error[]="Please Enter name";
         }

          if(empty($email)){
             $error[]="Please enter email";
         }
        
        if(empty($msg)){
            $error[]= "Enter No";
        }

        if(!empty($error)){
            foreach($error as $er){
                echo $er,"<br/>";
         }
        }
        else{
            include("inc/db.php");

            $t=time();

            $qry=" Insert into contact (c_nm,c_email,c_msg,c_time) values('".$nm."','".$email."','".$msg."','".$t."')";
            mysqli_query($conn, $qry);

            echo "Done Successfully messege sent";

            }
    }
    else
    {
        header("location:index.php");
        }
    ?>