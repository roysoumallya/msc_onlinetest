<?php
include 'db_connect.php';
?>
 <div>
<?php

  $question_master1=mysqli_query($con,"select * from demo_exam_master where Test_Id='".$_REQUEST['Test_Id']."' order by Sequence");
  $Question_Count1=mysqli_num_rows($question_master1);
  $k=1;
  while($fetch_question1=mysqli_fetch_array($question_master1))
  {
  $Qus_Details="select Status from student_exam_log_details where Test_Id='".$_REQUEST['Test_Id']."' and Question_Id='".$fetch_question1['SLN']."' and Student_Id='".$_COOKIE['student']."'";
  $question_details=mysqli_query($con,$Qus_Details);
  
	$fetch_details=mysqli_fetch_array($question_details);
	
  ?>  
  
 
 <input name="Sqnc" id="Sqnc" type="hidden" value="<?php echo $Q_sqnce?>">
                                <?php
								$BtnClr='';
									if($fetch_details['Status']=='Not Answered')
									{
										$BtnClr="danger";
									}
									else if($fetch_details['Status']=='Answered')
									{
										$BtnClr="success";
									}
									else if($fetch_details['Status']=='Mark')
									{
										$BtnClr="info";
									}
									else
									{
										$BtnClr="light";
									}
								?>
                               
                                <a href="javascript:void(0)" onclick="QuestionOnBtn(<?php echo $fetch_question1['Sequence'] ?>)" id="qus_no<?php echo $k ?>" class="btn btn-<?php echo $BtnClr; ?>" style="margin-bottom:4px; width:40px;"><?php echo str_pad($k, 2, '0', STR_PAD_LEFT); ?></a>
                                <?php
								$k++;
								}
								?>
                                </div>