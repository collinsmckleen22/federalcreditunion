<div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
                        <div class="widget widget-table-three">

                            <div class="widget-heading">
                                <h5 class="">Users</h5>
                            </div>

                            <div class="widget-content">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th><div class="th-content">Firstname</div></th>
                                                <th><div class="th-content th-heading">Middlename</div></th>
                                                <th><div class="th-content th-heading">Lastname</div></th>
                                                <th><div class="th-content">Email</div></th>
                                                <th><div class="th-content">Phone</div></th>
                                                <th><div class="th-content">Balance</div></th>
                                                <th><div class="th-content">Gov ID</div></th>
                                                <th><div class="th-content">Edit</div></th>
                                                <th><div class="th-content">Delete</div></th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                            <?php
                                                include("../db.php");
                                            $sql="SELECT * FROM `users` ORDER BY `id` ";
						$result = mysqli_query($conn, $sql);
						
						if(mysqli_num_rows($result)>0){
										while($row = mysqli_fetch_array($result)) {

                                           
                                       
                              ?>   
                                                <td><div class="td-content product-name"><?php echo $row['firstname'] ?></div></td>
                                                <td><div class="td-content"><span class="pricing"><?php echo $row['middlename'] ?></span></div></td>
                                                <td><div class="td-content"><span class="discount-pricing"><?php echo $row['lastname'] ?></span></div></td>
                                                <td><div class="td-content"><?php echo $row['email'] ?></div></td>
                                                <td><div class="td-content"><?php echo $row['phone'] ?></div></td>

                                                <td><div class="td-content"><?php echo $row['current_balance'] ?></div></td>
                                                <td><div class="td-content"><img src="../passport/<?php echo $row['gov_id']; ?>"></div></td>


                                                <td><div class="td-content"><a <?php echo"href='crypto_edit.php?id=".$row['id']."' title='update'";?> class="">Edit</a></div></td>
                                                <td><div class="td-content"><a <?php echo"href='delete.php?id=".$row['id']."' title='delete'";?> onClick="return confirm ('Are you sure to delete');">Delete</a></div></td>
                                            </tr>
                                            
                                            
                                          <?php }}?>
                                           
                                           
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>