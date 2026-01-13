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
 $Q_Master_Sql="select * from demo_exam_master where Test_Id='".$_REQUEST['Test_Id']."' and Sequence='".$Q_sqnce."'";
 $question_master=mysqli_query($con,$Q_Master_Sql);
  $Question_Count=mysqli_num_rows($question_master);
  $fetch_question=mysqli_fetch_array($question_master);
  
  $total_qus=mysqli_query($con,"select * from demo_exam_master where Test_Id='".$_REQUEST['Test_Id']."'");
  ?>  
  <input name="Sqnc" id="Sqnc" type="hidden" value="<?php echo $Q_sqnce?>">
<h5 class="card-header" style="background-color: #4d8cca; color:#FFFFFF;">
Question No : <?php echo $fetch_question['Sequence']; ?> of <?php echo mysqli_num_rows($total_qus); ?></h5>
                                        
                                        <div class="row" style="padding:0px;"> 
										
                                      <!---------------------- Qustion Options ----------------------->
                                     
                                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-8" style="border-left:1px solid #eae9e9; padding-right:0">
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
                                        <div class="col-xl-4 col-lg-4 col-md-3 col-sm-3 col-3" style="padding-right: 30px;">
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
                              </div>
                                        
                                        
              <?php
			  $Q_Master_Sql1="select * from demo_exam_master where Test_Id='".$_REQUEST['Test_Id']."'";
 $question_master1=mysqli_query($con,$Q_Master_Sql1);
  $Question_Count1=mysqli_num_rows($question_master1);
  $Save_Show=$Question_Count1-$fetch_question['Sequence'];
			  ?>                          
                                        
                                        
                                        
                                        </div>
                                        <div class="card-body border-top" style="padding-top:10px !important; padding-bottom:10px !important;">
                                         
                                           
                                            
                                            <input name="Final_Sub" type="button" class="btn btn-primary btn-sm" value="Final Submit" style="float:right; margin-left:8px; margin-bottom:10px;" onclick="FinalSub()">
                                            <?php
											if($Save_Show==0)
											{
											?>
                                          <input name="" type="button" class="btn btn-primary btn-sm" value="SAVE" style="float:right;" onClick="savenext('','Last')">
                                          <?php
										  }
										  else
										  {
										  ?>
                                          <input name="" type="button" class="btn btn-denger btn-sm" value="Save & Next" style="float:right;" onClick="savenext()">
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
										
                                        
                                        
                                        