<?php
	session_start();
	error_reporting(1);
	if(isset($_SESSION['tempfbuser']))
	{
		$con=mysqli_connect("localhost","root","admin","faceback");
		$user=$_SESSION['tempfbuser'];
		$que1=mysqli_query($con,"select * from users where Email='$user' ");
		$rec=mysqli_fetch_array($que1);
		$userid=$rec[0];
		$gender=$rec[4];
		if($gender=="Male")
		{
			$que2=mysqli_query($con,"select * from user_profile_pic where user_id=$userid");
			$count1=mysqli_num_rows($que2);
			if($count1==0)
			{
?>
<?php

	if(isset($_POST['file']) && ($_POST['file']=='Upload'))
	{
		$path = "../../../fb_users/Male/".$user."/Profile/";
		$path2 = "../../../fb_users/Male/".$user."/Post/";
		$path3 = "../../../fb_users/Male/".$user."/Cover/";
		mkdir($path, 0, true);
		mkdir($path2, 0, true);
		mkdir($path3, 0, true);
		
		$img_name=$_FILES['file']['name'];
    	$img_tmp_name=$_FILES['file']['tmp_name'];
    	$prod_img_path=$img_name;
    	move_uploaded_file($img_tmp_name,"../../../fb_users/Male/".$user."/Profile/".$prod_img_path);
		
		mysqli_query($con,"insert into user_profile_pic(user_id,image) values('$userid','$img_name')");
		header("location:../fb_step2/Secret_Question1.php");
	} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CSS Water Wave Gradient Animation</title>
    <script
      src="https://kit.fontawesome.com/64d58efce2.js"
      crossorigin="anonymous"
    >
    </script>

    
<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap");
*{
    margin: 0;
    padding: 0;
} 
section
{
    position: relative;
    width: 100%;
    height: 100vh;
    background: #2e77f5;
    background-size: 400% 400%;
    
  

}
 section .wave
 {
     position: absolute;
     bottom: 0;
     left: 0;
     width: 100%;
     height: 100px;
     background: url(img/wave.png);
     background-size: 1000px 100px;
     
 }

@keyframes gradient-bg
{
    0%{
        background-position: 0% 50%;
    }
    50%{
        background-position: 100% 50%;
    }
    100%{
        background-position: 0% 50%;
    }

}


section .wave.water
{
   animation: animate 25s linear infinite;
   z-index:1000;
   opacity:1;
   animation-delay: 0s;
   bottom:0;

}

section .wave.water:nth-child(2)
{
   animation: animate2 15s linear infinite;
   z-index:999;
   opacity:0.5;
   animation-delay: -5s;
   bottom:10px;

}
section .wave.water:nth-child(3)
{
   animation: animate 30s cubic-bezier(.55, .5,.45,.5) infinite;
   z-index:998;
   opacity:0.2;
   animation-delay: -5s;
   bottom:15px;

}
section .wave.water:nth-child(4)
{
   animation: animate2 5s linear infinite;
   z-index:997;
   opacity:0.7;
   animation-delay: -5s;
   bottom:20px;

}





@keyframes animate
{
   0%{
       background-position-x: 0;
   }
   100%{
       background-position-x: 1000px;
   }
}
@keyframes animate2
{
   0%{
       background-position-x: 0;
   }
   100%{
       background-position-x: -1000px;
   }
}


.container {
    width: 70%;
    height: 63%;
    background: #FFF;
    border-radius: 30px;
    box-shadow: 0 0 5px rgba(0,0,0,.3);
    padding: 40px 30px;
    position: absolute;
    margin-top: 1%;
    margin-left: 13%;  
    font-family: "Poppins", sans-serif;
    display: flex;
  }

  @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap");
    
  img{
                height: 320px;
                width: 480px;
                margin-top: 50px; 
                margin-left: 10px;   
                
            }


            .grid-container {
                display: grid;
                grid-template-columns: 1fr 1fr;
                grid-gap: 0px;
                margin-left: 30px;
             
                
            }

            .step-bar{
                 margin-left: -70px; 
                color: white;
            }
            
            .progressbar {
            counter-reset: step;
           
            }

            .progressbar li {
            position: relative;
            list-style: none;
            float: left;
            width: 33.33%;
            text-align: center;
            }

            /* Circles */
            .progressbar li:before {
            content: counter(step);
            counter-increment: step;
            width: 40px;
            height: 40px;
            border: 1px solid white;
            display: block;
            text-align: center;
            margin: 0 auto 10px auto;
            border-radius: 50%;
            background-color:#acacac;
            
            /* Center # in circle */
            line-height: 39px;
            }

            .progressbar li:after {
            content: "";
            position: absolute;
            width: 78.7%;
            height: 5px;
            background:#acacac;
            top: 20px; /*half of height Parent (li) */
            left: -40%;
            z-index: 1;
            }

            .progressbar li:first-child:after {
            content: none;
            }

            .progressbar li.active:before {
            background: #00E676; 
            }

            .progressbar li.active + li:after {
            background: #00E676;
            }


            .btn {
                width: 150px;
                background-color: #5995fd;
                border: none;
                outline: none;
                height: 49px;
                border-radius: 49px;
                color: #fff;
                text-transform: uppercase;
                font-weight: 600;
                margin: 10px 0;
                cursor: pointer;
                transition: 0.5s;
                font-size: 1rem;
                
                }

                .btn:hover {
                background-color: #4d84e2;
                }

                form {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-direction: column;
                    padding: 0px 5rem;
					color:black;
					font-family: "Poppins", sans-serif;

                    }
				
				.input-field {
                max-width: 300px;
                width: 100%;
                background-color: #f0f0f0;
                margin: 10px 0;
                height: 45px;
                border-radius: 45px;
                display: grid;
                grid-template-columns: 15% 85%;
                padding: 0 0.4rem;
                position: relative;
				margin-top: 10px;
				margin-bottom: 10px;
              }


              .input-field i {
                text-align: center;
                line-height: 45px;
                color: #acacac;
                transition: 0.5s;
                font-size: 1.1rem;
              }

              .input-field input {
                background: none;
                outline: none;
                border: none;
                line-height: 1;
                font-weight: 600;
                font-size: 1.1rem;
                color: #333;
              }

              .input-field input::placeholder {
                color: #aaa;
                font-weight: 500;
              }
              .btn {
                width: 150px;
                background-color: #5995fd;
                border: none;
                outline: none;
                height: 45px;
                border-radius: 45px;
                color: #fff;
                text-transform: uppercase;
                font-weight: 600;
                margin: 3px 0;
                cursor: pointer;
                transition: 0.5s;
                font-size: 1rem;
                
              }

              .btn:hover {
                background-color: #4d84e2;
              }

				.form1 img{
					margin-top: 10px;
				} 

                select{

                    max-width: 500px;
                    width: 385px;
                    height: 55px;
                    margin: 10px 0;
                    border-radius: 10px;
                   
                    padding: 0 0.4rem;
                  
                    font-family: "Poppins", sans-serif;
                    text-align-last:center;


                    /* background: none; */
                    outline: none;
                    border: none;
                    line-height: 1;
                    font-weight: 600;
                    font-size: 1rem;
                    color: #fff;
                    background-color: #5995fd;
                    cursor: pointer;
                    -webkit-appearance: none;
                    }
                    select:hover {
                    background-color: #4d84e2;

                    }
                        

                    input[type="file"] {
                        display: none;
                    }   

                      .custom-file-upload {
                        /* border: 1px solid #ccc;
                        display: inline-block;
                        padding: 6px 12px;
                        cursor: pointer;
                        margin-top: 20px;
                        margin-bottom: 20px; */

                        max-width: 500px;
                    width: 385px;
                    height: 55px;
                    margin: 10px 0;
                    border-radius: 10px;
                   
                    padding: 0 0.4rem;
                  
                    font-family: "Poppins", sans-serif;
                    text-align-last:center;


                    /* background: none; */
                    outline: none;
                    border: none;
                    line-height: 1;
                    font-weight: 600;
                    font-size: 1rem;
                    color: #fff;
                    background-color: #5995fd;
                    cursor: pointer;
                  
                    }   
             

</style>   
<script src="step1_js/Image_check.js" language="javascript">
	</script>
</head>
<body>
   
    <section>
        <div class="wave water"></div>
        <div class="wave water"></div>
        <div class="wave water"></div>
        <div class="wave water"></div>

        <div class="container">

        <div class="grid-container">

				<div>
					<div class="img1">
						<img src="img/image-upload-animate.svg" alt="">
					</div>
				</div>

				<div class="step-bar">

					<ul class="progressbar">
						<li class="active"></li>
						<li class="active"></li>
						<li></li>
					</ul>
					
                    <div class="form1">
                    <table>
                            <h1><?php echo $rec[1]; ?></h1>
                        </table> 

                    <form method="post" enctype="multipart/form-data" name="uimg" onSubmit="return Img_check();">
                    <img src="img/logo.png" alt="" style="width: 120px; height: 100px;"> <br>
                   
                    <label class="custom-file-upload">
                        <input type="file" name="file" id="img"/>
                        Custom Upload
                    </label>

                    <div  id="upload">	
                        <input class="btn" type="submit" value="Upload" name="file" id="upload_button"/>	
                    </div>

                    <?php
                        include("step1_erorr/step1_erorr.php");
                    ?>


                    </form>
                

                    </div>
				
		        </div>

        </div>

            

        </div>
        
    
    </section>
    

</body>
</html>
<?php
			}
			else
			{
				header("location:../fb_step2/Secret_Question1.php");
			}
		
		}
		else
		{
			header("location:../fb_step1/Step1_Female.php");
		}
	}
	else
	{
		header("location:../../../index.php");
	}
?>