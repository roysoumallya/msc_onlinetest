<?php
include 'db_connect.php';

?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <title>IMCE | CAT TEST</title>
    
    <link rel="shortcut icon" href="assets/images/fav-icon.png" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    
    <style type="text/css">
	.card{
	margin-bottom:0px !important;
	}
	.dashboard-main-wrapper {
    min-height: 100%;
    padding-top: 0px;
    position: relative;
}
   .dashboard-content {
     padding: 0px;
   }
	.user_img{ width:100px; height:100px; border-radius:50%; border:1px solid #999999; overflow:hidden;}
    .user_img img{}
	
	.please_read{ text-align:center;
    font-size: 15px;
    color: #000;
    line-height: 23px;}
	
	body{ color:#000000; font-family:Arial, Helvetica, sans-serif; font-size:15px;}
	
	.blacktext {
     line-height: 23px;
     }
	 
	 .rightpanel {
    float: left;
    width: 24%;
    padding-right: 3px;
    padding-left: 15px;
}
    </style>
</head>

<body>
   
        
        <?php /*?><?php include('top-head.php'); ?><?php */?>
        
        
        
        
        <div class="container-fluid" style="margin:0px; padding:0px">
              
                        <div class="col-xl-12" style="padding:0px;">
                            
                            <div class="col-xl-12" style="padding:0px;">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="padding:0px;">
                                    <div class="card">
                                    <h5 class="" style="background-color:#4d8cca; text-align:center; color:#FFFFFF; font-size:18px; padding:10px 0px">Master series Mock CAT – 1 2019</h5>
                                        
                                    <div class="col-xl-12" style="padding:0px;">
                                       <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <div class="please_read" id="buttons" ><strong>Please read the following instructions carefully</strong></div>
                                        <div class="card-body" id="buttons" >
                                        
                                        <p class="blacktext"><strong><u>General Instructions:</u></strong> <br>
			                            </p>
                                        <ol>
     <li class="blacktext">Total duration of the test is 180 minutes. You will be       provided 60 minutes per section and will not be able to move from one section to another within that 60 minute window.</li>
  <li class="blacktext">A countdown timer at the top right corner of your     screen will display the time remaining for you to complete the section.  When the clock runs out, the section gets submitted by default - you are not required to end or submit your exam.</li>
  <li class="blacktext">This paper contains 100 questions divided into 3 sections. <br>
    Section 1- VARC<br>
    Section 2- LRDI<br>
    Section 3- QA</li>

  <li class="blacktext">There are two kinds of questions in the Exam, MCQ and       non-MCQ. For non-MCQ type questions you will need to type the answer using       the virtual number-board provided.</li>
  <li class="blacktext">There is only one correct answer to each question.</li>
  <li class="blacktext">You will be awarded three marks for each correct       answer.</li>
  <li class="blacktext">For the MCQ type questions each wrong answer will       attract a penalty of one mark. There will be no negative marking for the       non-MCQ type question</li>
   <li span="" class="blacktext">The question palette at the right of the screen shows one of the following statuses of each of the questions numbered:
  <table>
    <tbody>
   <tr>
     <td valign="top" class="blacktext"><img src="images/4.png" width="19" height="15"></td>
     <td class="blacktext">You have not visited the question yet.</td>
   </tr>
    </tbody>
  </table>
  <table>
    <tbody>
   <tr>
     <td valign="top" class="blacktext"><img src="images/3.png" width="18" height="15"></td>
     <td class="blacktext">You have not answered the question.</td>
   </tr>
    </tbody>
  </table>
  <table>
    <tbody>
   <tr>
     <td valign="top" class="blacktext"><img src="images/1.png" width="18" height="15"></td>
     <td class="blacktext">You have answered the question. </td>
   </tr>
    </tbody>
  </table>
  <table>
    <tbody>
   <tr>
     <td valign="top" class="blacktext"><img src="images/2.png" width="16" height="16"></td>
     <td class="blacktext">You have NOT answered the question but have marked the question for review.</td>
   </tr>
    </tbody>
  </table>
 
  <table>
    <tbody>
   <tr>
     <td width="16" valign="top" class="blacktext"><img src="images/7.png" width="18" height="18"></td>
     <td width="570" class="blacktext"><span class="blacktext" style="LIST-STYLE-TYPE: none">You have answered the question but marked it for review.</span></td>
   </tr>
    </tbody>
  </table>
   </li>
   <i><br>
   <font color="red">If an answer is selected for a question that is Marked for Review, the answer will be considered in the final evaluation.</font></i>
 <p class="blacktext"><br>
  <b><u>Navigating to a question : </u></b></p>
 <ol start="8">
   <li><span class="blacktext">To select a question to answer, you can do one of the following:
  </span>
  <ol type="a">
    <li class="blacktext">Click on the question number on the question palette at the right of
   your screen to go to that numbered question directly. Note that using
   this option does NOT save your answer to the current question. </li>
    <li class="blacktext">Click on Save and Next to save answer to current question and to go to the next question in sequence.</li>
    <li class="blacktext">Click on Mark for Review and Next to save answer to current
   question, mark it for review, and to go to the next question in
   sequence.</li>
  </ol>
   </li>
 <li class="blacktext">You can view the entire paper by clicking on the <b>Question Paper</b> button.</li>
 </ol>

<p class="blacktext"><br>
  <b><u>Answering questions : </u></b></p>
 <ol start="10">
   <li><span class="blacktext">For multiple choice type question :
	 </span>
	 <ol type="a">
	   <li class="blacktext">To select your answer, click on one of the option buttons</li>
	   <li class="blacktext">To change your answer, click the another desired option button</li>
	   <li class="blacktext">To save your answer, you MUST click on <b>Save &amp; Next</b></li>
	   <li class="blacktext">To deselect a chosen answer, click on the chosen option again or click on the <b>Clear Response</b> button.</li>
	   <li class="blacktext">To mark a question for review click on <b>Mark for Review &amp; Next</b>. <font color="red"><i>If an answer is selected for a question that is Marked for Review, the answer will be considered in the final evaluation. </i></font></li> 
	 </ol>
   </li>
   <li><span class="blacktext">For the non-MCQ type questions :
	 </span>
	 <ol type="a">
	     <li class="blacktext">Use the number-board present on the screen to type        your answer</li>
		<li class="blacktext">Ensure that the answer typed is correct since even a decimal point        might change your answer<br>
		</li>
		<li class="blacktext">Do not provide any space between numbers or alphabets. For example if        the answer to a question is 153, then do not type 1 5 3.<br>
		</li>
		<li class="blacktext">If you encounter a non-MCQ typeParajumble and its correct order is: 4th        statement followed by the 3rd statement followed by 2nd        statement and then the 1st statement your answer should be        4321(using the number board)<br>
		</li>
	   <li class="blacktext">To mark a question for review click on <b>Mark for Review &amp; Next</b>. <font color="red"><i>If an answer is selected for a question that is Marked for Review, the answer will be considered in the final evaluation. </i></font></li> 
	 </ol>
   </li>
   <li class="blacktext">To change an answer to a question, first select the question and then click on the new answer option followed by a click on the <b>Save &amp; Next</b> button.</li>
   <li class="blacktext">Questions that are saved or marked for review after answering will ONLY be considered for evaluation.</li>
 </ol>
 <p class="blacktext"><br>
  <b><u>Navigating through sections : </u></b></p>
 <ol start="14">  <!-- <ol start="13"> -->
       <li class="blacktext">At any point in time you will only be able to see the        questions of the section that you are currently working on.</li>
    <li class="blacktext">You will not be able to freely navigate between        sections.</li>
    <li class="blacktext">You can move the mouse cursor over the section names        to view the status of the questions for that section.<br>
    </li>
 </ol>


		 </ol>
                                   
            
<div class="rightpanel"><table width="98%" border="0" cellspacing="0" cellpadding="0">
  <tbody><tr>
    <td width="40%" rowspan="4" align="center" valign="middle"><img src="images/NewCandidateImage.jpg" width="80" height="80"></td>
    <td width="60%">&nbsp;</td>
  </tr>
  <tr>
    <td class="blacktext" colspan="2"><font color="red">Total Time: 180 mins<br> Active Sectional Time Left: 60mins</font></td>
  </tr>
  <tr>
    <td class="blacktext"><em>Candidate</em></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
    </tbody></table>
</div>    
            
                                <div style="float:left; width:100%;">
	                                   <form method="post"> 
                                       <input name="Test_Id" id="Test_Id" type="hidden" value="<?php echo base64_decode($_REQUEST['T_Id']); ?>">
                                        
                                        <div class="card-body" style="padding-top:10px !important; padding-left:40px !important; padding-bottom:10px !important;">
                                           
                                             <label class="custom-control custom-checkbox custom-control-inline">
                                             <input name="ChkTerm" type="checkbox" checked class="custom-control-input" value="1" required><span class="custom-control-label">The computer provided to me is in proper working condition. I have read and understood the instructions given above.</span>
                                             </label>
                                          
                                        </div>
                                         
                                        <div class="card-body" style="text-align:center;">
                                        <input id="Ready" name="Ready" type="submit" class="" value="Resume My Test" style="margin-left:8px;" >            
										</div>
                                        
                                        </form>
                                </div>        
                                                                   
          </div>
       </div>
    </div>


                                        
                                         
                                    
                                        
                                        
                                        
                                    </div>
                                </div>
                            </div>
          
                        </div>
        
        </div>
 
            <!-- footer -->
            <!-- ============================================================== -->
            <!--<div class="footer" style="bottom:0; position:fixed;">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            Copyright &copy; 2019 IMCE. All rights reserved. 
                        </div>
                        
                    </div>
                </div>
            </div>-->
   
    <!-- ============================================================== -->
    <!-- Optional JavaScript -->
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <script src="assets/libs/js/main-js.js"></script>
</body>
   <?php
  if(isset($_REQUEST['Ready']))
  {
	
	  
	 	$loginReg_sql="select SLN,Answer from question_master where Test_Id='".$_REQUEST['Test_Id']."' and Active='Yes' order by Sequence";
		$loginReg_query=mysqli_query($con,$loginReg_sql);
		$E_Id=GenerateExamId($con);
		$i=1;
		while($FetchReg=mysqli_fetch_array($loginReg_query))
		{
			$InsertDetails="insert into student_exam_log_details(Student_Id,Test_Id,Question_Id,Exam_Id,Original_Answer) values('".$_COOKIE['Student_Id']."','".$_REQUEST['Test_Id']."','".$FetchReg['SLN']."','".$E_Id."','".$FetchReg['Answer']."')";
			 mysqli_query($con,$InsertDetails);
			 $i++;
		}
		
		
	  $InsertMaster="insert into student_exam_log_master(Exam_Id,Test_Id,Student_Id,Total_Question,Language,Start_Time,Exam_Date) values('".$E_Id."','".$_REQUEST['Test_Id']."','".$_COOKIE['Student_Id']."','".$i."','".$_REQUEST['Lang']."','".date('H:i:s')."','".date('Y-m-d H:i:s')."')";
	   mysqli_query($con,$InsertMaster);
	   ?>
	   <script>
	  window.location.href='exam.php?E_Id=<?php echo base64_encode($E_Id); ?>';
	  </script>
      <?php
	  
  }
  ?>  
</html>