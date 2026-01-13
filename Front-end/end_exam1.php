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
    <link rel="stylesheet" href="../assets/vendor/bootstrap-select/css/bootstrap-select.css">
    
    
    
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    
    
    <!------------------------Fancybox---------------------------------->
  
	<script type="text/javascript" src="source/jquery.fancybox.pack.js"></script>
	<link rel="stylesheet" type="text/css" href="source/jquery.fancybox.css" media="screen" />

	<style type="text/css">
        .fancybox-custom .fancybox-skin {
            box-shadow: 0 0 50px #222;
        }
    </style> 
 
	<script>
    $(document).ready(function() {
        $(".various123").fancybox({
            maxWidth	: 380,
            maxHeight	: 430,
            fitToView	: true,
            width		: '100%',
            height		: '100%',
            autoSize	: false,
            closeClick	: false,
            openEffect	: 'none',
            closeEffect	: 'none',
          
        });
        
    });
    
    </script>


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
    <script>

  	function AddTest()

	 {
	 //alert(111);
	var course_Id=$("#course_Id").val();	
	var Entrance_Id=$("#Entrance_Id").val();
	  //alert(course_Id);
			if(course_Id=="")
		   {
			   $('#course_Id').css('border-color','#FF0000');
			   var err=1
			 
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

	$('#Cust_Add').submit();

	
	}
}

 </script>
 <script>
function CopyToClip(par) {
  var copyText = document.getElementById("HidLink"+par);
  copyText.select();
  document.execCommand("copy");
}
</script>
 <script>
function ActiveColour(per)
{
   $('#'+per).css('border','');
}

</script>

<style>
    	
		.bootstrap-select:not([class*="col-"]):not([class*="form-control"]):not(.input-group-btn) { width:100% !important; }
		.btn {  font-size: 14px; padding: 7.5px 16px !important;  border-radius: 2px;}
		.copy_text{ width:100%; outline:none; border:none; background-color:rgba(255,255,255,.0);}
		.color_tr td{ font-weight:bold !important; color:#000000; background-color:#CCCCCC;}
		
    </style>
</head>

<body>

    <div class="dashboard-main-wrapper">

        
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="dashboard.php"><img src="assets/images/logo1.png" width="100"></a>
                 
                 
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        
                    <li class="nav-item dropdown nav-user">
                      <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <img src="IMCE-Exam-Backend/images/a.jpg" alt="" class="user-avatar-md rounded-circle"> &nbsp;My Account &nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i>&nbsp; &nbsp;</a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <!--<div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"><?php echo $FetchUser['Reg_Name']; ?> </h5>
                                    
                                </div>-->
                                <a class="dropdown-item" href="#"><i class="fas fa-user mr-2"></i>Profile</a>
                                <a class="dropdown-item" href="logout.php"><i class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
                
            </nav>
        </div>
 
   
 
      <h2  style="margin-top:20px; padding:0px 20px;" class="pageheader-title col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" > Result  </h2>
                   
                    <div class="container-fluid">
                      <div class="row" style="padding:0px 15px;">
                  
                             <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 p-0">
                                    <div class="card">
                                     	
                                         <div class="card-body" style="padding:10px;">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered first" style="white-space:nowrap;">
                                                    
                                                    <thead>
                                                        <tr align="center">
                                                            
                                                            <th>Subject</th>
                                                            <th>Questions </th>
                                                            <th>Attempt </th>
                                                            <th>Not Attempted</th>
                                                            <th>Correct</th>
                                                            <th>Wrong</th>  
                                                            
                                                            <th>Total Exam Marks</th>
															<th>Obtained Marks</th>
                                                       
                                                        </tr>
                                                    </thead>
    
                                                    <tbody>
 <?php
$Test_Exam="select * from student_exam_log_master where Student_Id='".$_COOKIE['student']."'";
$Test_Exam=mysqli_query($con,$Test_Exam);
if(mysqli_num_rows($Test_Exam)>0)
{
$i=1;
while($Fetch_Exam=mysqli_fetch_array($Test_Exam))
{
$Test_Sql="select * from demo_exam_master where Test_Id='".$Fetch_Exam['Test_Id']."'";
$Test_Qry=mysqli_query($con,$Test_Sql);
$Fetch_Test=mysqli_fetch_array($Test_Qry);

}

$AnsDetails=mysqli_query($con,"select * from student_exam_log_details where Test_Id='".$Fetch_Exam['Test_Id']."' and Answer!=''");
$CountAns=mysqli_num_rows($AnsDetails);
$CorrectAns=0;
while($Sub_details=mysqli_fetch_array($AnsDetails))
{
	if($Sub_details['Answer']==$Sub_details['Original_Answer'])
	{
		$CorrectAns=$CorrectAns+1;
	}
}

$Not_Att=$Fetch_Test['No_Of_Question']-$CountAns;
$WrongAns=$CountAns-$CorrectAns;
$marks=$CorrectAns*$Fetch_Test['Marks_Per_Question'];
$Totalmarks=$Fetch_Test['No_Of_Question']*$Fetch_Test['Marks_Per_Question'];
}
	?>   
                                                        <tr align="center">
														 
                                                            <td>English</td>
                                                            <td>25</td>
                                                            <td>20</td>
                                                            <td>5</td>
                                                            <td>17</td>
                                                            <td>3</td> 
                                                            <td>50</td>
                                                            <td>34</td>
                                                        </tr>
                                                        
                                                       
                                                    
             
  														<!--<tr align="center" class="color_tr">
                                                            <td>Total</td>
                                                            <td>75</td>
                                                            <td>15</td>
                                                            <td>40</td>
                                                            <td>20</td>
                                                            <td>20</td>
                                                            <td>5</td>
                                                            <td>5</td>
                                                            <td>160</td>
                                                        </tr>-->               
                      </tbody>
                                                     
                                                </table>
                                            </div>
                                        </div>
                                        
                                     </div>
                               </div>
                               
                      </div>
                   </div>
            
            </form>
       
          
            <div class="footer" style="bottom:0; position:fixed;">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            Copyright &copy;  2020. All rights reserved. 
                        </div>
                        
                    </div>
                </div>
            </div>
            
 
    </div>
   
    
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <script src="assets/libs/js/main-js.js"></script>
        <script src="../assets/vendor/bootstrap-select/js/bootstrap-select.js"></script>
</body>
 
</html>