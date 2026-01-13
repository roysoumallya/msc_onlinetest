<?php
include 'db_connect.php';


  $status_ans="select * from student_exam_log_details where Test_Id='".$_REQUEST['Test_Id']."' and Student_Id='".$_COOKIE['Student_Id']."' and Exam_Id='".$_REQUEST['Exam_Id']."' and Status='Answered'";
  $status_ans_qry=mysqli_query($con,$status_ans);
  

  $status_mark="select * from student_exam_log_details where Test_Id='".$_REQUEST['Test_Id']."' and Student_Id='".$_COOKIE['Student_Id']."' and Exam_Id='".$_REQUEST['Exam_Id']."' and Status='Mark'";
  $status_mark_qry=mysqli_query($con,$status_mark);	

 echo	$attempt=mysqli_num_rows($status_ans_qry)+mysqli_num_rows($status_mark_qry);
  ?>  
  
 
