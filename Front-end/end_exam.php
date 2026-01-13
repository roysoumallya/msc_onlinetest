<?php
include 'db_connect.php';
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <title> TEST</title>
    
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
 
   
 
      <h2  style="margin-top:20px; padding:0px 20px;" class="pageheader-title col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" >  </h2>
                   
                    <div class="container-fluid">
                      <div class="row d-flex justify-content-center" style="padding:0px 15px;">
                  
                             <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12 p-0">
                                    <div class="card">
                                     	
                                         <div class="card-body" style="padding:10px;">
                                            <div class="text-center" style="padding:100px 20px;">
                                                 <h2 class="mb-3 ">
												 You have successfully conducted the exam.
												 </h2>
												 <a href="dashboard.php" style="color: #ed1b24;">Go to Dashboard &#8594;</a>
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
                            Copyright &copy; Medical Services Center 2020. All rights reserved. 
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