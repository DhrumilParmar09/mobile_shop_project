    <?php

     if(!empty($_POST))
    {
         extract($_POST);
        $error=array();

          if(empty($fnm)){
             $error[]="Please Enter name";
         }

          if(empty($email)){
             $error[]="Please enter email";
         }

         if(empty($pwd) || empty($cpwd)){
         $error[]= " Enter Password";
        }
        
          else if($pwd != $cpwd){
             $error[]= "password doesnt match";
        }

        else if(strlen($pwd) < 6){
            $error[]= "Please 6 digit enter";
        }
        
        if(empty($mno)){
            $error[]= "Enter No";
        }

        else if(strlen($mno) < 10){
            $error[]= "Enter 10 dig mobile nomber";
        }

        else if(!is_numeric($mno)){
            $error[]= "pLEASE eNTER NUMERIC NO";
        }

        if(!empty($error)){
            foreach($error as $er){
                echo $er,"<br/>";
         }
        }
        else{
             include("inc/db.php");

            $t = time();

            $qry= "insert into user (u_fnm,u_email,u_pwd,u_mno,u_time) values('".$fnm."','".$email."','".$pwd."','".$mno."','".$t."')";

            mysqli_query($conn,$qry);
            }
            echo "Done ! Successfully";
    }
    else
    {
        header("location:index.php");
        }
    ?>