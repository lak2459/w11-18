<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>php-id-w11</title>
         <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body>        
        <div class="container">
            <div class="row"> 
                <div class="jumbotron" style="background-color: cornflowerblue;">
                    <?php include 'topbanner.php';?>
                </div>
            </div>
            <div class="row">
                <?php include 'menu.php';?>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <p>Login Area</p>
                </div>  
                <div class="col-sm-12 col-md-9 col-lg-9">
                    <h4>เพิ่มข้อมูลหัวข้อโครงงาน</h4>
                    <?php
                        if(isset($_GET['submit'])){
                            $tpc_name_th = $_GET['tpc_name_th'];
                            $tpc_name_en = $_GET['tpc_name_en'];
                            $tpc_abb = $_GET['tpc_abb'];
                            $tpc_img_path = $_GET['tpc_img_path'];
                            $sql = "insert into topic value";
                            $sql .= " (null,'$tpc_abb','$tpc_name_th','$tpc_name_en','$tpc_img_path')";
                            include 'connectdb.php'; 
                           
                            if (mysqli_query($conn,$sql) === TRUE) {
                                echo "New record created successfully";
                            } else {
                                echo "Error: " . $sql . "<br>" . $conn->error;
                            }
                            mysqli_close($conn);                            
                        }else{
                    ?>
                    <form class="form-horizontal" role="form" action="<?php $_SERVER["PHP_SELF"]?>">
                        <div class="form-group">
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ชื่อหัวข้อ (ไทย)</label>
                            <div class="col-md-10 col-lg-10">
                            <input type="text" name="tpc_name_th" rows="5" id="tpc_name_th" class="form-control">
                            <br>
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ชื่อหัวข้อ (อังกฤษ)</label>
                            <div class="col-md-10 col-lg-10">
                            <input type="text" name="tpc_name_en" rows="5" id="tpc_name_en" class="form-control">
                            <br>
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ตัวย่อหัวข้อ</label>
                            <div class="col-md-10 col-lg-10">
                            <input type="text" name="tpc_abb" rows="5" id="tpc_abb" class="form-control">
                            <br>
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ชื่อไฟล์ไอคอน</label>
                            <div class="col-md-10 col-lg-10">
                            <input type="text" name="tpc_img_path" rows="5" id="tpc_img_path" class="form-control">
                            <br>
                            </div>    
                        </div>
                        <div class="form-group">
                            <div class="col-md-10 col-lg-10">
                                <input type="submit" name="submit" value="ตกลง" class="btn btn-default">
                            </div>    
                        </div>
                    </form>
                    <?php
                        }
                    ?>
                </div>    
            </div>
            <div class="row">
                <address>คณะวิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ</address>
            </div>
        </div>    
    </body>
</html>