<?php
include 'db_connect.php';
if($_COOKIE['student']=='')
{
	?>
	<script>
	window.location.href="logout.php"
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
    
    <title></title>
    
    <link rel="shortcut icon" href="assets/images/fav-icon1.png" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-select/css/bootstrap-select.css">
 

    <style type="text/css">
	.card{
	margin-bottom:0px !important;
	}
	</style>
	<style>
	.user_img{ width:100px; height:100px; border-radius:50%; border:1px solid #FFF; overflow:hidden;}
	.user_img img{}
	
	.nav-tabs {
    border-bottom: 0px solid #dee2e6;
    padding: 15px;
    background: #FFF;
	}
	.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
    background-color: #20c0f3 !important;
    border-color: #20c0f3;
    color: #fff !important;
	border-radius: 50px;
	}
	
	.nav-tabs .nav-link {
    border-radius: 50px;
	margin-right:8px; 
    background-color: #f5f5f5;
	}
	.tab-outline .nav-tabs .nav-link:focus, .nav-tabs .nav-link:hover {
    border-color: transparent; 
}
	
	.nav-tabs .nav-link:hover{
    background-color: #f5f5f5;
	}
	
	.table thead th, .table th { 
    font-size: 15px;
	}
	.table td, .table th {
		padding: 15px 10px;
	}
	
	.bdr_bt label{ margin-bottom:0px;}
	.bdr_bt{ 
    border-top: 1px solid #e0e0e0;
	padding:10px;
	}
	
	.dashboard-content {
    padding: 40px 30px 60px 30px;
	}
	.table thead {
    background-color: #f8f9fa;
	}
	label{ margin-bottom: 0;}
	.txt-des{ font-size:20px; color:#ffc61b;}
	
	.sidebar-nav-fixed {
		height:74vh;
}
	</style>
	
	  <style> 
		.bootstrap-select:not([class*="col-"]):not([class*="form-control"]):not(.input-group-btn) { width:100% !important; }
		.btn {  font-size: 14px; padding: 7.5px 16px !important;  border-radius: 2px;}
	    .navbar-mob{ display:none;}
	@media only screen and (max-width:1024px){
		.sidebar-nav-fixed {
				height: auto; 
			} 
			.navbar-brand{ 
			display:none;
			}
	}	
	@media only screen and (max-width:767px){
		.sidebar-nav-fixed {
				height: auto;
			}
			.dashboard-content {
				padding:40px 20px 60px;
			}
			.navbar-brand{ 
			display:none;
			}
			.txt-des{ font-size:18px; }
			.navbar-right-top .nav-item .nav-link{ width:48%; display: inline-block; text-align: right; padding-right:0px;}
			.navbar-mob{ width: 50%; display: inline-block;}
	}
    </style>



   
</head>

<body> 
     <div class="dashboard-main-wrapper">
 
        
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="javascript: void(0);"><img src="assets/images/logo1.png" width="300"></a>
                 
                 
                <div class="navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        
                    <li class="nav-item dropdown nav-user">
					 <a class="navbar-mob" href="javascript: void(0);"><img src="assets/images/logo1.png" width="200" style="margin-left:5px;"></a>
                      <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      My Account &nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i>&nbsp; &nbsp;</a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <!--<div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"><?php echo $FetchUser['Reg_Name']; ?> </h5>
                                    
                                </div>--> 
                                <a class="dropdown-item" href="logout.php"><i class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
                
            </nav>
        </div>
		 
        <div class="dashboard-wrapper" style="margin-left:0px;">
            <div class="container-fluid dashboard-content" style="margin-bottom:50px;">
               
                                        
    
                    <div class="row">
					   
					   <?php
						$loginReg_sql="select * from student_master where SLN='".$_COOKIE['student']."'";
						$loginReg_query=mysqli_query($con,$loginReg_sql);
						$FetchReg=mysqli_fetch_array($loginReg_query);
						?> 
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-12 col-12">
                          <div class="sidebar-nav-fixed card">
                               
                               <div class="card-body border-bottom">
                                  
                                      <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" align="center">
                                      <div class="user_img"><img src="images/a.png" width="100%" /></div>
                                      </div>	
                                      
                                      <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" align="center" style="padding:10px;">
                                      <label>Welcome </label><label>, <?php echo $FetchReg['Name']; ?> </label>
                                      </div>

									  <div class="col-md-12 bdr_bt" align="center">
									  <label>Name : </label><span> <?php echo $FetchReg['Name']; ?></span>
									  </div>
									  <div class="col-md-12 bdr_bt" align="center">
									  <label>Center : </label><span> <?php echo $FetchReg['Center']; ?></span>
									  </div>
									  <div class="col-md-12 bdr_bt" align="center">
									  <label>Mobile : </label><span> <?php echo $FetchReg['Mobile']; ?></span>
									  </div>
                               </div>
                          
                            </div>
                        </div>
						
						
                        <div class="col-xl-9 col-lg-9 col-md-8 col-sm-12 col-12">
                            
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								 
								<div class="row"> 
								
								 <div class="col-md-12">
								 
								 <div class="card card-table mb-2">
								<?php
								
								
								$chk_test=mysqli_fetch_array(mysqli_query($con,"select * from test_master where Test_Date='".date('Y-m-d')."' and Active='1'"));								
								if($chk_test['Test_Name']!='')
								{
									$Subject=mysqli_fetch_array(mysqli_query($con,"select Subject from subject_master where SLN='".$chk_test['Subject_Id']."'"));
									
									
								?>	
<input type="hidden" id="exam_date"  value="<?php echo date("m-d-Y",strtotime($chk_test['Test_Date'])); ?>"/>	
<input type="hidden" id="exam_time"  value="<?php echo date("H:i:s",strtotime($chk_test['Start_Time'])); ?>"/>							
								<div class="card-body row">
									<div class="col-lg-3 col-6"><label>Today's Test</label><p class="txt-des"><?php echo $chk_test['Test_Name']; ?></p></div>
									<?php
									if(date('H:i:s',strtotime($chk_test['Start_Time']."+ ".$chk_test['Duration']. "minute"))>=date('H:i:s'))
									{
									?>
									<div class="col-lg-3 col-6"><label>Test Start In</label><p class="txt-des" id="showtime"></p></div>
									<?php
								}
								else
								{
								?>
								<div class="col-lg-3 col-6"><label>Test Start In</label><p class="txt-des" >Exam Conducted </p></div>
								<?php
								}
								?>
									<div class="col-lg-3 pt-3 pt-md-0 d-flex"><a href="general-instruction_start.php?tid=<?php echo $chk_test['SLN']; ?>" class="m-auto"><button class="btn btn-info">General Instructions</button></a></div>
									
									
						<div class="col-lg-3 col-12 pt-3 pt-md-2 text-center" style="display:none;" id="org_btn"><a href="general-instruction.php?tid=<?php echo $chk_test['SLN']; ?>" class="m-auto"><button class="btn btn-success">Start Test</button></a></div>
								
							<div class="col-lg-3 col-12 pt-3 pt-md-2 text-center" id="dis_btn"><button class="m-auto btn btn-geay" disabled>Start Test</button></div>
								
								</div>
								<?php
								}	
								?>	
								</div>
								 
								<div class="card-body row py-3">	
									<h2 class="mb-0">Exam List</h2>
								</div>
									
									<div class="appointment-tab">
									
										<!-- Appointment Tab -->
										<ul class="nav nav-tabs">
											<li class="nav-item">
												<a class="nav-link active" href="#upcoming-appointments" data-toggle="tab">Upcoming Exam</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#today-appointments" data-toggle="tab">Past Exam</a>
											</li> 
										</ul>
										<!-- /Appointment Tab -->
										
										<div class="tab-content">
										
											<!-- Upcoming Appointment Tab -->
											<div class="tab-pane show active" id="upcoming-appointments">
												<div class="card card-table mb-0">
													<div class="card-body p-0">
														<div class="table-responsive">
															<table class="table table-hover table-center mb-0" style="white-space: nowrap;">
																<thead>
																	<tr>
																		<th>Test Name</th> 
																		
																		<th>Exam Date & Time</th> 
																		<th></th>
																	</tr>
																</thead>
																<tbody>
																<?php
 $Test_Sql="select * from test_master where Active='1' and Test_Date>'".date('Y-m-d')."' order by Test_Date Desc";
$Test_Qry=mysqli_query($con,$Test_Sql);

while($Fetch_upcoming_Test=mysqli_fetch_array($Test_Qry))
{
	?> 
																	<tr>
																		<td>
																	    <?php echo $Fetch_upcoming_Test['Test_Name']; ?>
																		</td> 
																		
																		<td><?php echo date('d-M-Y',strtotime($Fetch_upcoming_Test['Test_Date'])) ?> <span class="d-block text-info"><?php echo date('h:i a',strtotime($Fetch_upcoming_Test['Start_Time'])) ?> </span></td> 
																		<td class="text-center"> 
																			<a><button class="btn btn-sm bg-success-light">
																				Not Available
																				</button>  </a>
																		</td>
																	</tr>
																	 <?php
 $i++;
 }
 
 ?>  
																</tbody>
															</table>		
														</div>
													</div>
												</div>
											</div>
											<!-- /Upcoming Appointment Tab -->
									   
											<!-- Today Appointment Tab -->
											<div class="tab-pane" id="today-appointments">
												<div class="card card-table mb-0">
													<div class="card-body p-0">
														<div class="table-responsive">
															<table class="table table-hover table-center mb-0" style="white-space: nowrap;">
																<thead>
																	<tr>
																		<th>Test Name</th> 
																		
																		<th>Exam Date & Time</th> 
																		<th></th>
																	</tr>
																</thead>
																<tbody>
																<?php
 $Test_Sql1="select * from test_master where Active='1' and Test_Date<'".date('Y-m-d')."' order by Test_Date Desc";
$Test_Qry1=mysqli_query($con,$Test_Sql1);
if(mysqli_num_rows($Test_Qry1)>0)
{
while($Fetch_past_Test=mysqli_fetch_array($Test_Qry1))
{
	?> 
																	<tr>
																		<td>
																	     <?php echo $Fetch_past_Test['Test_Name']; ?>
																		</td> 
																		
																		<td><?php echo date('d-M-Y',strtotime($Fetch_past_Test['Test_Date'])) ?> <span class="d-block text-info"><?php echo date('h:i a',strtotime($Fetch_past_Test['Start_Time'])) ?></span></td> 
																		<td class="text-center"> 
																			<button class="btn btn-sm bg-success-light">
																				 Conducted
																			</button>
																			
																			 
																		</td>
																	</tr>
																	 <?php
 $i++;
 }
}
else{
 ?> 
 <td colspan="3" style="text-align:center">No Data Found</td>
 <?php
}
 ?>
																</tbody>
															</table>		
														</div>
													</div>	
												</div>	
											</div>
											<!-- /Today Appointment Tab -->
											
										</div>
									</div>
								</div>
                                       
                                    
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
                            Copyright &copy;  2020. All rights reserved. 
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
     
   
     
	<script>
// Set the date we're counting down to
var d=$("#exam_date").val();
var t=$("#exam_time").val();
var dt=d+" "+t;
var countDownDate = new Date(dt).getTime();

// Update the count down every 1 second
var x = setInterval(function() {

  // Get today's date and time
  var now = new Date().getTime();
    
  // Find the distance between now and the count down date
  var distance = countDownDate - now;
    

if (distance < 0) {
      
    //clearInterval(x);
	//window.location.href="dashboard.php";
	$("#org_btn").show();
	$("#dis_btn").hide();
    document.getElementById("showtime").innerHTML = "Exam Going On";
  }    
  // Time calculations for days, hours, minutes and seconds
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
  if (distance > 0) {
      
  // Output the result in an element with id="demo"
  document.getElementById("showtime").innerHTML = hours + "h "
  + minutes + "m " + seconds + "s ";
  }
    //alert(distance);
  // If the count down is over, write some text 
  
}, 1000);
</script> 

</body>
 
</html>