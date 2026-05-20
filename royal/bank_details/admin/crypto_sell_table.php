<div class="row">
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
                        <div class="widget widget-table-three">

                            <div class="widget-heading">
                                <h5 class="">Crypto Sell Update</h5>
                            </div>

                            <div class="widget-content">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th><div class="th-content">Name</div></th>
                                                <th><div class="th-content th-heading">500$ Downward</div></th>
                                                <th><div class="th-content th-heading">500$ Upward</div></th>
                                                <th><div class="th-content">1k$ Upward</div></th>
                                                <th><div class="th-content">Edit</div></th>
                                                <th><div class="th-content">Delete</div></th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                            <?php
                                                include("../db.php");
                                            $sql="SELECT * FROM `crypto_sell` ORDER BY `id` ";
						$result = mysqli_query($conn, $sql);
						
						if(mysqli_num_rows($result)>0){
										while($row = mysqli_fetch_array($result)) {

                                           
                                       
                              ?>   
                                                <td><div class="td-content product-name"><?php echo $row['crypto'] ?></div></td>
                                                <td><div class="td-content"><span class="pricing"><?php echo $row['down_rate'] ?></span></div></td>
                                                <td><div class="td-content"><span class="discount-pricing"><?php echo $row['up_rate'] ?></span></div></td>
                                                <td><div class="td-content"><?php echo $row['1k_upward'] ?></div></td>
                                                <td><div class="td-content"><a <?php echo"href='crypto_sell_edit.php?id=".$row['id']."' title='update'";?> class="">Edit</a></div></td>
                                                <td><div class="td-content"><a <?php echo"href='sell_delete.php?id=".$row['id']."' title='delete'";?> onClick="return confirm ('Are you sure to delete');">Delete</a></div></td>
                                            </tr>
                                            
                                            
                                          <?php }}?>
                                           
                                           
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>