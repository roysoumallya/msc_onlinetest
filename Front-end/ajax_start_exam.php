<?php
include 'db_connect.php';

$Insert_Log_Master="insert into student_exam_log_master(Test_Id,Student_Id,) set Answer='".$_REQUEST['Responce']."',Status='".$Responces."' where Student_Id='".$_COOKIE['Student_Id']."' and Question_Id='".$_REQUEST['Ques_Id']."' and Test_Id='".$_REQUEST['Test_Id']."'";
mysqli_query($con,$Update_Log_Details);

//$question_details=mysqli_query($con,"select * from question_master where Test_Id='".$_REQUEST['Test_Id']."' and SLN='".$_REQUEST['Ques_Id']."' order by Sequence");
//$fetch_details=mysqli_fetch_array($question_details);




?>