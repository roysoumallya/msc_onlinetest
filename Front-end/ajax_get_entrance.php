<?php
include 'db_connect.php';
?>
<h5 class="card-title">Select Entrance</h5>
 <select class="form-control" id="Entrance_Id" name="Entrance_Id" onFocus="ActiveColour('Entrance_Id')">
 <option value="">Choose Entrance</option>
	<?php
 $Course_Sql="select * from entrance_master where Active='Yes' and Course_Id='".$_REQUEST['course_Id']."' order by sequence";
 $Course_Qry=mysqli_query($con,$Course_Sql);
 while($Course_Fetch=mysqli_fetch_array($Course_Qry))
 {
 ?>
    <option value="<?php echo $Course_Fetch['SLN']; ?>"><?php echo $Course_Fetch['Entrance_Exam_Name']; ?></option>
 <?php
 }
 ?></select>