<?php
include 'db_connect.php';

$Update_Final="update student_exam_log_master set End_Time='".date('H:i:s')."' where Student_Id='".$_COOKIE['student']."' and Test_Id='".$_REQUEST['Test_Id']."'";
mysqli_query($con,$Update_Final);


?>