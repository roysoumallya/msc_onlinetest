<?php
include 'db_connect.php';
?>
 <div>
<?php


  $status_ans="select * from student_exam_log_details where Test_Id='".$_REQUEST['Test_Id']."' and Student_Id='".$_COOKIE['Student_Id']."' and Exam_Id='".$_REQUEST['Exam_Id']."' and Status='Answered'";
  $status_ans_qry=mysqli_query($con,$status_ans);
  

  $status_mark="select * from student_exam_log_details where Test_Id='".$_REQUEST['Test_Id']."' and Student_Id='".$_COOKIE['Student_Id']."' and Exam_Id='".$_REQUEST['Exam_Id']."' and Status='Mark'";
  $status_mark_qry=mysqli_query($con,$status_mark);	


  $status_not_ans="select * from student_exam_log_details where Test_Id='".$_REQUEST['Test_Id']."' and Student_Id='".$_COOKIE['Student_Id']."' and Exam_Id='".$_REQUEST['Exam_Id']."' and Status='Not Answered'";
  $status_not_ans_qry=mysqli_query($con,$status_not_ans);	

  $status_not_attm="select * from student_exam_log_details where Test_Id='".$_REQUEST['Test_Id']."' and Student_Id='".$_COOKIE['Student_Id']."' and Exam_Id='".$_REQUEST['Exam_Id']."' and Status=''";
  $status_not_attm_qry=mysqli_query($con,$status_not_attm);  	
  ?>  
  
 
 <table width="100%">
                     <tr width="100%">
                     <td width="80%" style="font-size:16px; color:#333333;">Answered : </td>
                     <td width="20%"><img src="images/1.png" width="25px" style="position:absolute;">
                     <span  style="position:relative; color:#000000; margin-left:8px;"><?php echo mysqli_num_rows($status_ans_qry); ?></span></td>
                     </tr>
                     
                     
                     <tr width="100%">
                     <td width="80%" style="font-size:16px; color:#333333;"></td>
                     <td width="20%"></td>
                     </tr>
                     
                     <tr width="100%">
                     <td width="80%" style="font-size:16px; color:#333333;">Visited & Not answered :</td>
                     <td width="20%"><img src="images/3.png" width="25px" style="position:absolute;">
                     <span  style="position:relative; color:#000000; margin-left:8px;"><?php echo mysqli_num_rows($status_not_ans_qry); ?></span></td></td>
                     </tr>
                     
                     <tr width="100%">
                     <td width="80%" style="font-size:16px; color:#333333;"></td>
                     <td width="20%"></td>
                     </tr>
                     
                     <!--<tr width="100%">
                     <td width="80%" style="font-size:16px; color:#333333;">Marked for review :</td>
                     <td width="20%"><img src="images/2.png" width="25px" style="position:absolute;">
                     <span  style="position:relative; color:#000000; margin-left:8px;"><?php echo mysqli_num_rows($status_mark_qry); ?></span></td></td>
                     </tr>-->
                     
                     <tr width="100%">
                     <td width="80%" style="font-size:16px; color:#333333;"></td>
                     <td width="20%"></td>
                     </tr>
                     
                     <tr width="100%">
                     <td width="80%" style="font-size:16px; color:#333333;">Not visited :</td>
                     <td width="20%"><img src="images/4.png" width="25px" style="position:absolute;">
                     <span  style="position:relative; color:#000000; margin-left:8px;"><?php echo mysqli_num_rows($status_not_attm_qry); ?></span></td></td>
                     </tr>
                     
                     </table>