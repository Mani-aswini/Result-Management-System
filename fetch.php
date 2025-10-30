<?php
   
  $hostName="localhost";
  $userName="root";
  $password="";
  $databaseName="result";
  $con=mysqli_connect($hostName,$userName,$password,$databaseName);
  if($con->connect_error)
  {
    die("connection failed:".$con->connect_error);
  }
  if(isset($_POST['submit']))
  {
      $rollno=$_POST['rollno'];
      $mobileno=$_POST['mobilenumber'];
      $query1="SELECT * FROM addstudent WHERE rollno='$rollno' ";
      $result1=mysqli_query($con,$query1);


      $query2="SELECT * FROM 11aids_sem WHERE ID='$rollno'";
      $result2=mysqli_query($con,$query2);

    function credits($marks){
          if($marks>40){
             echo "3";
          }
          else{
            echo "0";
          }
    }

    function grade($marks){
        if($marks>=90){
            echo "10";
        }
        elseif($marks>=80 && $marks<90){
            echo"9";
        }
        elseif($marks>=70 && $marks<80){
            echo"8";
        }
        elseif($marks>=60 && $marks<70){
            echo"7";
        }
        elseif($marks>=50 && $marks<60){
            echo"6";
        }
        elseif($marks>=40 && $marks<50){
            echo"5";
        }
        else{
            echo "0";
        }
    }

    function results($marks){
        if($marks>40){
            echo "PASS";
         }
         else{
           echo "FAIL";
         }
    }

    function cgpa($s1,$s2,$s3,$s4,$s5){
        $sum=$s1+$s2+$s3+$s4+$s5 ;
        $percentage=($sum/500)*100;
        $gpa=$percentage/10;
        echo $gpa;
    }
  }      

?>