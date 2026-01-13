<?php
include 'db_connect.php';
if($_REQUEST['par']=="Mark")
{
$Responces="Mark";
}
else
{
	if($_REQUEST['Responce']=="")
	{
		$Responces="Not Answered";
	}
	else
	{
		$Responces="Answered";
	}
}
 $Update_Log_Details="update student_exam_log_details set Answer='".$_REQUEST['Responce']."',Status='".$Responces."',Attempt_Time='".date('Y-m-d H:i:s')."' where Student_Id='".$_COOKIE['student']."' and Question_Id='".$_REQUEST['Ques_Id']."' and Test_Id='".$_REQUEST['Test_Id']."'";
mysqli_query($con,$Update_Log_Details);

//$question_details=mysqli_query($con,"select * from question_master where Test_Id='".$_REQUEST['Test_Id']."' and SLN='".$_REQUEST['Ques_Id']."' order by Sequence");
//$fetch_details=mysqli_fetch_array($question_details);




?>