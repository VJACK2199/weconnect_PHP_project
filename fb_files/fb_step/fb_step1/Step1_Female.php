<?php
	session_start();
	error_reporting(1);
	if(isset($_SESSION['tempfbuser']))
	{
		$con=mysqli_connect("localhost","root","","weconnect");
		$user=$_SESSION['tempfbuser'];
		$que1=mysqli_query($con,"select * from users where Email='$user' ");
		$rec=mysqli_fetch_array($que1);
		$userid=$rec[0];
		$gender=$rec[4];
		if($gender=="Female")
		{
			$que2=mysqli_query($con,"select * from user_profile_pic where user_id=$userid");
			$count1=mysqli_num_rows($que2);
			if($count1==0)
			{
		
?>
<?php

	if(isset($_POST['file']) && ($_POST['file']=='Upload'))
	{
		$path = "../../../fb_users/Female/".$user."/Profile/";
		$path2 = "../../../fb_users/Female/".$user."/Post/";
		$path3 = "../../../fb_users/Female/".$user."/Cover/";
		mkdir($path, 0, true);
		mkdir($path2, 0, true);
		mkdir($path3, 0, true);
		
		$img_name=$_FILES['file']['name'];
    	$img_tmp_name=$_FILES['file']['tmp_name'];
    	$prod_img_path=$img_name;
    	move_uploaded_file($img_tmp_name,"../../../fb_users/Female/".$user."/Profile/".$prod_img_path);
		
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

<script src="step1_js/Image_check.js" language="javascript">
	</script>
    
    </style>
    <script src="step1_js/profilescript.js"></script>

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
    
          

            .grid-container .img1 img{
                height: 320px;
                width: 520px;
                margin-top: 50px;
            }


            .grid-container {
                display: grid;
                grid-template-columns: 1fr 1fr;
                grid-gap: 0px;
             
                
            }

            .step-bar{
                 margin-left: -50px; 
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
              .btn1{
                width: 385px;
                text-align: center;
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
                font-family: "Poppins", sans-serif;
                
              }

              .btn:hover {
                background-color: #4d84e2;
              }

				.form1{
					margin: 0;
				} 
                .form1 p{
                 
                    font-weight:bold;
                    margin-top: 5px;
                    margin-bottom: 5px;
                    font-size: 1.3rem;
                  
                }
  

     
                    .custom-file-upload {
                        border: 1px solid #ccc;
                        display: inline-block;
                        width: 385px;
                        cursor: pointer;
                        margin-top: 10px;
                        margin-bottom: 10px;
                        max-width:500px;
                        border-radius: 10px;
                        text-align-last:center;
                        padding-top: 10px;
                        color: white;
                        background-color: #5995fd;
                        height: 35px;
                        font-weight: 600;
                        font-size: 1rem;
                        font-family: "Poppins", sans-serif;
                    }

                    .custom-file-upload :hover{
                        background-color: #4d84e2;
                    }

                    #signuptable tr td
                    {
                        width: 385px;
                        text-align: center;
                       
                    }

.uploadButton {
display: inline;
background-color: #5995fd;
border: 0px;
border-radius: 10px;
margin: 0px;
padding: 0px;
font-size: 16px;
width: 97%;
height: 30px;
color: white;
transition: width 1s ease-in-out;
}
input[type="file"] {
	display: inline;
	border: 2px solid red;
	position: absolute;
	left: 12px;
	width: 85%;
	height: 30px;
	opacity: 0;

}

#load1
{
	border-radius: 50%;
}




                            
             

</style> 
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
						<img src="img/4.svg" alt="">
					</div>
                    <?php
                            include("step1_erorr/step1_erorr.php");
                        ?>
                    
				</div>

				<div class="step-bar">

					<ul class="progressbar">
						<li class="active"></li>
						<li></li>
						<li></li>
					</ul>
					
					<div class="form1">
			
                    <form method="post" enctype="multipart/form-data" name="uimg" onSubmit="return Img_check();">
                    <!-- <img src="img/logo.png" alt="" style="width: 120px; height: 100px;"> <br>
                    <img src="img/profile (3).svg" alt="" style="width: 120px; height: 100px;"> <br>
                    <p><?php echo $rec[1]; ?></p>
                        
 
                    <label class="custom-file-upload">
                        <input type="file" name="file" id="img"/>
                        Select Image File
                    </label> -->
                    <table id="signuptable">			
                             <tr>
                                  <td style="padding-bottom:0px;"><img src="img/profile (3).svg" id="load1" style="width:220px; height:230px;"/>
                                  
                                 </td>
                            </tr>		
                            <tr>
                            <td><p><?php echo $rec[1]; ?></p></td>
                            </tr>
                            <tr>
                                <td align="middle"> <input type="button" class="uploadButton" id="browser" value="Browse" />
                                <input type="file" id="img" name="file" accept=".png, .jpg, .jpeg" onchange="loadFile(event)" onmouseover="onbuttoncolor()" onmouseout="outbuttoncolor()"></td>
                            </tr>
                        </table>

                        <div class="btn1" id="upload">	
                            <input class="btn" type="submit" value="Upload" name="file" id="upload_button"/>	
                        </div>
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
			header("location:../fb_step1/Step1_Male.php");
		}
	}
	else
	{
		header("location:../../../index.php");
	}
?>
