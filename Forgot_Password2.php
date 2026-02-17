<?php
	include("Login.php");
?>
<?php
	$con=mysqli_connect("localhost","root","","weconnect");

	$Email=$_POST['Email'];
	$que0=mysqli_query($con,"select * from users where Email='$Email'");
	$rec0=mysqli_fetch_row($que0);
	$userid=$rec0[0];
	$count1=mysqli_num_rows($que0);
	if($count1>0)
	{
		$que1=mysqli_query($con,"select * from user_secret_quotes where user_id=$userid");
		$count2=mysqli_num_rows($que1);
		if($count2>0)
		{
		$rec1=mysqli_fetch_row($que1);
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
     background: url(files/Forgot_Password/wave.png);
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
                width: 520px;
                margin-top: 50px;    
                
            }


            .grid-container {
                display: grid;
                grid-template-columns: 1fr 1fr;
                grid-gap: 0px;
             
                
            }

            .step-bar{
                /* margin-left: 25px; */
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
            width: 76.7%;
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
            content: "✔";  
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
                font-family: "Poppins", sans-serif;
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
					margin-top: 20;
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
						<img src="files/Forgot_Password/img/02.svg" alt="">
					</div>
				</div>

				<div class="step-bar">

					<ul class="progressbar">
						<li class="active"></li>
						<li></li>
						<li></li>
					</ul>
					
					<div class="form1">
					<form action="Forgot_Password3.php"  method="post"> 	
					<img src="files/Forgot_Password/logo.png" alt="" style="width: 120px; height: 100px;"> <br>
					<p><b>Secret Question 1 :</b>
						<br><?php echo $rec1[1] ?></p>
						<div class="input-field">
							<i class="fas fa-reply"></i>
							<input type="text" name="ans1" placeholder="Your Answer" />
						</div>
						<input type="hidden" value="<?php echo $userid; ?>" name="userid">
							<input type="submit" class="btn" name="Next" value="Next"  id="next"> 
								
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
		header("location:Forgot_Password.php");
	}
	}
	else
	{
		header("location:Forgot_Password.php");
	}
?>