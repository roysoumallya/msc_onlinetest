 <p class="blacktext"><strong><u>পরীক্ষার নিয়মাবলী :</u></strong> <br>
			                            </p>
  <ol style="padding-left:15px;">
      
  <li class="blacktext">প্রতিটি  MCQ ধর্মী  প্রশ্নে ১ নম্বর করে।  </li>
  <li class="blacktext">  প্রতিটি MCQ প্রশ্নের নীচে  চারটি  করে Option থাকবে। উত্তরের  option-এর  পাশে  থাকা Radio button ট্যাপ / ক্লিক  করলে  পাশের  ছবির  মতো তা লক হয়ে যাবে
  <img src="images/intro/ins1.jpg" />
  </li>
  <li class="blacktext">উত্তরের option এর নিচে তিনটি button দেখা যাবে  <img src="images/intro/ins2.jpg" />
   <ol type="i" style="padding-left: 15px;">  
   <li span="" class="blacktext">সঠিক উত্তর  দেবার  পরে পরবর্তী  প্রশ্নে যাবার জন্য <img src="images/intro/ins3.jpg" /> - তে ট্যাপ / ক্লিক  করতে হবে</li> 
   <li span="" class="blacktext">আগের প্রশ্নে ফেরত যাবার জন্য  <img src="images/intro/ins4.jpg" /> -তে ট্যাপ / ক্লিক  করতে হবে</li> 
   <li span="" class="blacktext">সব  উত্তর দাওয়া হয়ে গেলে / পরীক্ষা শেষ করতে চাইলে  <img src="images/intro/ins5.jpg" /> –তে  ট্যাপ / ক্লিক  করতে হবে।  </li> 
   </ol>
  </li>
   
   <li span="" class="blacktext">এছাড়া নির্দিষ্ট কোনো প্রশ্নে যেতে হলে <img src="images/intro/ins6.jpg" /> - তে প্রশ্নের নম্বর  type করে Goto তে  press করলে সেই নির্দিষ্ট প্রশ্নে যাওয়া যাবে।  </li> 
   <li span="" class="blacktext">পরীক্ষার  সময় শেষ হয়ে গেলে অথবা  <img src="images/intro/ins5.jpg" /> - তে প্রেস করে পরীক্ষা শেষ হলে নিচের ছবির মতো স্ক্রিন দেখা যাবে।  
   <img src="images/intro/ins7.jpg" class="fl_img"/>
   <ol type="i" style="padding-left: 15px;"> 
    <li span="" class="blacktext" style="color:red">দৃষ্টব্যঃ- কম্পিউটারের ক্ষেত্রে web browser এর Back Button প্র্রেস করা হলে বা বন্ধ করা হলে বা মোবাইলের ‘Back’ button <img src="images/intro/ins8.jpg" width="200px"/> প্রেস করা হলে পরীক্ষা বন্ধ হয়ে নিজে থেকে ‘Final Submit’ হয়ে যাবে  এবং পুনরায় পরীক্ষা দেওয়া যাবে না।  </li>
	</ol> 
	</li>
   
   <li span="" class="blacktext">Final Submission button ক্লিক  করলে নিচের ছবির মতো নোটিফিকেশন আসবে। 
   <img src="images/intro/ins9.jpg" class="fl_img" />  
   <ol type="i" style="padding-left: 15px;"> 
   <li span="" class="blacktext">ভুলবশত final submission button এ ক্লিক হয়ে থাকলে Cancel এ ক্লিক করে পরীক্ষা জারি রাখা যাবে। </li> 
   <li span="" class="blacktext">পরীক্ষা শেষ  করতে চাইলে OK বাটনে ক্লিক করে পরীক্ষা শেষ করলে নিচের ছবির মতো নোটিফিকেশন আসবে এবং এই Alart box এর OK বাটনে ক্লিক করলে পরীক্ষা শেষ হয়ে যাবে। এই পরীক্ষা পুনরায় আর দেওয়া যাবে না।
   <img src="images/intro/ins10.jpg" class="fl_img"/>  
   </li> 
   </ol> 
	</li>
    
   </ol>
                        
            
                                <div style="float:left; width:100%;">
	                                   <form method="post"> 
                                       <input name="Test_Id" id="Test_Id" type="hidden" value="<?php echo base64_decode($Fetch_Test['SLN']); ?>"> 
                                         
                                        <div class="card-body" style="text-align:center;">
                                        <input id="Ready" name="Ready" type="submit" class="btn btn-success" value="Start Test" style="margin-left:8px;">            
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
	$chk_exm=mysqli_query($con,"select * from student_exam_log_master where Test_Id='".$_REQUEST['tid']."' and Student_Id='".$_COOKIE['student']."'");
	  if(mysqli_num_rows($chk_exm)==0)
	  {
	 	 $loginReg_sql="select * from exam_master where Test_Id='".$_REQUEST['tid']."' order by Sequence";
		$loginReg_query=mysqli_query($con,$loginReg_sql);
		
		$i=1;
		while($FetchReg=mysqli_fetch_array($loginReg_query))
		{
			 $InsertDetails="insert into student_exam_log_details(Student_Id,Test_Id,Question_Id,Original_Answer) values('".$_COOKIE['student']."','".$_REQUEST['tid']."','".$FetchReg['SLN']."','".$FetchReg['Correct']."')";
			 mysqli_query($con,$InsertDetails);
			 $i++;
		}
		$end_time=date('H:i:s',strtotime($Fetch_Test['Start_Time']."+ ".$Fetch_Test['Duration']. "minute"));
		$tot_qes=$i-1;
	  $InsertMaster="insert into student_exam_log_master(Test_Id,Student_Id,Total_Question,Start_Time,End_Time) values('".$_REQUEST['tid']."','".$_COOKIE['student']."','".$tot_qes."','".date('H:i:s')."','".$end_time."')";
	   mysqli_query($con,$InsertMaster);
	   ?>
	   <script>
	  window.location.href="exam.php?tid=<?php echo $_REQUEST['tid']; ?>";
	  </script>
      <?php
	  }
	  else
	  {
		 ?>
	   <script>
	   alert("You are alredy appeared in this exam");
	  window.location.href='dashboard.php';
	  </script>
      <?php  
		  
	  }
  }
  ?>  
</html>