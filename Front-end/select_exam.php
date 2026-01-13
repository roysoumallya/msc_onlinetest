<?php
include 'db_connect.php';
$login_sql="select * from register_db where Email_Id='".$_COOKIE['user']."' and Active='Yes'";
	$login_query=mysqli_query($con,$login_sql);
	$FetchUser=mysqli_fetch_array($login_query);
	if(mysqli_num_rows($login_query)==0)
	{
		?>
<script>
window.location.href='logout.php';
</script>
<?php
	}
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
    <link rel="stylesheet" href="assets/vendor/bootstrap-select/css/bootstrap-select.css">
	
	<style>
	.btn-primary.disabled, .btn-primary:disabled {
    color: #797979;
    background-color: #cacaca;
    border-color: #d8d8da;
	}
	</style>
    <script>
function GetEntrance()
{

var course_Id=$("#course_Id").val();
//alert(course_Id);
		$.ajax({
			url:'ajax_get_entrance.php',
			data:'course_Id=' + course_Id,
			type: 'POST',
			success:function(f)
			{
			 //alert(f);
				
			 $("#Ent_Id").html(f);
				
			}
		
		});	
	
}
</script>
<!--<script>
function ExamStrat(Par)
{

var course_Id=$("#course_Id").val();
//alert(course_Id);
		$.ajax({
			url:'ajax_start_exam.php',
			data:'Par=' + Par,
			type: 'POST',
			success:function(f)
			{
			 //alert(f);
				
			 $("#Ent_Id").html(f);
				
			}
		
		});	
	
}
</script>-->
<script>
function GetDivTest()
{

var course_Id=$("#course_Id").val();	
	var Entrance_Id=$("#Entrance_Id").val();
	  //alert(course_Id);
			if(course_Id=="")
		   {
			   $('#course_Id').css('border-color','#FF0000');
			   var err=1
			// alert(123);
		   }

		   if(Entrance_Id=="")
		   {
				$('#Entrance_Id').css('border-color','#FF0000');
				 var err=1
			  
		   }
		    		   
			 if(err==1)
   			{
				return false;
  			 }
			else
			{
		$.ajax({
			url:'start_exam.php',
			data:'course_Id=' + course_Id + '&Entrance_Id=' + Entrance_Id,
			type: 'POST',
			success:function(f)
			{
			 //alert(f);
				
			 $("#Test_Details").html(f);
				
			}
		
		});	
	}
}

</script>
<script>
function ActiveColour(per)
{
   $('#'+per).css('border','');
}
</script>


</head>

<body>
 
    <div class="dashboard-main-wrapper">
 
        
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="javascript: void(0);"><img src="assets/images/logo1.png" width="110"></a>
                <div class="border-left" style="padding:20px;">Welcome, <span><?php echo $FetchUser['Reg_Name']; ?></span></div>
                 
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        
                    <li class="nav-item dropdown nav-user">
                      <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <img src="IMCE-Exam-Backend/images/a.jpg" alt="" class="user-avatar-md rounded-circle"> &nbsp;My Account &nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i>&nbsp; &nbsp;</a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"><?php echo $FetchUser['Reg_Name']; ?> </h5>
                                    
                                </div>
                                <a class="dropdown-item" href="#"><i class="fas fa-user mr-2"></i>Profile</a>
                                <a class="dropdown-item" href="logout.php"><i class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
                
            </nav>
        </div>
  
 
        
        <style>
        .user_img{ width:100px; height:100px; border-radius:50%; border:1px solid #999999; overflow:hidden;}
		.user_img img{}
		
	 
    	
		.bootstrap-select:not([class*="col-"]):not([class*="form-control"]):not(.input-group-btn) { width:100% !important; }
		.btn {  font-size: 14px; padding: 7.5px 16px !important;  border-radius: 2px;}
		
    </style>

        
 
        <div class="dashboard-wrapper" style="margin-left:0px;">
            <div class="container-fluid dashboard-content">
               
               <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="padding:0px 15px;">
                        <div class="row" style="margin-bottom:0px;">
                            <h2 class="pageheader-title">SELECT YOUR EXAM</h2>
                        </div>
                    </div>
                          <div class="row">
                             
                              
                              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                           		 <div class="card">
                                      <!--<h5 class="card-header">Striped Table</h5>-->
                                      <div class="card-body">
                                        <table class="table table-striped">
                                            <thead>
                                             
                                                <tr  align="center">
                                                    <th scope="col" align="center">SLN</th> 
                                                    <th scope="col" align="center">Test Name</th>
                                                     <th scope="col" align="center">Subject</th>
                                                      <th scope="col" align="center">Date</th>
                                                    <th scope="col" align="center">Time</th>
                                                    <th scope="col" align="center">Duration</th> 
                                                    <th scope="col" align="center">Total Score</th> 
                                                    <th scope="col" align="center">Action</th>
                                                    		
                                                </tr>
                                               
                                            </thead>
                                            <tbody>
                                            <?php
										$Cus_sql="select * from test_master where Course_Id='".$_REQUEST['course_Id']."' and Entrance_Id='".$_REQUEST['Entrance_Id']."' and Active='Yes' order by Entry_Date desc";
										$Cus_qry=mysqli_query($con,$Cus_sql);
										if(mysqli_num_rows($Cus_qry)>0)
										{
										$i=1;
										while($Cus_Fetch=mysqli_fetch_array($Cus_qry))
										{
										 $Course_Details=mysqli_fetch_array(mysqli_query($con,"select Course_Name from course_master where SLN='".$_REQUEST['course_Id']."'"));
										$Entrance_Details=mysqli_fetch_array(mysqli_query($con,"select Entrance_Exam_Name from entrance_master where SLN='".$_REQUEST['Entrance_Id']."'"));
											  									
										?>
                                                <tr>
                                                    <td align="center"><?php echo $i; ?></td> 
                                                    <td align="center"><?php echo $Course_Details['Course_Name']; ?></td>
                                                    <td align="center"><?php echo $Entrance_Details['Entrance_Exam_Name']; ?></td>
                                                    <td align="center"><?php echo $Cus_Fetch['Test_Name']; ?></td>
                                                    <td align="center"><?php echo $Cus_Fetch['Total_Time']; ?> Min</td>
                                                    <td align="center"><?php echo $Cus_Fetch['No_Of_Question']; ?></td>
                                                    <td align="center"><?php echo $Cus_Fetch['Total_Score']; ?></td>
                                                    
                                                    <td align="center">
													
													<a href="javascript:void(0)" onclick="window.open('general-instruction.php?T_Id=<?php echo base64_encode($Cus_Fetch['SLN']); ?>','popUpWindow','height=700,width=1400,left=10,top=0,toolbar=no,scrollbars=yes,menubar=no'); return false;" class="btn btn-outline-success btn-xs">Start Exam</a></td>
                                                    
                                                </tr>
                                                 <?php
												 $i++;
                                                }
											}
											else
											{
                                                ?>
                                              <td align="center" colspan="8" style="color:#FF0000">No data found. Please select another course or entrance.</td>
                                              <?php
											 }
											  ?>  
                                            </tbody>
                                        </table>
                                      </div>
                                  </div>
                       		  </div> 
                              
                              
                              
                          </div>
                          
                       
                          
           </div>
       </div>
 
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <div class="footer" style="bottom:0; position:fixed;">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            Copyright &copy; 2020. All rights reserved. 
                        </div>
                        
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- end footer -->
            <!-- ============================================================== -->
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- end main wrapper -->
    <!-- ============================================================== -->
    <!-- Optional JavaScript -->
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <script src="assets/libs/js/main-js.js"></script>
    <script src="assets/vendor/bootstrap-select/js/bootstrap-select.js"></script>
</body>
 
</html>