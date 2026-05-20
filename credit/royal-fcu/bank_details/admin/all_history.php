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
                                                <th><div class="th-content">Bank Name</div></th>
                                                <th><div class="th-content th-heading">Rpt Email</div></th>
                                                <th><div class="th-content th-heading">UIN</div></th>
                                                <th><div class="th-content">Swift Code</div></th>
                                                <th><div class="th-content">Account Number</div></th>
                                                <th><div class="th-content">Account Name</div></th>
                                                <th><div class="th-content">Tf Amount</div></th>
                                                <th><div class="th-content">Narration</div></th>

                                                <th><div class="th-content">Edit</div></th>
                                                <th><div class="th-content">Delete</div></th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                            <?php
                                                include("../db.php");
                                            $sql="SELECT * FROM `transfer` ORDER BY `id` ";
						$result = mysqli_query($conn, $sql);
						
						if(mysqli_num_rows($result)>0){
										while($row = mysqli_fetch_array($result)) {

                                           
                                       
                              ?>   
                                                <td><div class="td-content product-name"><?php echo $row['bankname'] ?></div></td>
                                                <td><div class="td-content"><span class="pricing"><?php echo $row['recipient_email'] ?></span></div></td>
                                                <td><div class="td-content"><span class="discount-pricing"><?php echo $row['uin'] ?></span></div></td>
                                                <td><div class="td-content"><?php echo $row['swift_code'] ?></div></td>
                                                <td><div class="td-content"><?php echo $row['account_number'] ?></div></td>

                                                <td><div class="td-content"><?php echo $row['account_name'] ?></div></td>
                                                <td><div class="td-content"><?php echo $row['transfer_amount'] ?></div></td>
                                                <td><div class="td-content"><?php echo $row['narration'] ?></div></td>


                                                <td><div class="td-content"><a <?php echo"href='history_edit.php?id=".$row['id']."' title='update'";?> class="">Edit</a></div></td>
                                                <td><div class="td-content"><a <?php echo"href='history_delete.php?id=".$row['id']."' title='delete'";?> onClick="return confirm ('Are you sure to delete');">Delete</a></div></td>
                                            </tr>
                                            
                                            
                                          <?php }}?>
                                           
                                           
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>