<?php
function GenerateExamId($con)
{

	$Sql_BID="select Exam_Id from student_exam_log_master where SLN IN (select max(SLN) as Max_Sln from student_exam_log_master)";
	$Qry_BID=mysqli_query($con,$Sql_BID);
	$Fetch_BID=mysqli_fetch_array($Qry_BID);
	$Max_BID=$Fetch_BID['Exam_Id'];
	if($Max_BID=="")
		{
			$Exam_Id="EX10001";
		}
		
		else
		{
			$Id=explode("EX",$Max_BID);
			$New_PrjId=$Id[1]+1;								
			$Exam_Id="EX".$New_PrjId; 
		}
		$Sql_check_Duplicate="select Exam_Id from student_exam_log_master where Exam_Id='".$Exam_Id."' ";
		 $Query_check_Duplicate=mysqli_query($con,$Sql_check_Duplicate);
		 //=============for duplicate invoice checking===============//
		 if(mysqli_num_rows($Query_check_Duplicate)>0)
		{
			
			GenerateExamId();
		}
	
	return $Exam_Id;
}


?>