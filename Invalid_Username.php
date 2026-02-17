<?php
	include("Login.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Weconnect | Invalid Username</title>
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
     background: url(files/Invalid_username/wave.png);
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
    

    /* position: relative;
    width: 70%;
    background-color: #fff;
    min-height: 80vh;
    overflow: hidden;
    border-radius: 30px;
    margin-left: 15%;
    margin-top: 2%; */


  }

  @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap");
      
            .firstcon{
                float: right;
                margin-right: 70px;
            }
        input {
                font-family: "Poppins", sans-serif;
              }
              
              .forms-container {
                position: absolute;
                width: 100%;
                height: 100%;
                top: 0;
                left: 0;
              }

              form {
                display: flex;
                justify-content: center;
                flex-direction: column;
                align-items: center;
                /* padding: 0rem 5rem;
                transition: all 0.2s 0.7s;
                overflow: hidden;
                grid-column: 1 / 2;
                grid-row: 1 / 2; */
              }
              .title {
                font-size: 2.2rem;
                color: #444;
                margin-bottom: 5px;
                margin-top: -5px;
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

              .social-text {
                padding: 0.7rem 0;
                font-size: 1rem;
                text-decoration: none;
                color: #333;
                justify-content: center;
              }
              .social-text1 {
                padding: 0.7rem 0;
                font-size: 1rem;
                text-decoration: none;
                color: #5995fd;
                justify-content: center;
              }

              .social-text:hover{
                color: #5995fd;
              }
              .social-text1:hover{
                color: #4d84e2;
              }

              .secondcon{
                float:left;
                margin-top: -40px;
                margin-right: 70px;
              }

              img{
                  height: 300px;
                  width: 450px;
                  margin-left: 25px;
                  
              }

              .info{
                max-width: 550px;
                margin-left: 25px;
              }
              
              .thirdcon h1{
                color: red;
                margin-left: 25px;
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

            <div class="firstcon">
                <div class="form-container">
                    <div class="signin-signup">
                      <form method="post" class="sign-in-form">
                        <img src="files/Invalid_username/logo.png" alt="" style="width: 120px;  height: 100px; margin-left: -5px;"> <br>
                        <h2 class="title">Sign in</h2>
                        <div class="input-field">
                          <i class="fas fa-user"></i>
                          <input type="text" name="username" placeholder="Username" />
                        </div>
                        <div class="input-field">
                          <i class="fas fa-lock"></i>
                          <input type="password" name="password" placeholder="Password" />
                        </div>
                        <input type="submit" name="Login" id="login_button" value="Login" class="btn solid" />
                        <a href="Forgot_Password.php" class="social-text">Forgot your password?</a>
                      </form>
                    </div>
                </div> 
            </div>

            <div class="secondcon">
                <div class="img1">
                    <img src="files/Invalid_username/email.svg" alt="">
                </div>
            </div>

            <div class="thirdcon">
                <h1>Incorrect Email </h1>
                <div class="info">
                  <p>The email you entered does not belong to any account. You can login using any email, username associated with your account. Make sure that it is typed correctly or <a href="index.php" class="social-text1">Sign up</a> with Weconnect.</p>
                </div>
                
            </div>
        </div>
        
    
    </section>


</body>
</html>