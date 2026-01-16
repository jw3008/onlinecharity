<?php
  require_once "header.php";
 ?>
         <div style="margin-left: 60px;" class="col-md-11 content">
           <?php
           if(isset($_SESSION['form']) && !empty($_SESSION['form'])){
             echo "<p style='color:red;'>
              Please check and then click.</p>";
              unset($_SESSION['form']);
           }
           else if(isset($_SESSION['success']) && !empty($_SESSION['success'])){
             echo "<p style='color:green;'>
              Successfully deleted.</p>";
              unset($_SESSION['success']);
           }
           // SECURE: Display error message for unauthorized access attempts
           else if(isset($_SESSION['error']) && !empty($_SESSION['error'])){
             echo "<p style='color:red;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
             unset($_SESSION['error']);
           }
            ?>
             <div>
             <form class="form-inline" method="post" action="editCharity.php" >
             <table  id="example" class="table table-striped">
                 <thead>
                   <tr>
                    <th></th>
                     <th>founder</th>
                     <th>Name of charity</th>
                     <th>Purpose</th>
                     <th>Src</th>
                   </tr>
                 </thead>
               </thead>
               <tbody>
                       <?php
                           // SECURE: Only show charities owned by authenticated user
                           if (!isset($_SESSION['user1'])) {
                               echo "<tr><td colspan='5'>Please login to view your charities.</td></tr>";
                           } else {
                               $founder = $_SESSION['user1'];
                               
                               // SECURE: Use prepared statement with founder filter
                               $stmt = mysqli_prepare($link, "SELECT * FROM charities WHERE founder = ?");
                               
                               if ($stmt) {
                                   mysqli_stmt_bind_param($stmt, "s", $founder);
                                   mysqli_stmt_execute($stmt);
                                   $result = mysqli_stmt_get_result($stmt);
                                   
                                   while($row=mysqli_fetch_array($result))
                                   {
                          ?>
                               <tr>
                                      <td>
                                        <input type="checkbox" name="selected[]"
                                          value="<?php echo htmlspecialchars($row['id']); ?>" />
                                      </td>
                                       <td><?php echo htmlspecialchars($row['founder'])?></td>
                                       <td><?php echo htmlspecialchars($row['name'])?></td>
                                       <td><?php echo htmlspecialchars($row['purpose'])?></td>
                                       <td><?php echo htmlspecialchars($row['cover'])?></td>
                               </tr>
                           <?php
                                   }
                                   mysqli_stmt_close($stmt);
                               } else {
                                   error_log("Prepare failed: " . mysqli_error($link));
                                   echo "<tr><td colspan='5'>Error loading charities.</td></tr>";
                               }
                           }
                           ?>
               </tbody>
               </table>
               <input type="submit" class="btn btn-primary btn-md"
                      value="delete" name="delete">
             </form>
             </div>
         </div>
     </div>
     <script>
     $(document).ready(function(){
         $('.navbar ul li.active').removeClass("active");
         $('.navbar ul li:nth-child(4)').addClass("active");
     });
     </script>
   </body>
</html>
