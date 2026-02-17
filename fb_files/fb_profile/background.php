<?php
error_reporting(1);
		$user=$_SESSION['fbuser'];
		$con=mysqli_connect("localhost","root","","weconnect");
		$query1=mysqli_query($con,"select * from users where Email='$user'");
		$rec1=mysqli_fetch_array($query1);
		$userid=$rec1[0];
		$query2=mysqli_query($con,"select * from user_profile_pic where user_id=$userid");
		$rec2=mysqli_fetch_array($query2);
		
		$name=$rec1[1];
		$gender=$rec1[4];
		$user_bday=$rec1[5];
		$img=$rec2[2];
?>
<?php
if(isset($_POST['file']) && ($_POST['file']=='Upload'))
{
		if($gender=="Male")
		{
			$path = "../../fb_users/Male/".$user."/Profile/";
		}
		else
		{
			$path = "../../fb_users/Female/".$user."/Profile/";
		}
		
		$img_name=$_FILES['file']['name'];
    	$img_tmp_name=$_FILES['file']['tmp_name'];
    	$prod_img_path=$img_name;
		if($gender=="Male")
		{
			move_uploaded_file($img_tmp_name,"../../fb_users/Male/".$user."/Profile/".$prod_img_path);
		}
		else
		{
			move_uploaded_file($img_tmp_name,"../../fb_users/Female/".$user."/Profile/".$prod_img_path);
		}
    	mysqli_query($con,"update user_profile_pic set image='$img_name' where user_id=$userid;");
		header("location:Profile.php");
}

if(isset($_POST['file1']) && ($_POST['file1']=='Upload'))
{
		if($gender=="Male")
		{
			$path = "../../fb_users/Male/".$user."/Cover/";
		}
		else
		{
			$path = "../../fb_users/Female/".$user."/Cover/";
		}
		
		$img_name=$_FILES['file1']['name'];
    	$img_tmp_name=$_FILES['file1']['tmp_name'];
    	$prod_img_path=$img_name;
		if($gender=="Male")
		{
			move_uploaded_file($img_tmp_name,"../../fb_users/Male/".$user."/Cover/".$prod_img_path);
		}
		else
		{
			move_uploaded_file($img_tmp_name,"../../fb_users/Female/".$user."/Cover/".$prod_img_path);
		}
    	mysqli_query($con,"insert into user_cover_pic(user_id,image) values('$userid','$img_name');");
		header("location:Profile.php");
}

if(isset($_POST['file2']) && ($_POST['file2']=='Upload'))
{
		if($gender=="Male")
		{
			$path = "../../fb_users/Male/".$user."/Cover/";
		}
		else
		{
			$path = "../../fb_users/Female/".$user."/Cover/";
		}
		
		$img_name=$_FILES['file2']['name'];
    	$img_tmp_name=$_FILES['file2']['tmp_name'];
    	$prod_img_path=$img_name;
		if($gender=="Male")
		{
			move_uploaded_file($img_tmp_name,"../../fb_users/Male/".$user."/Cover/".$prod_img_path);
		}
		else
		{
			move_uploaded_file($img_tmp_name,"../../fb_users/Female/".$user."/Cover/".$prod_img_path);
		}
		mysqli_query($con,"update user_cover_pic set image='$img_name' where user_id=$userid;");
		header("location:Profile.php");
}
?>
<html>
<head>
	
	<link href="background_file/background_css/profile.css" rel="stylesheet" type="text/css">
    <link href="../fb_font/font.css" rel="stylesheet" type="text/css">
    <LINK REL="SHORTCUT ICON" HREF="../fb_title_icon/Faceback.ico" />
    <script src="background_file/background_js/event.js"></script>
	<script src="background_file/background_js/searching.js"></script>
	<script src="background_file/background_js/searched_reco_event.js"></script>
<script src="background_file/background_js/profile_pic&cover_pic.js"></script>

<script
     src="https://kit.fontawesome.com/64d58efce2.js"
     crossorigin="anonymous"
   >
   </script>
   


<style>
	@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap");

body{background-color: #d7dbd7;}		
.input-field {
  width: 600px;
  background-color: #f0f0f0;
  margin: 10px 0;
  height: 40px;
  border-radius: 50px;
  display: grid;
  grid-template-columns: 15% 85%;
  padding: 0 0.2rem;
  position: relative;
}

.input-field i {
  text-align: center;
  left: 10px;
  line-height: 42px;
  color: #acacac;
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
  width: 120px;
  background-color: #4d84e2;
  border: none;
  border-width: 10px;
  outline: none;
  height: 40px;
  border-radius: 50px;
  color: black;
  font-weight: 600;
  margin: 10px 0;
  cursor: pointer;
  font-size: 1rem;
  font-family: "Poppins", sans-serif;
}

.btn:hover {
  background-color: #394a68;
  color: white;
}

#p3
{
	position:fixed; 
    left:90.5%;
    top:3.3%;
    color: black;
    font-family: "Poppins", sans-serif;
    font-size: 13px;
}

.home{
    position: fixed;
    left: 84.9%;
    top: .6%;
    z-index: 1;
    }

.home img{
     /* height:35px;
     width: 37px;  */
	 width: 40px;
	height: 33px;
        }


#p1
    {
    position:fixed; 
    left:85%;
    top:3.3%;
    color: black;
    font-family: "Poppins", sans-serif;
    font-size: 13px;
    }

	.Gmsg{
            position: fixed;
            left: 73%;
            top: .5%;
            z-index: 1;
        }

        .Gmsg img{
            height:35px;
            width: 45px; 
        }
     
        
        #p2
        {
            position:fixed; 
            left:72.2%;
            top:3.3%;
            color: black;
            font-family: "Poppins", sans-serif;
            font-size: 13px;
        }

		
        .profile{
            position: fixed;
            left: 79%;
            top: .5%;
            z-index: 1;
        }

        .profile img{
            height:35px;
            width: 40px; 
        }
     
       
        #p4
        {
            position:fixed; 
            left:79.2%;
            top:3.3%;
            color: black;
            font-family: "Poppins", sans-serif;
            font-size: 13px;
        }

/* Left Bar */

.sidebarleft
{
	width: 200px;
	/*height: 100px;*/
	background-color: #FFFFFF;
	position: fixed;
	border: 1px solid #B7B7B7;
	border-radius: 10px;
	box-shadow: 2px 6px 6px #999999;
}
/* .sidebarleft img
{
	width: 150px;
	height: 150px;
	padding: 25px;
	padding-bottom: 10px;
	border-radius: 100%;
} */

.sidebarleft #sidename
{
	text-align: center;
	position: relative;
	top: -25px;
	margin-top: 15px;
	font-size: 17px;
	font-family: "Comic Sans MS";
	/* font-family: "Poppins", sans-serif; */
	font-weight: bold;
	padding-left: 10px;
	padding-right: 10px;
}
.sidebarleft p
{
	text-align: center;
	margin: 0px;
	font-size: 12px;
	font-family: "verdana";
	padding-left: 10px;
	padding-right: 10px;
	color: #525252;
}

#viewall
{
	display: block;
	/*margin-left: 75px;*/
	margin: 0 auto;
	font-size: 13px;
	border-radius: 5px;
	border: 0px;
	outline: 0px;
	background-color: #5995fd;
	color: white;
	text-decoration: none;
	width: 55px;
	text-align: center;
	padding: 2px;
	margin-bottom: 15px;
}

#viewall:hover
{
	background-color: #4F82C3;
}

.sidebarleft hr
{
	width: 80%;
	border: 0.8px solid #B7B7B7;
	margin-bottom: 15px;
}


#logout
{

	margin: 2px;
	margin-top: 18px;
	text-align: center;
	background-color: #5995fd;border-radius: 10px;
    margin-bottom: 18px;
}

#logout a
{
	display: block;
	color: black;
	font-size: 14px;
	text-decoration: none;
	font-weight: bold;
	padding: 4px;
    
}

#logout a:hover
{
	color: white;
}



/* Left Bar */

.timeline img{
    width: 19px;
    height: 19px;
    padding-left: 40px;
    padding-top: 5px;
    cursor: pointer;
}


.tlp1 p{
    float: right;
    padding-right: 40px;
    color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
}
.tlp2 p{
    float: right;
    padding-right: 57px;
    color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
}
.tlp3 p{
    float: right;
    padding-right: 77px;
    color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
}.tlp4 p{
    float: right;
    padding-right: 70px;
    color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
}.tlp5 p{
    float: right;
    padding-right: 32px;
    color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
}.tlp6 p{
    float: right;
    padding-right: 60px;
    color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
}

/* option 1 */
.option{margin-top: 20px;}
.option img
{
	width: 18px;
    height: 18px;
    cursor: pointer;
	padding-left: 30px;

}
.option p
{
	float:inline-end;
	margin-top: -4px ;
	color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
	padding-right: 75px;
}

/* option 2 */
.option1{margin-top: 10px;}

.option1 img
{
	width: 18px;
    height: 18px;
    cursor: pointer;
	padding-left: 30px;

}
.option1 p
{
	float:inline-end;
	margin-top: -25px ;
	color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
	padding-right: 90px;
}

/* option 2 */
.option2{margin-top: 10px;}

.option2 img
{
	width: 18px;
    height: 18px;
    cursor: pointer;
	padding-left: 30px;

}
.option2 p
{
	float:inline-end;
	margin-top: -25px ;
	color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
	padding-right: 83px;
}

/* option 3 */
.option3{margin-top: 10px;}
.option3 img
{
	width: 18px;
    height: 18px;
    cursor: pointer;
	padding-left: 30px;

}
.option3 p
{
	float:inline-end;
	margin-top: -25px ;
	color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
	padding-right: 10px;
}

/* option 4 */
.option4{margin-top: 10px;}
.option4 img
{
	width: 18px;
    height: 18px;
    cursor: pointer;
	padding-left: 30px;

}
.option4 p
{
	float:inline-end;
	margin-top: -25px ;
	color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
	padding-right: 60px;
}
/* option 5 */
.option5{margin-top: 10px;}
.option5 img
{
	width: 18px;
    height: 18px;
    cursor: pointer;
	padding-left: 30px;

}
.option5 p
{
	float:inline-end;
	margin-top: -25px ;
	color: black;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    font-family: "Poppins", sans-serif;
	padding-right: 84px;
}
	</style>
</head>
<body id="body">

<!--Head background-->
<div style="position:fixed;
		left:0;
		top:0; 
		height:8.4%; 
		width:100%; 
		z-index:1; 
		background:#5995fd">   
</div>
<!--Head fb text-->
<div style="position:fixed;
			left:4.05%;
			top:-2%;
			font-size:x-large;
			font-weight:900; 
			z-index:3;"> 
			<!-- <a href="../fb_home/Home.php"
			 style="color:#FFFFFF; text-decoration:none;" 
			 onMouseOver="on_head_fb_text()" 
			 onMouseOut="out_head_fb_text()">
			  <font face="myFbFont"> facebook </font> </a> -->
			  <a href="../fb_home/Home.php" 
			style="color:#FFFFFF; text-decoration:none;" >
			<p style='font-family: "Poppins", sans-serif;'>WeConnect</p>
		</a> 
			   </div>
<!--Head fb text background-->
<!-- <div style="position:fixed;left:4%;
	top:1%; height:5%; width:8%; 
	z-index:2; background:#4A63A5; 
	display:none;" id="head_fb_text_backgraound">  
	 </div> -->

<!-- <div style="position:fixed; left:12.7%; top:1.6%; z-index:2;">  
<img src="background_file/background_icons/request.jpg"> </div> -->
<!-- <div style="position:fixed; 
left:14.7%; 
top:1.6%; 
z-index:2;">
 <a href="../fb_home/Group_Message.php"> 
 <img src="background_file/background_icons/messages.jpg">
  </a> 
</div> -->

<div class="Gmsg" style="">
    <a style=" text-decoration:none;" href="../fb_home/Group_Message.php" onmouseover="headerchange(2);" onmouseout="headerorigin(2);">
    <img src="background_file/background_icons/1/message.png" id="message">
    <p id="p2">Messages</p></a>
</div>
<!-- <div style="position:fixed; left:16.7%; top:1.6%; z-index:2;"> 
 <img src="background_file/background_icons/notifications.jpg">  </div> -->

<script>
	function bcheck()
	{
		s=document.fb_search.search1.value;
		
		if(s=="")
		{
			return false;
		}
		return true;
	}
</script>
<!-- <form name="fb_search" action="../fb_home/Search_Display_submit.php" method="get" onSubmit="return bcheck()">
	<div style="position:fixed; left:19%; top:1.2%; z-index:2;"> <input type="text" name="search1" placeholder="Search for people" style="height:25; width:500;" onKeyUp="searching();" id="search_text1"> </div>
	
	<div id="searching_ID"></div> 
	
	<div style="position:fixed; left:54.2%;top:1.6%; z-index:2;">
	<input type="submit" value=" " style="background-image:url(background_file/background_icons/search.png);">
	</div>
</form> -->

<form name="fb_search" action="../fb_home/Search_Display_submit.php" method="get" onSubmit="return bcheck()">
            <div style="position: fixed;left:19%; top:-.5%; z-index:1;">
                <div class="input-field">
                 <i class="fa fa-search" aria-hidden="true"></i>
                 <input type="text" name="search1"  onKeyUp="searching();" id="search_text1" placeholder="Search for people" > 
                </div>
                </div>
            
            <div id="searching_ID"></div> 
        
            <div style="position:fixed; left:58.2%;top:-.5%; z-index:1;"> 
            <input class="btn" type="submit" value="Search">
            </div>
 </form>
	
<div style="position:fixed; left:71.8%; top:0.6%; z-index:2;">
	<table cellspacing="0">
	<tr id="hedarname2">
	
		<!-- <td style="padding-left:7;" 
		id="head_img" onMouseOver="head_pro_pic_over()" 
		onMouseOut="head_pro_pic_out()"> 
		<a href="Profile.php"> 
		 <img src="../../fb_users/<?php echo $gender; ?>/<?php echo $user; ?>/Profile/<?php echo $img; ?>" 
		 style="height:27; width:25;"> 
		 </a> 
		 </td> -->
		 <div class="profile">
            <a href="Profile.php" style="text-decoration:none;" onmouseover="headerchange(4);" onmouseout="headerorigin(4);">
            <img src="background_file/background_icons/1/profile.png" id="profile">
            <p id="p4">Profile</p>
        </div>
		
		<!-- <td id="head_name_bg" onMouseOver="head_pro_pic_over()" 
		onMouseOut="head_pro_pic_out()">
		 <a href="Profile.php" id="head_name_font" 
		 style="color:#DEDEEF; font-size:12; 
		 font-weight:900;font-family:lucida Bright;
		  text-transform:capitalize; text-decoration:none;"> &nbsp;  <?php echo $name; ?> &nbsp;</a> </td> -->
		<!-- <td style="color:#DEDEEF;"> | </td> -->


		<!-- <td id="head_home_bg" onMouseOver="head_home_over()"
		 onMouseOut="head_home_out()"> 
		 <a href="../fb_home/Home.php" id="head_home_font" 
		 style="color:#DEDEEF; font-size:12; font-weight:900;
		 font-family:lucida Bright; text-decoration:none;">
		  &nbsp; Home &nbsp; </a>
		   </td> -->

		   <td class="home"> 
			<div class="home">
            <a href="../fb_home/Home.php" 
				style="text-decoration:none;" 
				onmouseover="headerchange(1);"
				 onmouseout="headerorigin(1);">
                <img src="background_file/background_icons/1/home.png" id="home">
                <p id="p1">Home</p>
            </a> 
        	</div>
		</td>
        <!-- <td style="color:#DEDEEF;">|</td> -->
	</tr>
	</table>
</div>

<!--fb option-->
<script src="background_file/background_js/options.js"></script>

        <!-- <div style="position:fixed; 
		left:97%; top:0.4%; z-index:2;"> 
		<img src="background_file/background_icons/nexusae0_home_settings_icon2.png" 
		height="35" width="35" onClick="open_option()"> </div> -->
		<div style="position:fixed; 
			left:90.9%; 
			top:0.4%; 
			z-index:1;
			cursor: pointer;"> 
				<img src="background_file/background_icons/1/settings.png" 
				height="35" 
				width="35" 
				onClick="open_option()"> 
				<p id="p3" onClick="open_option()">Setting</p>
		</div>

		       
<div style="display:none" id="option">

<div style="position:fixed;
	 left:90.9%; 
	 top:0.4%; 
	 z-index:1;
	 cursor: pointer;"> 
	 	<img src="background_file/background_icons/1/settings.png" 
		 	height="35" 
			width="35" 
			onClick="close_option()"> 
			<p id="p3" onClick="close_option()">Setting</p>
			
</div>
		<div style=
		"width: 200px;
		position:fixed; 
			left:85%; 
			top:8.5%; 
			background-color: #FFFFFF;
			height:auto;
			border: 1px solid #B7B7B7;
			border-radius: 10px;
			box-shadow: 2px 6px 6px #999999;">

					<div class="option"> 
					<a href="../fb_profile/Profile.php">
						<img src="background_file/background_icons/1/news.png" onMouseOver="head_timeline_over()" 
					onMouseOut="head_timeline_out()">
						<p id="head_timeline" 
					onMouseOver="head_timeline_over()" 
					onMouseOut="head_timeline_out()" >Tmeline</p>
					</a> 
					</div>
					<div class="option1"> 
					<a href="../fb_profile/about.php"> 
						<img src="background_file/background_icons/1/profile.png" onMouseOver="head_about_over()" onMouseOut="head_about_out()">
						<p id="head_about" 
					onMouseOver="head_about_over()" 
					onMouseOut="head_about_out()">About</p>
					</a> 
					</div>
					<div class="option2"> 
					<a href="../fb_profile/photos.php"> 
						<img src="background_file/background_icons/1/image.png"
						onMouseOver="head_photos_over()" 
					onMouseOut="head_photos_out()">
						<p id="head_photos" 
		onMouseOver="head_photos_over()" 
		onMouseOut="head_photos_out()">Photos</p>
					</a> 
					</div>
					<div class="option3"> 
					<a href="Settings.php"> 
						<img src="background_file/background_icons/1/settings.png" onMouseOver="head_settings_over()" 
					onMouseOut="head_settings_out()">
						<p id="head_settings" 
			onMouseOver="head_settings_over()" 
			onMouseOut="head_settings_out()">Account Setting</p>
					</a> 
					</div>
					<div class="option4"> 
					<a href="feedback.php">
						<img src="background_file/background_icons/1/feedback.png" 
						onMouseOver="head_feedback_over()" 
				onMouseOut="head_feedback_out()">
						<p id="head_feedback" 
			onMouseOver="head_feedback_over()" 
			onMouseOut="head_feedback_out()">Feedback</p>
					</a> 
					</div>
					<div class="option5"> 
					<a href="../fb_logout/logout.php">  
						<img src="background_file/background_icons/1/logout.png" 
						onMouseOver="head_logout_over()" 
				onMouseOut="head_logout_out()">
						<p id="head_logout" 
			onMouseOver="head_logout_over()" 
			onMouseOut="head_logout_out()">Logout</p>
					</a> 
					</div>
		
		</div>
        
</div>
           
<!--         
<div style="display:none" id="option">

<div style="position:fixed; left:97%; top:0.4%; z-index:2;"> <img src="background_file/background_icons/nexusae0_home_settings_icon2.png" height="35" width="35" onClick="close_option()"> </div>

        <div style="position:fixed; left:85%; top:6%; z-index:3; background:#FFF; height:32%; width:14.8%; box-shadow:0px 2px 10px 1px rgb(0,0,0);"> </div>
        
         <div style="position:fixed; left:86%; top:8.5%; z-index:3;">
        <a href="Profile.php"> <img src="img/timeline.png" width="16" height="16" onMouseOver="head_timeline_over()" onMouseOut="head_timeline_out()"></a>
        </div>
        <div style="position:fixed; left:88%; top:5%; z-index:3;">
                 <a href="Profile.php" style="text-decoration:none; color:#000;" id="head_timeline" onMouseOver="head_timeline_over()" onMouseOut="head_timeline_out()" ><h4>Timeline</h4></a> 
        </div>
        <div style="position:fixed; left:86%; top:13.5%; z-index:3;">
             <a href="about.php"> <img src="img/about.png" onMouseOver="head_about_over()" onMouseOut="head_about_out()"> </a>
        </div> 
        <div style="position:fixed; left:88%; top:10%; z-index:3;">
                <a href="about.php" style="text-decoration:none; color:#000;" id="head_about" onMouseOver="head_about_over()" onMouseOut="head_about_out()"><h4>About</h4></a> 
        </div>
        
        <div style="position:fixed; left:85.8%; top:18%; z-index:3;"> <a href="photos.php"> <img src="img/photo&video.PNG" onMouseOver="head_photos_over()" onMouseOut="head_photos_out()"> </a> </div>
<div style="position:fixed; left:88.2%; top:15%; z-index:3;"><a href="photos.php" style="text-decoration:none; color:#000;" id="head_photos" onMouseOver="head_photos_over()" onMouseOut="head_photos_out()"><h4>Photos</h4></a></div>

	<div style="position:fixed; left:85.8%; top:23%; z-index:3;"> <a href="../fb_home/Settings.php"> <img src="img/settings2.png" height="25" width="23" onMouseOver="head_settings_over()" onMouseOut="head_settings_out()"> </a> </div>
<div style="position:fixed; left:88.2%; top:20%; z-index:3;"><a href="../fb_home/Settings.php" style="text-decoration:none; color:#000;" id="head_settings" onMouseOver="head_settings_over()" onMouseOut="head_settings_out()"><h4> Account Settings </h4></a></div>

<div style="position:fixed; left:86.1%; top:27.5%; z-index:3;"> <a href="../fb_home/feedback.php"> <img src="background_file/background_icons/icon-feedback.png" height="20" width="20" onMouseOver="head_feedback_over()" onMouseOut="head_feedback_out()"> </a> </div>
<div style="position:fixed; left:88.3%; top:24.5%; z-index:3;"><a href="../fb_home/feedback.php" style="text-decoration:none; color:#000;" id="head_feedback" onMouseOver="head_feedback_over()" onMouseOut="head_feedback_out()"><h4> Feedback </h4></a></div>

<div style="position:fixed; left:86%; top:32.5%; z-index:3;"> <a href="../fb_logout/logout.php"> <img src="background_file/background_icons/logout.png" height="20" width="20" onMouseOver="head_logout_over()" onMouseOut="head_logout_out()"> </a> </div>
<div style="position:fixed; left:88.3%; top:29.1%; z-index:3;"><a href="../fb_logout/logout.php" style="text-decoration:none; color:#000;" id="head_logout" onMouseOver="head_logout_over()" onMouseOut="head_logout_out()"><h4> Logout </h4></a></div>
</div> -->
		
<!--left hr-->
<hr style="position:absolute;left:15%;top:4.8%;height:55%;width:0; border-color:#CCCCCC; box-shadow:-1px 0px 5px 0px rgb(0,0,0);">
<!--right hr-->
<hr style="position:absolute;left:85.01%;top:4.8%;height:55.1%;width:0; border-color:#CCCCCC;box-shadow:1px 0px 5px 0px rgb(0,0,0); ">
<!--1st bottom hr-->
<hr style="position:absolute;left:15%;top:59.5%;height:0%;width:70.15%; border-color:#CCCCCC; box-shadow:0px 5px 5px 1px rgb(0,0,0);">

<!--cover img-->
<?php 
	$query3=mysqli_query($con,"select * from user_cover_pic where user_id=$userid");
	$rec3=mysqli_fetch_array($query3);
	$cover_img=$rec3[2];
	
	$que_post_bg=mysqli_query($con,"select * from user_post where user_id=$userid");
	$count_bg=mysqli_num_rows($que_post_bg);
	$count_bg=$count_bg+1;
?>
<div style="position:absolute; left:15.11%; top:6%;"> <img src="../../fb_users/<?php echo $gender; ?>/<?php echo $user; ?>/Cover/<?php echo $cover_img; ?>" height="279" width="943" onMouseOver="dis_cover_pic_edit();" onMouseOut="out_cover_pic_edit();" onClick="open_cover_photo()"> </div>

<!--cover pic open dailog box-->
<div style="display:none;" id="cover_pic_open_box">
<div style="position:fixed; background:#3A3E41; opacity: 0.8; left:0%; top:0%; height:100%; width:100%; z-index:3" onClick="close_cover_photo()"></div>
<div style="position:fixed; background:#FFF; left:17%; top:5%; height:90%; width:65.5%; z-index:3"></div>
<div style="position:fixed; left:20%; top:10%;z-index:4;">
<img src="../../fb_users/<?php echo $gender; ?>/<?php echo $user; ?>/Cover/<?php echo $cover_img; ?>" style="height:500; width:800; ">
</div>
</div>

<?php
	$count1=mysqli_num_rows($query3);
	if($count1>0)
	{
?>

<!--cover img change button-->
<div style="position:absolute; left:75%; top:30%; z-index:1; display:none;" id="edit_cover_button" > <input type="button" onMouseOver="dis_cover_pic_edit();" value="Change Cover" onMouseOut="out_cover_pic_edit();" onClick="Change_cover_pic()"> </div>

<!--Cover change dailog box-->
<div style="display:none;" id="change_cover_pic_dailogbox"> 
<div style="position:fixed; background:#3A3E41; opacity: 0.8; left:0%; top:0%; height:100%; width:100%; z-index:3"></div>
<div style="position:fixed; background:#3B5998; left:30%; top:20%; height:10%; width:35%; z-index:3"></div>
<div style="position:fixed;  left:31%; top:22%; z-index:3">  <img src="background_file/background_icons/upload_profile_pic.png" height="45" width="50"> </div>
<div style="position:fixed;  left:35%; top:19%; z-index:3">
<h1 style="color:#FFFFFF;"> Upload Cover Picture </h1> </div>
<div style="position:fixed;  left:63.7%; top:19%; z-index:4">  <input type="button" style="height:22; width:22; background:url(background_file/background_icons/exit.png) no-repeat; border:none;" onClick="hide_cover_change_box()"> </div>

<form method="post" enctype="multipart/form-data" name="posting_pic"  onSubmit="return cover_Img_check();">
	<div style="position:fixed; left:35%; top:40%; z-index:4;"> <input type="file" name="file2" id="img"> </div>
	<div style="position:fixed; left:53%; top:40%; z-index:4;"> <input type="submit" value="Upload" name="file2" id="upload_button"> </div>
</form>


<div style="position:fixed; background:#FFFFFF; left:30%; top:30%; height:30%; width:35%; z-index:3"></div>
<div style="position:fixed;left:30.1%;top:54%; height:6%; width:34.9%;  background:#E9EAED; z-index:3; ">   </div>
<!--Cover pic change dailog box boder-->
<div style="position:fixed;left:29.9%; top:20%; height:0.7%; width:35.1%; background-color:#666666; z-index:3; box-shadow:0px -6px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:29.9%; top:20%; height:40.1%; width:0.3%; background-color:#666666; z-index:3; box-shadow:-5px 0px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:29.9%; top:60.1%; height:0.7%; width:35.1%; background-color:#666666; z-index:3; box-shadow:0px 6px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:64.7%; top:20%; height:40.1%; width:0.3%; background-color:#666666; z-index:3;box-shadow:5px 0px 10px 1px rgb(0,0,0);  "> </div>

</div>

<?php
	}
?>

<!--cover img add button-->
<div style="position:absolute; left:75%; top:30%; z-index:1; display:none;" id="edit_cover_button" > <input type="button" onMouseOver="dis_cover_pic_edit();" value="Add Cover" onMouseOut="out_cover_pic_edit();" onClick="upload_cover_pic()"> </div>

<!--Cover pic add dailog box-->
<div style="display:none;" id="upload_cover_pic_dailogbox"> 
<div style="position:fixed; background:#3A3E41; opacity: 0.8;  left:0%; top:0%; height:100%; width:100%; z-index:3"></div>
<div style="position:fixed; background:#3B5998; left:30%; top:20%; height:10%; width:35%; z-index:3"></div>
<div style="position:fixed;  left:31%; top:22%; z-index:3">  <img src="background_file/background_icons/upload_profile_pic.png" height="45" width="50"> </div>
<div style="position:fixed;  left:35%; top:19%; z-index:3">
<h1 style="color:#FFFFFF;"> Upload Cover Picture </h1> </div>
<div style="position:fixed;  left:63.7%; top:19%; z-index:4">  <input type="button" style="height:22; width:22; background:url(background_file/background_icons/exit.png) no-repeat; border:none;" onClick="hide_cover_add_box()"> </div>

<form method="post" enctype="multipart/form-data" name="posting_pic"  onSubmit="return cover_Img_check();">
	<div style="position:fixed; left:35%; top:40%; z-index:4;"> <input type="file" name="file1" id="img"> </div>
	<div style="position:fixed; left:53%; top:40%; z-index:4;"> <input type="submit" value="Upload" name="file1" id="upload_button"> </div>
</form>


<div style="position:fixed; background:#FFFFFF; left:30%; top:30%; height:30%; width:35%; z-index:3"></div>
<div style="position:fixed;left:30.1%;top:54%; height:6%; width:34.9%;  background:#E9EAED; z-index:3; ">   </div>
<!--Cover pic add dailog box boder-->
<div style="position:fixed;left:29.9%; top:20%; height:0.7%; width:35.1%; background-color:#666666; z-index:3; box-shadow:0px -6px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:29.9%; top:20%; height:40.1%; width:0.3%; background-color:#666666; z-index:3; box-shadow:-5px 0px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:29.9%; top:60.1%; height:0.7%; width:35.1%; background-color:#666666; z-index:3; box-shadow:0px 6px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:64.7%; top:20%; height:40.1%; width:0.3%; background-color:#666666; z-index:3;box-shadow:5px 0px 10px 1px rgb(0,0,0);  "> </div>

</div>



<!--Profile pic ,name-->
<div style="position:absolute; left:16.5%; top:33%; z-index:1;">
	<table border="0">
	<tr>
		<td>  <img src="../../fb_users/<?php echo $gender; ?>/<?php echo $user; ?>/Profile/<?php echo $img; ?>" style="height:150; width:150;" onMouseOver="dis_pro_pic_edit();" onMouseOut="out_pro_pic_edit();" onClick="open_profile_photo()">  </td>
		<td>  &nbsp; &nbsp; <a href="../fb_profile/Profile.php" onMouseOver="left_name_over()" onMouseOut="left_name_out()" style="color:#FFFFFF; font-size:16; font-weight:900;font-family:lucida Bright; text-transform:capitalize; text-decoration:none; background-color:#000000;" id="left_name">   <?php echo $name; ?>  </a> </td>
	</tr>
	</table>
</div>

<!--Profile pic white bg-->
<div style="position:absolute;left:16.3%; top:32.7%; height:25.3%; width:12%; background-color:#FFFFFF; "> </div>

<!--Profile pic black border-->
<div style="position:absolute;left:16.25%; top:32.6%; height:0.10%; width:12.1%; background-color:#CCCCCC; "> </div>
<div style="position:absolute;left:16.25%; top:32.65%; height:25.5%; width:0.06%; background-color:#CCCCCC; "> </div>
<div style="position:absolute;left:16.25%; top:58%; height:0.3%; width:12.1%; background-color:#CCCCCC; z-index:1"> </div>
<div style="position:absolute;left:28.3%; top:32.65%; height:25.5%; width:0.06%; background-color:#CCCCCC; z-index:1; "> </div>

<!--Profile change button-->
<div style="position:absolute; left:17.4%; top:52%; z-index:1; display:none;" id="edit_pro_button" > <input type="button" value="Edit Profile Picture" onMouseOver="dis_pro_pic_edit();" onMouseOut="out_pro_pic_edit();" onClick="upload_pro_pic()"> </div>

<!--profile pic open dailog box-->
<div style="display:none;" id="profile_pic_open_box">
<div style="position:fixed; background:#3A3E41; opacity: 0.8; left:0%; top:0%; height:100%; width:100%; z-index:3" onClick="close_profile_photo()"></div>
<div style="position:fixed; background:#FFF; left:17%; top:5%; height:90%; width:65.5%; z-index:3"></div>
<div style="position:fixed; left:20%; top:10%;z-index:4;">
<img src="../../fb_users/<?php echo $gender; ?>/<?php echo $user; ?>/Profile/<?php echo $img; ?>" style="height:500; width:800; ">
</div>
</div>

<!--profile pic open dailog box-->
<div style="display:none;" id="profile_pic_open_box">
<div style="position:fixed; background:#3A3E41; opacity: 0.8; left:0%; top:0%; height:100%; width:100%; z-index:3" onClick="close_profile_photo()"></div>
<div style="position:fixed; background:#FFF; left:17%; top:5%; height:90%; width:65.5%; z-index:3"></div>
<div style="position:fixed; left:20%; top:10%;z-index:4;">
<img src="../../fb_users/<?php echo $gender; ?>/<?php echo $user; ?>/Profile/<?php echo $img; ?>" style="height:500; width:800; ">
</div>
</div>

<!--Profile change dailog box-->
<div style="display:none;" id="upload_pic"> 
<div style="position:fixed; background:#3A3E41; opacity: 0.8; left:0%; top:0%; height:100%; width:100%; z-index:3"></div>
<div style="position:fixed; background:#3B5998; left:30%; top:20%; height:10%; width:35%; z-index:3"></div>
<div style="position:fixed;  left:31%; top:22%; z-index:3">  <img src="background_file/background_icons/upload_profile_pic.png" height="45" width="50"> </div>
<div style="position:fixed;  left:35%; top:19%; z-index:3">
<h1 style="color:#FFFFFF;"> Upload Profile Picture </h1> </div>
<div style="position:fixed;  left:63.7%; top:19%; z-index:5;">  <input type="button" style="height:22; width:22; background:url(background_file/background_icons/exit.png) no-repeat; border:none;" onClick="hide_profile_change_box()"> </div>

<form method="post" enctype="multipart/form-data" name="posting_pic"  onSubmit="return profile_Img_check();">
	<div style="position:fixed; left:35%; top:40%; z-index:4;"> <input type="file" name="file" id="img1"> </div>
	<div style="position:fixed; left:53%; top:40%; z-index:4;"> <input type="submit" value="Upload" name="file" id="upload_button"> </div>
</form>


<div style="position:fixed; background:#FFFFFF; left:30%; top:30%; height:30%; width:35%; z-index:3"></div>
<div style="position:fixed;left:30.1%;top:54%; height:6%; width:34.9%;  background:#E9EAED; z-index:3; ">   </div>
<!--Profile change dailog box boder-->
<div style="position:fixed;left:29.9%; top:20%; height:0.7%; width:35.1%; background-color:#666666; z-index:4; box-shadow:0px -6px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:29.9%; top:20%; height:40.1%; width:0.3%; background-color:#666666; z-index:4; box-shadow:-5px 0px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:29.9%; top:60.1%; height:0.7%; width:35.1%; background-color:#666666; z-index:4; box-shadow:0px 6px 10px 1px rgb(0,0,0); "> </div>
<div style="position:fixed;left:64.7%; top:20%; height:40.1%; width:0.3%; background-color:#666666; z-index:4;box-shadow:5px 0px 10px 1px rgb(0,0,0);  "> </div>

</div>

<!--Profile,name then white bottam-->
<div style=" background:#FFFFFF; position:absolute; left:15.1%; top:50.6%; height:10%; width:69.9%; z-index:-1;"> </div>

<div style="position:absolute;left:29.9%; top:51%; height:9.8%; width:0.05%; background-color:#717171; z-index:1;"> </div>
<div style="position:absolute;left:37%; top:51%; height:9.8%; width:0.05%; background-color:#717171; z-index:1; "> </div>
<div style="position:absolute;left:43%; top:51%; height:9.8%; width:0.05%; background-color:#717171; z-index:1; "> </div>
<div style="position:absolute;left:51.6%; top:51%; height:9.8%; width:0.05%; background-color:#717171; z-index:1; "> </div>

<script> 
	function on_timeline_txt()
	{
		document.getElementById("timeline_txt_background").style.display='block';
	}
	function out_timeline_txt()
	{
		document.getElementById("timeline_txt_background").style.display='none';
	}
	function on_about_txt()
	{
		document.getElementById("about_txt_background").style.display='block';
	}
	function out_about_txt()
	{
		document.getElementById("about_txt_background").style.display='none';
	}
	function on_photos_txt()
	{
		document.getElementById("photos_txt_background").style.display='block';
	}
	function out_photos_txt()
	{
		document.getElementById("photos_txt_background").style.display='none';
	}
</script>

<?php
	include("background_file/background_error/background_error.php");
?>

<!--Online-->
<script>
		function up_online()
		{
		 	document.getElementById("online_bg").style.display='block';
			document.getElementById("down_onlne").style.display='block';
			document.getElementById("down_onlne_img").style.display='block';
			document.getElementById("up_online").style.display='none';
			document.getElementById("up_online_img").style.display='none';
		}
		function down_online()
		{
		 	document.getElementById("online_bg").style.display='none';
			document.getElementById("down_onlne").style.display='none';
			document.getElementById("down_onlne_img").style.display='none';
			document.getElementById("up_online").style.display='block';
			document.getElementById("up_online_img").style.display='block';
		}
</script>
<div style="display:none;" id="online_bg">
<div style="position:fixed; left:84%; top:6%; background-color:#7F7F7F;  height:89.2%; width:16%; z-index:2;"></div>

<?php
	 $query_online=mysqli_query($con,"select * from user_status where status='Online'");
	 $online_count=mysqli_num_rows($query_online);
	  $online_count=$online_count-1;
	  if($online_count==0)
	 {
?>

	<div style="position:fixed; left:89%; top:8%; color:#FFF; z-index:2;"> Not found </div>
<?php
	 }
?>
	<div style="position:fixed; left:84.5%; top:6%; z-index:2;">
	<table>
<?php
	 while($online_data=mysqli_fetch_array($query_online))
	 {
	  	$online_user_id=$online_data[0];
		$query_online_user_data=mysqli_query($con,"select * from users where user_id=$online_user_id");
		$query_online_user_pic=mysqli_query($con,"select * from user_profile_pic where user_id=$online_user_id");
		$fetch_online_user_info=mysqli_fetch_array($query_online_user_data);
		$fetch_online_user_pic=mysqli_fetch_array($query_online_user_pic);
		$online_user_name=$fetch_online_user_info[1];
		$online_user_Email=$fetch_online_user_info[2];
		$online_user_gender=$fetch_online_user_info[4];
		$online_user_pic=$fetch_online_user_pic[2];
			
			if($user!=$online_user_Email)
            {
?>
			 <tr>
			   	   <td> <a href="../fb_view_profile/view_profile.php?id=<?php echo $online_user_id; ?>"> <img src="../../fb_users/<?php echo $online_user_gender; ?>/<?php echo $online_user_Email; ?>/Profile/<?php echo $online_user_pic; ?>" height="30" width="30"> </a> </td>
				   <td style="color:#ffffff;"> <a href="../fb_view_profile/view_profile.php?id=<?php echo $online_user_id; ?>" style="text-transform:capitalize; text-decoration:none; color:#ffffff;"> <?php echo $online_user_name; ?> </a> &nbsp; </td>	
				   <td><img src="background_file/background_icons/online_symbol.png"  /></td>   
			 </tr>	
<?php	
			}
	 }
?>
</table>
</div>
</div>



<div style="position:fixed; left:84%; top:95.2%;z-index:2;" id="up_online"> <input type="button" style="height:30; width:216; border:groove;" value="Online(<?php echo $online_count; ?>)" onClick="up_online()"/>  </div>
<div style="position:fixed; left:84%; top:95.2%; display:none;z-index:2;" id="down_onlne"> <input type="button" style=" height:30; width:216; border:groove;" value="Online(<?php echo $online_count; ?>)" onClick="down_online()" />  </div>
<div style="position:fixed; left:88%; top:95.7%;z-index:2;" id="up_online_img"> <img src="background_file/background_icons/online.png" onClick="up_online()" /></div>
<div style="position:fixed; left:88%; top:95.7%;z-index:2; display:none;"id="down_onlne_img"> <img src="background_file/background_icons/online.png" onClick="down_online()" /></div>

</body>
</html>