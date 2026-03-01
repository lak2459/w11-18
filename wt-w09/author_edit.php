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
                            $id = $_GET['id'];
                            $tpc_name_th = $_GET['tpc_name_th'];
                            $tpc_name_en = $_GET['tpc_name_en'];
                            $tpc_abb = $_GET['tpc_abb'];
                            $tpc_img_path = $_GET['tpc_img_path'];
                            $sql = "update topic set tpc_abb='$tpc_abb', tpc_name_th='$tpc_name_th', tpc_name_en='$tpc_name_en',tpc_img_path='$tpc_img_path' where id='$id'";
                            include 'connectdb.php'; 
                           
                            if (mysqli_query($conn,$sql) === TRUE) {
                                echo "Edited successfully";
                            } else {
                                echo "Error: " . $sql . "<br>" . $conn->error;
                            }
                            mysqli_close($conn);                            
                        }else{
                           include 'connectdb.php'; 
                           $gid = $_REQUEST["id"];
                           $get_sql = "select * from topic where id ='$gid'"; 
                           $result = mysqli_query($conn,$get_sql);
                           $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    ?>
                    <form class="form-horizontal" role="form" action="<?php $_SERVER["PHP_SELF"]?>">
                        <div class="form-group">
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ชื่อหัวข้อ (ไทย)</label>
                            <div class="col-md-10 col-lg-10">
                            <input type="text" name="tpc_name_th" id="tpc_name_th" class="form-control"
                             value="<?php echo $row["tpc_name_th"] ?>"
                            >
                            <br>
                            </div>    
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="id" rows="5" id="id" class="form-control"
                             value="<?php echo $row["id"] ?>"
                            >
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ชื่อหัวข้อ (อังกฤษ)</label>
                            <div class="col-md-10 col-lg-10">
                            <input type="text" name="tpc_name_en" rows="5" id="tpc_name_en" class="form-control"
                             value="<?php echo $row["tpc_name_en"] ?>"
                            >
                            <br>
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ตัวย่อหัวข้อ</label>
                            <div class="col-md-10 col-lg-10">
                            <input type="text" name="tpc_abb" rows="5" id="tpc_abb" class="form-control"
                             value="<?php echo $row["tpc_abb"] ?>"
                            >
                            <br>
                            </div>    
                        </div>
                        <div class="form-group">
                            <label for="prj_name_en" class="col-md-2 col-lg-2 control-label">ชื่อไฟล์ไอคอน</label>
                            <div class="col-md-10 col-lg-10">
                            <input type="text" name="tpc_img_path" rows="5" id="tpc_img_path" class="form-control"
                             value="<?php echo $row["tpc_img_path"] ?>"
                            >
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