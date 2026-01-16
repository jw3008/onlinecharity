<?php
  require_once "header1.php";
 ?>
<style type="text/css">
     html,body {
          background-color: RGB(52, 73, 94);
        }
</style>

         <div style="margin-left: 60px;" class="col-md-11 content">
             <div>
             <form class="form-inline" method="post" action="admin.php" >
               <div class="form-group">
                <input type="date" name="sdate" required>
              </div>
              <span> To </span>
              <div class="form-group">
               <input type="date" name="edate" required>
              </div>
              <input type="submit" class="btn btn-primary btn-md" value="Search By Date">
              </input>
             </form>
             <table  id="example" class="table table-striped">
                 <thead>
                   <tr>
                     <th>Doner Name</th>
                     <th>Amount</th>
                     <th>Purpose</th>
                     <th>Address</th>
                     <th>Cell No.</th>
                     <th>Date</th>
                     <th>Payment Status</th>
                     <th>Payment Type</th>
                   </tr>
                 </thead>
               </thead>
               <tbody>
              <p id="error">
              </p>
              <?php
              // SECURE: Ensure user is authenticated
              if (!isset($_SESSION['user1'])) {
                  echo "<tr><td colspan='8'>Please login to view payments.</td></tr>";
              } else {
                  $donor_name = $_SESSION['user1'];
                  
                  if( isset($_POST['sdate']) && !empty ($_POST['sdate'])
                      && isset($_POST['edate']) && !empty ($_POST['edate']) ) {
                        $sdate = $_POST['sdate'];
                        $edate = $_POST['edate'];
                        
                        // SECURE: Filter by donor name at database level with prepared statement
                        $stmt = mysqli_prepare($link, 
                            "SELECT * FROM `doner` WHERE d_name = ? AND d_date BETWEEN ? AND ?");
                        mysqli_stmt_bind_param($stmt, "sss", $donor_name, $sdate, $edate);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                  }
                  else {
                    // SECURE: Only select records for authenticated user
                    $stmt = mysqli_prepare($link, "SELECT * FROM `doner` WHERE d_name = ?");
                    mysqli_stmt_bind_param($stmt, "s", $donor_name);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                  }
                  
                  $total = 0;
                  while($row=mysqli_fetch_array($result)){
                        // No need for if check anymore - already filtered by database
                        $total += $row['d_amount'];
                       ?>
                               <tr>
                                       <td><?php echo htmlspecialchars($row['d_name'])?></td>
                                       <td><?php echo htmlspecialchars($row['d_amount'])?></td>
                                       <td><?php echo htmlspecialchars($row['d_purpose'])?></td>
                                       <td><?php echo htmlspecialchars($row['d_addr'])?></td>
                                       <td><?php echo htmlspecialchars($row['d_cell'])?></td>
                                       <td><?php echo htmlspecialchars($row['d_date'])?></td>
                                       <td><?php echo htmlspecialchars($row['d_pay'])?></td>
                                       <td><?php echo htmlspecialchars($row['d_paytype'])?></td>
                               </tr>
                           <?php
                  }
                  
                  if (isset($stmt)) {
                      mysqli_stmt_close($stmt);
                  }
              }
              ?>
               </tbody>
               </table>
               <p>
                 Total Amount = <b><?php echo $total; ?></b> Tk.
               </p>
             </div>
         </div>
     <script>
     $(document).ready(function(){
         $('.navbar ul li.active').removeClass("active");
         $('.navbar ul li:nth-child(2)').addClass("active");
         //check two dates
         $("form").submit(function(e){
           $sdate = new  Date( $("input:first").val() );
           $edate = new Date( $("input:odd").val() );
           if($sdate > $edate) {
             e.preventDefault();
             $('p#error').text("Date range is invalid").show().fadeOut(2101);
           }
         });
     });
     </script>
   </body>
</html>
