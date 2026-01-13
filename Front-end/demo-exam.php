<?php
include 'db_connect.php';
$Exam_sql="select * from student_exam_log_master where Exam_Id='".base64_decode($_REQUEST['E_Id'])."'";
$Exam_query=mysqli_query($con,$Exam_sql);
$ExamFetch=mysqli_fetch_array($Exam_query);

$Test_sql="select Total_Time from test_master where SLN='".$ExamFetch['Test_Id']."'";
$Test_query=mysqli_query($con,$Test_sql);
$Fetch_Test=mysqli_fetch_array($Test_query);

$loginReg_sql="select Reg_Name from register_db where SLN='".$_COOKIE['Student_Id']."' and Active='Yes'";
$loginReg_query=mysqli_query($con,$loginReg_sql);
$FetchReg=mysqli_fetch_array($loginReg_query);
						
//echo 'xx='.$Fetch_Test['Total_Time'];
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <title></title>
    
    <link rel="shortcut icon" href="assets/images/fav-icon.png" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="alertifyjs/css/alertify.css" />
<link rel="stylesheet" href="alertifyjs/css/themes/semantic.css" />
<script src="alertifyjs/alertify.js"></script>

    
    <style type="text/css">
	.card{
	margin-bottom:0px !important;
	}
	
	.active{ background-color:#000000 !important;}
	</style>
    
   <!-- <script>
	document.onkeydown = function() {    
    switch (event.keyCode) { 
        case 116 : //F5 button
            event.returnValue = false;
            event.keyCode = 0;
            return false; 
			
        case 82 : //R button
            if (event.ctrlKey) { 
                event.returnValue = false; 
                event.keyCode = 0;  
                return false; 
            } 
			
    }
}
	
	</script>-->
    
    
    
    <script>
	
	//function disable()
//{
// document.onkeydown = function (e) 
 //{
 // return false;
 //}
//}
function savenext(par,par1)
{
var Ans = $("input[name='radio-inline']:checked").val();
//alert(par1);
if(Ans==undefined)
{
	var Responce="";
}
else
{
	var Responce=encodeURIComponent(Ans);
}
var Test_Id=$("#Test_Id").val();
var Ques_Id=$("#Ques_Id").val();
var Exam_Id=$("#Exam_Id").val();


	$.ajax({
		url:'ajax_update_ans.php',
		data:'Test_Id=' + Test_Id + '&Responce=' + Responce + '&Ques_Id='+ Ques_Id + '&par='+ par + '&Exam_Id='+ Exam_Id,
		type: 'POST',
		success:function(f)
		{
		//alert(f);
			if(par1!='Last' && par1==undefined)
			{
				QuestionDetails(par1);
				QuestionColor();
			}
		}
	
	});	
}
</script>
<script>
function QuestionDetails(par1)
{
//alert(123);
//alert(par1);
var Test_Id=$("#Test_Id").val();

var Sqnc=$("#Sqnc").val();
var Exam_Id=$("#Exam_Id").val();

//alert(Btn);

	$.ajax({
		url:'ajax_question_details.php',
		data:'Test_Id=' + Test_Id + '&Sqnc='+ Sqnc + '&par1='+ par1 + '&Exam_Id='+ Exam_Id,
		type: 'POST',
		success:function(f)
		{
		//alert(f);
			$("#ques_div").html(f);
			QuestionColor();
			getstatus();
			getattempt();
		}
	
	});	
	

}
function getstatus()
{

var Test_Id=$("#Test_Id").val();

var Exam_Id=$("#Exam_Id").val();

//alert(Btn);

	$.ajax({
		url:'ajax_get_status.php',
		data:'Test_Id=' + Test_Id+ '&Exam_Id='+ Exam_Id,
		type: 'POST',
		success:function(f)
		{
		//alert(f);
			$("#view_status").html(f);
			
		}
	
	});	
	
}

function getattempt()
{

var Test_Id=$("#Test_Id").val();

var Exam_Id=$("#Exam_Id").val();


	$.ajax({
		url:'ajax_get_attempt.php',
		data:'Test_Id=' + Test_Id+ '&Exam_Id='+ Exam_Id,
		type: 'POST',
		success:function(f)
		{
		//alert(f);
			$("#attempts").html(f);
			
		}
	
	});	
	
}
</script>
<script>
function QuestionOnBtn(par)
{
//$("#exambtn"+par).hide();
//alert(par);
$(".tab_btn").removeClass("active");
$("#exambtn"+par).addClass("active");

QuestionColor();
var Test_Id=$("#Test_Id").val();
//var Btn='Btn';
var Exam_Id=$("#Exam_Id").val();

//alert(par);

	$.ajax({
		url:'ajax_question_details.php',
		data:'Test_Id=' + Test_Id + '&par='+ par + '&Exam_Id='+ Exam_Id,
		type: 'POST',
		success:function(f)
		{
		//alert(1233);
		
			$("#ques_div").html(f);
			QuestionColor();
			
		}
	
	});	
}
</script>

    <script language ="javascript" >
        var tim;
       
        var min = '<?php echo $Fetch_Test['Total_Time']; ?>';
        var sec = 00;
        var f = new Date();
        function f1() {
            f2();
            document.getElementById("starttime").innerHTML = "Your started your Exam at " + f.getHours() + ":" + f.getMinutes();
             
          
        }
        function f2() {
		 if (parseInt(min) == 0 && parseInt(sec) == 0)  {
                        clearTimeout(tim);
                        location.href = "end_exam.php";
                    }
            if (parseInt(sec) > 0) {
                sec = parseInt(sec) - 1;
                document.getElementById("showtime").innerHTML = "Time Left: "+min+" : " + sec;
                tim = setTimeout("f2()", 1000);
            }
            else 
			{
			
                if (parseInt(sec) == 0 && parseInt(min) != 0) {
                    min = parseInt(min) - 1;
					sec = 59;
					document.getElementById("showtime").innerHTML = "Time Left: " + min + " : " + sec;
                        tim = setTimeout("f2()", 1000);
                    if (parseInt(min) == 0 && parseInt(sec) == 0)  {
                        clearTimeout(tim);
                        location.href = "end_exam.php";
                    }
                   /* else {
                        sec = 59;
                        document.getElementById("showtime").innerHTML = "Time Left: " + min + " : " + sec;
                        tim = setTimeout("f2()", 1000);
                    }*/
                }
               
            }
        }
    </script>
    <script>
 function FinalSub()

{
	var Test_Id=$("#Test_Id").val();
	var Exam_Id=$("#Exam_Id").val();
	var successMsg = "You have successfully completed your exam";

  var c = "Are you sure to end your Exam?";

	alertify.confirm()

		  .setting({

			'closable':false,

			'label':'Agree',

			'message': c,

			'onok': function(){
				//return false;
				$.ajax({

				url:'ajax_final_submit.php',
				type:'POST',
				data: 'Exam_Id=' + Exam_Id + '&Test_Id='+ Test_Id,

				success:function(f)

				{

				 // alert(f);
							
			
								alertify.alert('Success', successMsg, function(){
			
								window.location.href="end_exam.php";
			
								});
							

				}

			})

			},

			'oncancel': function(){

				alertify.error('Action is cancelled');}

		  }).show();

	

}
	
	</script>
    
    
    
    
<style>
        .user_img{ width:100px; height:100px; border-radius:50%; border:1px solid #999999; overflow:hidden;}
		.user_img img{}
        .insbutton {
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12px;
			color: #000;
			background-color: #c7dcf0;
			height: 20px;
			border: solid 2px #a9d0f5;
			padding-left: 5px;
			padding-right: 5px;
		}
		.question_div{ background-color:#e4edf7 !important; height:45vh;}
 
    .btn-light{ background-color:#FFFFFF;}
	.btn-light:hover{ }
	
	.bluebutton2{ background-color:#4d8cca; padding:3px 10px 5px; line-height:20px; color:#FFFFFF;}
	.pop_box{ position:fixed; width:350px; background-color:#9fdaee; padding:20px; border-radius:7px; z-index:99999; margin-top:80px; margin-left:38%; display:none; border:1px solid #3e95b3; -webkit-box-shadow: 10px 10px 0px -2px rgba(0,0,0,0.08);
-moz-box-shadow: 10px 10px 0px -2px rgba(0,0,0,0.08);
box-shadow: 10px 10px 0px -2px rgba(0,0,0,0.08);}

.bluebutton2:hover{ color:#000000;}
     
	 .btn-primary{
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px !important;
    color: #000;
    background-color: #c7dcf0;
    height: 30px;
    border: solid 2px #a9d0f5;
    padding-left: 10px;
    padding-right: 10px;
	}
	.btn-primary:hover{
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px !important;
    color: #000;
    background-color: #c7dcf0;
    height: 30px;
    border: solid 2px #a9d0f5;
    padding-left: 10px;
    padding-right: 10px;
	}
	.btn-denger{
	    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    color: #fff;
    background-color: #3778bd;
    height: 30px;
    border: solid 2px #a9d0f5;
    padding-left: 10px;
    padding-right: 10px;
	}
	.btn-danger{ background-color:#df4207; border:1px solid #df4207;}
	.btn-danger:hover{ background-color:#df4207; border:1px solid #df4207;}
	
	.btn-info{ background-color:#825abd; border:1px solid #825abd;}
	.btn-info:hover{ background-color:#825abd; border:1px solid #825abd;}
	
	.btn-success { background-color: #56ac19; border-color: #56ac19; }
	.btn-success:hover{ background-color: #56ac19; border-color: #56ac19; }
</style>
        
</head>
 
<body onLoad="QuestionDetails(),f1(),disable()"  oncontextmenu="return false" style="background-color:#FFFFFF;">
    <!-- ============================================================== -->
    <!-- main wrapper -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="padding:0px;">
        <!-- ============================================================== -->
        <!-- navbar -->
        <!-- ============================================================== -->
        
        <?php //include('top-head.php'); ?>
        
         
        <h5 class="" style="background-color:#363e52; text-align:center; color:#FFFFFF; font-size:18px; padding:10px 0px; margin-bottom:0px;">Class 2 / English 2020</h5> 
                 
                 <div class="col-xl-12" align="center" style="float:left; height:30px;background:#e2e2e2; margin-top:0px; z-index:5;">
					
                    <div style="width:60%;float:center;">
                    <center><span>
                    <a href="#" class="bluebutton2" style="font-size:16">&nbsp;VARC&nbsp;<img src="images/Info.png" height="20px"></a>
                    <input type="hidden" name="sectionCount" value="1">
                    </span></center>
                    </div>
					 
				</div>
               
                
                <div class="pop_box" id="view_status">
                     
                </div>
                
                
                
             
                  <div class="col-xl-12">
                           
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                    <div class="page-header" id="top" style="margin-bottom:0px;">
                                        <h2 class="pageheader-title">
                                        <span style="font-size:14px;">&nbsp;</span>
                                        <span style="float:right; text-align:right; font-size:14px;" id="showtime"></span>
                                        <span style="float:right; text-align:right; font-size:14px;">Attempts :<span id="attempts"> 0 </span>&nbsp;</span> 
                                       
                                        </h2> 
                                    </div>
                                </div>  
								
                            <div class="row">
                              
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                    
                                    <div class="card">
                                    <div id="ques_div"> 
                                    </div>
                                         <input name="Test_Id" id="Test_Id" type="hidden" value="<?php echo $ExamFetch['Test_Id']?>"> 
                                         <input name="Exam_Id" id="Exam_Id" type="hidden" value="<?php echo base64_decode($_REQUEST['E_Id'])?>">  
                                    </div>
                                </div>
                               
                            </div>
                            
                  
                        </div>
      
    
    </div>
    
    
            <!-- ============================================================== -->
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
            <!-- end footer -->
            <!-- ============================================================== -->
      
    
     
    <!-- Optional JavaScript -->
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <script src="assets/libs/js/main-js.js"></script>
    
    <script>
   
	$(document).ready(function(){
	  $(".bluebutton2").mouseenter(function(){
		$(".pop_box").show();
	  });
	  $(".bluebutton2").mouseleave(function(){
		$(".pop_box").hide();
	  });
	});

    </script>
    <script>
function QuestionColor()
{

var Test_Id=$("#Test_Id").val();
var Exam_Id=$("#Exam_Id").val();
//var Ques_Id=$("#Ques_Id").val();


	$.ajax({
		url:'ajax_question_color.php',
		data:'Test_Id=' + Test_Id + '&Exam_Id='+ Exam_Id,
		type: 'POST',
		success:function(f)
		{
		//alert(f);
			$("#color_div").html(f);
		}
	
	});	
}
</script>
</body>
 
</html>