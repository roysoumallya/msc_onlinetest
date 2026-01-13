<?php
include 'db_connect.php';
?>
<script>
function uncheckAll()
{
$("input:radio[name='radio-inline']").each(function(i) {
       this.checked = false;
});
}
</script>
<?php
 $total_qus=mysqli_query($con,"select * from exam_master where Test_Id='".$_REQUEST['Test_Id']."'");
//echo $_REQUEST['par'];

if($_REQUEST['par']!='')
{
$Q_sqnce=$_REQUEST['par'];
}
else
{
	if($_REQUEST['Sqnc']=='')
	{
	$Q_sqnce=1;
	}
	else
	{
	$Q_sqnce=$_REQUEST['Sqnc']+1;
	}
}
if($Q_sqnce>mysqli_num_rows($total_qus))
{
	$Q_sqnce=1;
}

 $Q_Master_Sql="select * from exam_master where Test_Id='".$_REQUEST['Test_Id']."' and Sequence='".$Q_sqnce."'";
 $question_master=mysqli_query($con,$Q_Master_Sql);
  $Question_Count=mysqli_num_rows($question_master);
  $fetch_question=mysqli_fetch_array($question_master);
  
 
  
  $attempt=mysqli_query($con,"select * from student_exam_log_details where Student_Id='".$_COOKIE['student']."' and Test_Id='".$_REQUEST['Test_Id']."' and Answer!=''")
  ?>  
  <input name="Sqnc" id="Sqnc" type="hidden" value="<?php echo $Q_sqnce?>">
<div class="card-header" style="background-color: #4d8cca; color:#FFFFFF; padding:10px;">
<span>Question No : <?php echo $fetch_question['Sequence']; ?> of <?php echo mysqli_num_rows($total_qus); ?></span>
<span style="float:right">Attempted : <?php echo mysqli_num_rows($attempt) ?></span>
</div>
                                        
                                        <div class="row" style="padding:0px;"> 
										
                                      <!---------------------- Qustion Options ----------------------->
                                     
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="border-left:1px solid #eae9e9;">
										<div class="card-body" id="buttons" style="padding-top:20px; height:61vh; overflow:auto; font-size:15px; color:#333333; border-right:1px solid #eaeaea;">
                                        
                                        <p class="" style="margin:0px;">
										<?php echo str_replace('src="../','src="', $fetch_question['Question']); ?>
										<?php
										if($fetch_question['Question_Image']!='')
										{
										?>
										<img src="Question-Images/<?php echo $fetch_question['Question_Image']; ?>" />
										<?php } ?>
										</p>
										
										<hr>


<form action="" method="post" name="question" style="margin-top:15px;">
 <input name="Ques_Id" id="Ques_Id" type="hidden" value="<?php echo $fetch_question['SLN']?>">
 <?php
 $count=0;
 $a=0;
 $b=0;
 $c=0;
 $d=0;
 $e=0;
 $f=0;
	if($fetch_question['Option_1']!="" || $fetch_question['Option_Image1']!="")
	{
	$a=1;
	}
	if($fetch_question['Option_2']!="" || $fetch_question['Option_Image2']!="")
	{
	$b=1;
	}
	if($fetch_question['Option_3']!="" || $fetch_question['Option_Image3']!="")
	{
	$c=1;
	}
	if($fetch_question['Option_4']!="" || $fetch_question['Option_Image4']!="")
	{
	$d=1;
	}
	if($fetch_question['Option_5']!="" || $fetch_question['Option_Image5']!="")
	{
	$e=1;
	}
	if($fetch_question['Option_6']!="" || $fetch_question['Option_Image6']!="")
	{
	$f=1;
	}
	$count=$a+$b+$c+$d+$e+$f;
	
	?>	
<?php
$Qus_Details="select * from student_exam_log_details where Test_Id='".$_REQUEST['Test_Id']."' and Question_Id='".$fetch_question['SLN']."' and Student_Id='".$_COOKIE['student']."'";
  $question_details=mysqli_query($con,$Qus_Details);
  
	$fetch_details=mysqli_fetch_array($question_details);
				for($i=1; $i<=$count; $i++)
				{
				
				?>
                                       
                                            <label class="custom-control custom-radio"  style="font-size:15px; color:#333333;">
                                            
                                                <input type="radio" name="radio-inline" id="Ans_Radio" value="<?php if($fetch_question['Option_'.$i]!=''){echo 'Option_'.$i; }?>" class="custom-control-input" <?php if($fetch_details['Answer']=='Option_'.$i){echo "checked";} //else if($fetch_details['Answer']==$fetch_question['Option_Image'.$i]){echo "checked";} ?>><?php if($fetch_question['Option_'.$i]!=''){ ?><span class="custom-control-label"><?php echo $fetch_question['Option_'.$i]; ?></span><?php }else{ ?>
         <span class="custom-control-label"><img src="Question-Images/<?php echo $fetch_question['Option_Image'.$i]; ?>"/></span><?php } ?>
                                            </label>
                                             <?php
					 }
					 
					 //echo $i;
					 ?>   
                                           
                                        </form>
                                    </div></div>
                                    
                                      
                                      <!------------------- navigation buttons ---------------------->
                                <!--<div class="col-xl-4 col-lg-4 col-md-3 col-sm-3 col-3" style="padding-right: 30px;">
                                <div class="sidebar-nav-fixed">
                                  <div class="card-body border-bottom" style="padding:18px 0px;">
                                                <b style="color:#333333">Legend :</b><br />
                                    		    <span class="mr-2"><img src="images/1.png" /> Answered</span>
                                                <span class="mr-2"><img src="images/3.png" /> Not Answered</span> 
                                                <span class="mr-2"><img src="images/4.png" /> Not Visited</span>
                                </div>
                                
                                <div class="question_div " id="color_div">
                                 
                                </div>
                                 
                               </div>
                              </div>-->
                                        
                                        
              <?php
$Q_Master_Sql1="select * from exam_master where Test_Id='".$_REQUEST['Test_Id']."'";
 $question_master1=mysqli_query($con,$Q_Master_Sql1);
  $Question_Count1=mysqli_num_rows($question_master1);
  $Save_Show=$Question_Count1-$fetch_question['Sequence'];
			  ?>                          
                                        
                                        
                                        
                                        </div>
                                        <div class="border-top footer" style="">
                                         
										  <input type="text" name="qus_no" id="qus_no" value=<?php echo $fetch_question['Sequence']; ?> class="form-control" style="float:left; width:50px; text-align:center;height: 34px;outline:none; padding-left: 6px;padding-right: 6px; ">
										 
										  <input name="Final_Sub" type="button" class="btn btn-success btn-sm" value="Go To" style="margin-bottom:0px;height: 34px;outline:none; padding-left: 6px;padding-right: 6px; font-size:13px;" onclick="goto()">
										  
                                           
                                            
                                            <input name="Final_Sub" type="button" class="btn btn-danger btn-sm" value="Final Submit" style="float:right; margin-left:8px; margin-bottom:0px;height: 34px;" onclick="FinalSub()">
                                           
                                          <input name="" type="button" class="btn btn-denger btn-sm" value="Save & Next" style="float:right;height: 34px; margin-left:5px" onClick="savenext()">
										  <?php
										  if($Q_sqnce>1)
										  {
											  ?>
										  <input name="" type="button" class="btn btn-denger btn-sm" value="Prev" style="float:right;height: 34px;" onClick="saveprev(<?php echo $Q_sqnce-1; ?>)">
                                          <?php
										  }
										  
										  ?>
                                          
                                        </div>
                                        <?php
										if($_REQUEST['par']!='' && $fetch_details['Answer']=='')
{
$Update_Log_Details1="update student_exam_log_details set Status='Not Answered' where Student_Id='".$_COOKIE['Student_Id']."' and Question_Id='".$fetch_question['SLN']."' and Test_Id='".$_REQUEST['Test_Id']."' and Exam_Id='".$_REQUEST['Exam_Id']."'";
mysqli_query($con,$Update_Log_Details1);
}
										?>
										
                                        
                                        
                                        