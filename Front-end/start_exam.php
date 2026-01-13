<?php
include 'db_connect.php';
?>

                    
                          
                              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                           		 <div class="card">
                                      <!--<h5 class="card-header">Striped Table</h5>-->
                                      <div class="card-body">
                                        <table class="table table-striped">
                                            <thead>
                                             
                                                <tr  align="center">
                                                    <th scope="col" align="center">SLN</th>
                                                     <th scope="col" align="center">Course</th>
                                                      <th scope="col" align="center">Entrance</th>
                                                    <th scope="col" align="center">Test Name</th>
                                                    <th scope="col" align="center">Time</th>
                                                    <th scope="col" align="center">No Of Question</th>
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
                                                    
                                                    <td align="center"><a href="javascript:void(0)" onclick="window.open('general-instruction.php?T_Id=<?php echo base64_encode($Cus_Fetch['SLN']); ?>','popUpWindow','height=700,width=1400,left=10,top=0,toolbar=no,scrollbars=yes,menubar=no'); return false;" class="btn btn-outline-success btn-xs">Start Exam</a></td>
                                                    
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
                          
           