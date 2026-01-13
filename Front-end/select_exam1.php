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
    <link rel="stylesheet" href="assets/vendor/bootstrap-select/css/bootstrap-select.css">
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
                <a class="navbar-brand" href="javascript: void(0);"><img src="assets/images/logo.png" width="110"></a>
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
  
  
        <div class="dashboard-wrapper" style="margin-left:0px;">
            <div class="container-fluid dashboard-content">
               
               <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="padding:0px 15px;">
                        <div class="row border-bottom" style="margin-bottom:10px;">
                            <h2 class="pageheader-title">SELECT YOUR EXAM</h2>
                        </div>
                    </div>
                          <div class="row">
                             
                              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                    <div class="card">
                                        
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-2 "> 
                                        <div class="form-row">
                                          
                                           <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 mb-2 card-body">
                                              <h5 class="card-title">Select course</h5>
                                                <select class="selectpicker show-tick" id="course_Id" name="course_Id" onFocus="ActiveColour('course_Id')" onChange="GetEntrance()">
                                                    <option value="">Choose course</option>
                                                    <?php
												 $Test_Sql="select * from course_master where Active='Yes' order by sequence";
												 $Test_Qry=mysqli_query($con,$Test_Sql);
												 while($Fetch_Test=mysqli_fetch_array($Test_Qry))
												 {
												 ?>
                                                 	<option value="<?php echo $Fetch_Test['SLN']; ?>"><?php echo $Fetch_Test['Course_Name']; ?></option>
                                                 <?php
												 }
												 ?>
                                                </select>
                                            </div>
                                            
                                           <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 mb-2 card-body" id="Ent_Id">
                                              
                                            </div>
                                            
                                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 mb-2 card-body">
                                            <h5 class="card-title">&nbsp; </h5>
                                            <input autocomplete="off"  name="submit" type="submit" class="btn btn-primary btn-sm" value="NEXT &rarr;" style="float:right;" onClick="GetDivTest()">
                                            </div>
                                           <!--<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 mb-2 card-body">
                                              <h5 class="card-title">Select Subject</h5>
                                                <select class="selectpicker show-tick" id="course_Id" name="course_Id" onChange="GetEntrance()" onFocus="ActiveColour('course_Id')">
                                                    <option value="">Select Subject</option>
                                                    <?php
												 $Test_Sql="select * from course_master where Active='Yes' order by sequence";
												 $Test_Qry=mysqli_query($con,$Test_Sql);
												 while($Fetch_Test=mysqli_fetch_array($Test_Qry))
												 {
												 ?>
                                                 	<option value="<?php echo $Fetch_Test['SLN']; ?>"><?php echo $Fetch_Test['Course_Name']; ?></option>
                                                 <?php
												 }
												 ?>
                                                </select>
                                            </div>-->     
                                             
                                        </div>    
                                        </div>
                                        
                                        <!--<div class="card-body border-top">
                                           
                                    
                                      </div>-->
                                        
                                    </div>
                              </div>
                              
                              
                              
                          </div>
                          
                          
                          <div class="row" id="Test_Details">
                               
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
                            Copyright &copy; 2019 IMCE. All rights reserved. 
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