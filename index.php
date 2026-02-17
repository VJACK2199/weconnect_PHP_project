<?php
	include("Login.php");
	include("fb_files/fb_index_file/fb_SignUp_file/SignUp.php");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- link is for icons -->
    <script
      src="https://kit.fontawesome.com/64d58efce2.js"
      crossorigin="anonymous"
    >
    </script>
    <!-- css file -->
    <link rel="stylesheet" href="files/Index_css/style.css" />
    <title>WeConnect | Sign in & Sign up</title>
    <script type="text/javascript" src="fb_files/fb_index_file/fb_js_file/Registration_validation.js"> </script>
  </head>
  <script>
    function time_get()
    {
      d = new Date();
      mon = d.getMonth()+1;
      time = d.getDate()+"-"+mon+"-"+d.getFullYear()+" "+d.getHours()+":"+d.getMinutes();
      Reg.fb_join_time.value=time;
    }
  </script>
  <body>
      
    <div class="container">
      <div class="forms-container">
        <div class="signin-signup">
          <!-- Login form -->
          <form method="post" class="sign-in-form">
            <img src="files/img/logo.png" alt="" style="width: 120px; height: 100px;"> <br>
            <h2 class="title">Sign in</h2>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" name="username" placeholder="Username" />
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" placeholder="Password" />
            </div>
            <input type="submit" name="Login" value="Login" id="login_button" class="btn solid" />
            
            <a href="Forgot_Password.php" class="social-text">Forgot your password?</a>
          </form>

          <!-- signup form -->
          <form class="sign-up-form" method="post" onSubmit="return check();" name="Reg">
            <!-- <img src="img/logo.png" alt="" style="width: 120px; height: 100px; margin-bottom: 5px;">  -->
            <h2 class="title">Sign up</h2>
            <div class="float-container">
              <div class="float-child">
                <div class="input-field1">
                  <i class="fas fa-user"></i>
                  <input type="text" name="first_name" placeholder="First Name" />
                </div>
              </div>
              <div class="float-child">
                <div class="input-field1">
                  <i class="fas fa-user"></i>
                  <input type="text" name="last_name" placeholder="Last Name" />
                </div>
              </div>
            </div>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input type="email" placeholder="Email" name="email"/>
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" placeholder="New Password" />
            </div>
              
           <select style="text-align: center;" name="sex">
              <option value="Select Sex:"> Select Gender </option>
              <option value="Female"> Female </option>
              <option value="Male"> Male </option>
           </select>

           <div>  Date of Birth  </div>

           
          <div class="dob">
             <!-- code for month -->
                 <select name="month">
                    <option value="Month:"> Month</option>
                      <script type="text/javascript">
                           var m=new Array("","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
                               for(i=1;i<=m.length-1;i++)
                                {
                                    document.write("<option value='"+i+"'>" + m[i] + "</option>");
                                }	
                        </script>
           
                   </select>
            <!-- code for day -->
                  <select name="day">
                    <option value="Day:"> Day </option>
                      <script type="text/javascript">
                         for(i=1;i<=31;i++)
                          {
                              document.write("<option value='"+i+"'>" + i + "</option>");
                          }
                      </script>
                  </select>
             <!-- code for year -->
                  <select name="year">
                    <option value="Year:"> Year </option>
                      <script type="text/javascript">
                          for(i=2021;i>=1960;i--)
                              {
                                document.write("<option value='"+i+"'>" + i + "</option>");
                              }
                      </script>
                  </select>
          </div>		
            <!-- Sign UP Button -->
            <input type="hidden" name="fb_join_time">
            <input type="submit" name="signup" class="btn" value="Sign up" id="sign_button" / onClick="time_get()"/>
          </form>
        </div>
      </div>


      <div style="display:none;" id="my_details">
        <div style="position:absolute;left:12%;top:73%; height:30%; width:30%; z-index:2; background:#000; opacity:0.5; box-shadow:10px 0px 10px 1px rgb(0,0,0);">   </div>
        <div style="position:absolute;left:13%;top:75%; z-index:3;"> <img src="fb_files/fb_index_file/fb_background_file/Developer_details/my.jpg" height="165" width="150" style="box-shadow:0px 0px 10px 5px rgb(0,0,0);"> </div>
        <div style="position:absolute;left:26%;top:75%; z-index:3; color:#FFF;"> <h2> <?php echo base64_decode("QW1pdCBEb2RpeWEgKEFEKQ=="); ?> </h2> </div>
        <div style="position:absolute;left:26%;top:83%; z-index:3; color:#FFF;">  <h3><?php echo base64_decode("QW1pdC5hZDFpNEB5YWhvby5jb20="); ?> </h3> </div>
        <div style="position:absolute;left:26%;top:90%; z-index:3; color:#FFF;"> <h3> <?php echo base64_decode("NzYwMDg5ODIxMA=="); ?>  </h3> </div>
      </div>



      <div class="panels-container">
        <div class="panel left-panel">
          <div class="content">
            <h3>New here ?</h3>
            <p>
              WeConnect helps you connect and share with the people in your life.
            </p>
            <button class="btn transparent" id="sign-up-btn">
              Sign up
            </button>
          </div>
          <img src="files/img/log.svg" class="image" alt="" />
        </div>
        <div class="panel right-panel">
          <div class="content">
            <h3>One of us ?</h3>
            <p>
              If you Sign up with WeConnect, Goto Sign in.
            </p>
            <button class="btn transparent" id="sign-in-btn">
              Sign in
            </button>
          </div>
          <img src="files/img/register1.svg" class="image" alt="" />
        </div>
      </div>
    </div>

    <script src="files/Index_js/app.js"></script>
    <?php
    include("fb_files/fb_index_file/fb_erorr_file/fb_erorr.php");
     ?>		

  </body>
</html>
