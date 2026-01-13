<?php include("db_connect.php");
if(isset($_REQUEST['submit']))
	{	
	$login_sql="select * from student_master where  Name='".$_REQUEST['mob']."' and Reg_No='".$_REQUEST['pass']."' and Active='1' and Login='1'";
	$login_query=mysqli_query($con,$login_sql);
	$login_num_rows=mysqli_num_rows($login_query);
		if($login_num_rows>0)
		{
		$login_fetch=mysqli_fetch_array($login_query);
		
			
			
				$user_name=$login_fetch['SLN'];
				$uer_center=$login_fetch['Center'];	
				setcookie(student, $user_name, time() + (86400), "/");
				setcookie(student_center, $uer_center, time() + (86400), "/");
				?>
				<script>
				window.location.href='dashboard.php';
				</script>
				<?php				
		
		}
		else
		{
			$invalid="Invalid login credential.";
			
		}
	}
?>
<!doctype html>
<html lang="en">
<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>LOGIN</title>
<!-- Bootstrap CSS -->
<link rel="shortcut icon" href="assets/images/fav-icon.png" />
<link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
<link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
<link rel="stylesheet" href="assets/libs/css/style.css">
<link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
<style>
html,body{
height: 100%;
}

body {
display: -ms-flexbox;
display: flex;
-ms-flex-align: center;
align-items: center;
padding-top: 40px;
padding-bottom: 40px;
}
label{ margin-bottom:0px; font-weight:400; font-size:13px;}

		
div#ui-datepicker-div {
    z-index: 9999 !important;
	min-width: 265px;
	}
	
	.ui-datepicker.ui-widget {
    z-index: 9999;
    display: none;
    position: relative;
    color: #333;
    background: #fff;
    border: 1px solid #ccc;
    box-shadow: 0 5px 15px -5px rgba(0,0,0,.5);
    border-radius: 0;
    padding: 8px;
	}
	
	#ui-datepicker-div table.ui-datepicker-calendar thead tr th {
    color: #0b3d24;
    font-size: 12px;
    font-weight: 400;
    text-align: center;
    border: none;
	}
	.ui-datepicker.ui-widget .ui-datepicker-calendar th span {
		cursor: help;
		border-bottom: 1px dotted #777;
	}
	#ui-datepicker-div table.ui-datepicker-calendar tbody td .ui-state-default {
    width: 100%!important;
    text-align: center;
    line-height: 24px;
	}
	
	.ui-datepicker.ui-widget .ui-datepicker-calendar .ui-state-default {
    cursor: pointer;
    display: block;
    outline: 0;
    border: 0;
    margin: 0;
    width: 100%;
    padding: 5px;
    color: #666;
    font-size: 12px;
    line-height: 17px;
    text-align: right;
    background: #f5f5f5;
	}
	
	.ui-datepicker.ui-widget .ui-datepicker-calendar td.ui-state-disabled {
    padding: 0;
    border: 0;
	}

	.ui-datepicker.ui-widget .ui-datepicker-calendar td {
		padding: 0;
		border: 0;
		height: 27px;
		overflow: hidden;
	}
	.ui-state-disabled, .ui-widget-content .ui-state-disabled, .ui-widget-header .ui-state-disabled {
		opacity: .35;
		filter: Alpha(Opacity=35);
		background-image: none;
	}
	
	#ui-datepicker-div table.ui-datepicker-calendar tbody td .ui-state-default:hover {
    background-color: #1f1a58;
	color:#FFF;
	}
	
	#ui-datepicker-div .ui-datepicker-header.ui-widget-header {
    background-color: #1f1a58; 
	}
	#ui-datepicker-div .ui-datepicker-header.ui-widget-header .ui-datepicker-title {
    color: #fff;
    font-weight: 400;
    text-transform: uppercase;
    padding: 8px 3px;
    font-size: 12px;
	}
	
	.ui-datepicker .ui-datepicker-title {
    margin: 0 2.3em;
    line-height: 1.8em;
    text-align: center;
	}
	 
.ui-datepicker.ui-widget .ui-datepicker-header .ui-datepicker-next, .ui-datepicker.ui-widget .ui-datepicker-header .ui-datepicker-prev {
    background: 0 0;
    background-repeat: no-repeat;
    background-size: 75% 75%;
    background-position: center center;
    border: 0;
    cursor: pointer;
    width: 20px;
    height: 30px;
    -moz-opacity: .5;
    -khtml-opacity: .5;
    -webkit-opacity: .5;
    opacity: .5;
    -webkit-transition: all .3s;
    -moz-transition: all .3s;
    -o-transition: all .3s;
    -ms-transition: all .3s;
    transition: all .3s;
	}
	.ui-datepicker .ui-datepicker-next {
		right: 2px;
	}
	.ui-datepicker .ui-datepicker-next, .ui-datepicker .ui-datepicker-prev {
		position: absolute;
		top: 2px;
		width: 1.8em;
		height: 1.8em;
	}
	 .ui-datepicker.ui-widget .ui-datepicker-header .ui-datepicker-next span, .ui-datepicker.ui-widget .ui-datepicker-header .ui-datepicker-prev span {
		display: none;
	}
	.ui-datepicker .ui-datepicker-next span, .ui-datepicker .ui-datepicker-prev span {
		display: block;
		position: absolute;
		left: 50%;
		margin-left: -8px;
		top: 50%;
		margin-top: -8px;
	}
	.ui-widget-header .ui-icon {
		background: 0 0;
	}

	.ui-datepicker.ui-widget .ui-datepicker-header .ui-datepicker-next {
		background-image: url(assets/next.png);
		float: right;
		right: 0;
		top: 5px;
		left: auto;
		opacity: 1;
	}
	.ui-datepicker.ui-widget .ui-datepicker-header .ui-datepicker-prev {
		float: left;
		left: 0;
		right: auto;
		top: 5px;
		background-image: url(assets/prev.png);
		opacity: 1;
	}
	.table-striped tbody tr:nth-of-type(odd) {
    background-color: #ffcb99;
	}
	.table { 
    background-color: #fd6502;
	}
	
</style>
</head>

<body>
<!-- ============================================================== -->
<!-- login page -->
<!-- ============================================================== -->
<div class="splash-container">
<div class="card ">
<div class="card-header text-center" style="border-bottom:0; padding-bottom:0;">
<a href="#"><img class="logo-img" src="assets/images/logo.png" width="160px" alt="logo"></a>
</div>
<div class="card-body">
<form action="" method="post" id="login">
<div class="col-sm-12 reg" style="text-align:center;"><span style="color:red;"><?php if(isset($invalid)){ echo $invalid;} ?></span></div>
 
<div class="form-group">
<label>Name</label>
<input class="form-control" id="mob" name="mob" type="text" placeholder="Enter Name" autocomplete="off" required>
</div>

<div class="form-group">
<label>Center Code</label>
<select class="form-control" id="C_Code" name="C_Code" required>
<option value="">Select Center Code</option>
<?php
$sqlCenter="select * from center_master where  Active='Yes'";
$queryCenter=mysqli_query($con,$sqlCenter);
while($FetchCenter=mysqli_fetch_array($queryCenter))	
{
?>
<option value="<?php echo $FetchCenter['Center_Code']; ?>"><?php echo $FetchCenter['Center_Code']; ?></option>
<?php
}
?>
</select>
</div>

<div class="form-group">
<label>Registration No.</label>
<input class="form-control" id="pass" name="pass" type="text" placeholder="Registration No."  autocomplete="off" required>
</div>

<input type="submit" class="btn btn-primary btn-lg btn-block" name="submit" value="LOGIN">
</form>
</div>

</div>
<div <?php if($invalid=='') { ?>style="display:none;" <?php } ?> id="helpLine">
<p class="mb-1 text-center" style="color:#000">Please contact following helpline for assistance</p>
									 <table class="table table-striped table-bordered first" style="color:#000;">
									   <tbody>

									   <?php
									   $SqlCenterContact="select * from teacher_master where Center='".$_REQUEST['C_Code']."'";
									   $RsCC=mysqli_query($con,$SqlCenterContact);
									   while($FetchContact=mysqli_fetch_array($RsCC))
									   {
									   ?>
									   
										<tr align="center">
										  <td><?php echo $FetchContact['Teacher_Name']; ?></td>
										  <td><?php echo $FetchContact['User_Name']; ?></td> 
										</tr>
										<?php
										}
										?>
										<!--<tr align="center" style="background:#ff6501">
										  <td>Kiriti Majee</td>
										  <td>9800563831</td> 
										</tr>
										<tr align="center" style="background:#ffcb99">
										  <td>Dipak Mahato</td>
										  <td>9002532812</td> 
										</tr>
										<tr align="center" style="background:#ff6501">
										  <td>Bikas Mahato</td>
										  <td>9800446989</td> 
										</tr>-->
									   
									   </tbody>
									 </table>

</div>
</div>
  
<!-- ============================================================== -->
<!-- end login page -->
<!-- ============================================================== -->
<!-- Optional JavaScript -->
<script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script> 

<link rel="stylesheet" href="assets/jquery-ui.css">  
  <script src="assets/jquery-ui.js"></script>
  
  <script language="javascript">
  $(function() {
    $( "#DOB" ).datepicker({
	  dateFormat: 'dd-mm-yy', 
      changeMonth: true,
	  changeYear: true,  
	  yearRange: "1990:2020",	  
    });
  });
  
  </script>
  
</body>
 
</html>