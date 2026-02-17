<html>
<head>
	<script src="background_file/background_js/event.js"></script>
	<script src="background_file/background_js/searching.js"></script>
	<script src="background_file/background_js/searched_reco_event.js">
	</script>
	<script src="background_file/background_js/submited_searched_reco_event.js"></script>
    <link href="../fb_font/font.css" rel="stylesheet" type="text/css">
	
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
            z-index: 2;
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
<body>

<!--Head background-->
<div style="position:fixed;
	left:0;
	top:0; 
	height:8.4%; 
	width:100%; 
	z-index:1; 
	background:#5995fd"
	>  
</div>

<!--Head fb text-->
<div style="position:fixed;
	left:4.05%;
	top:-2%;
	font-size: x-large;
	font-weight:900; 
	z-index:2;"> 
		<a href="Home.php" 
			style="color:#FFFFFF; text-decoration:none;" >
			<p style='font-family: "Poppins", sans-serif;'>WeConnect</p>
		</a> 
</div>



<div class="Gmsg" style="">
    <a style=" text-decoration:none;" href="Group_Message.php" onmouseover="headerchange(2);" onmouseout="headerorigin(2);">
    <img src="background_file/background_icons/1/message.png" id="message">
    <p id="p2">Messages</p></a>
</div>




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



<form name="fb_search" action="Search_Display_submit.php" method="get" onSubmit="return bcheck()">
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
		$img=$rec2[2];
?>
	
<div style="position:fixed; left:71.8%; top:0.6%; z-index:1;">
	<table cellspacing="0">
	<tr id="hedarname2">

		<td> 
		<div class="profile">
            <a href="../fb_profile/Profile.php" style="text-decoration:none;" onmouseover="headerchange(4);" onmouseout="headerorigin(4);">
            <img src="background_file/background_icons/1/profile.png" id="profile">
            <p id="p4">Profile</p>
        </div>

		</td>

		<td class="home"> 
			<div class="home">
            <a href="Home.php" 
				style="text-decoration:none;" 
				onmouseover="headerchange(1);"
				 onmouseout="headerorigin(1);">
                <img src="background_file/background_icons/1/home.png" id="home">
                <p id="p1">Home</p>
            </a> 
        	</div>
		</td>
        
	</tr>
	</table>
</div>

<!--fb option-->
<script src="background_file/background_js/options.js"></script>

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
        
<div style="position:fixed; left:1.5%; top:11.5%; z-index:1;">
        
        <!-- start sidebar left -->
				<div class="sidebarleft">
					<img src="../../fb_users/<?php echo $gender; ?>/<?php echo $user; ?>/Profile/<?php echo $img; ?>" style="width: 150px; height: 150px; padding: 25px; border-radius: 100%;"> 
					<p id="sidename">   <?php echo $name; ?> </p>
					<a href="../fb_profile/Profile.php" id="viewall">View All</a>
					<hr>
					<p id="logout"><a href="../fb_logout/logout.php">Log Out</a></p>
					
					
                    <hr>
					<!-- News Feed Starts -->
                    <div class="tlp1">
					<a href="Home.php" style="" >
						<p id="news_feed" onMouseOver="left_news_feed_over()" onMouseOut="left_news_feed_out()">News Feed</p>
					</a>
					</div>
                    <div class="timeline"> 
					<a href="Home.php"> 
						<img src="background_file/background_icons/1/news.png" onMouseOver="left_news_feed_over()" onMouseOut="left_news_feed_out()">
					</a> 
					</div>
                    
                    <!-- Timeline Started -->
                    <div class="tlp2">
					<a href="../fb_profile/Profile.php">
						<p id="timeline" onMouseOver="left_timeline_over()" onMouseOut="left_timeline_out()" >Timeline</p>
					</a>
					</div>
                    <div class="timeline"> 
					<a href="../fb_profile/Profile.php">
						<img src="background_file/background_icons/1/timeline.png" onMouseOver="left_timeline_over()" onMouseOut="left_timeline_out()" >
					</a>
					</div>

                    <!-- about Started -->
                    <div class="tlp3">
					<a href="../fb_profile/about.php"> 
						<p id="about" onMouseOver="left_about_over()" onMouseOut="left_about_out()">About</p>
					</a>
					</div>
                    <div class="timeline">
					<a href="../fb_profile/about.php"> 
						 <img src="background_file/background_icons/1/profile.png" onMouseOver="left_about_over()" onMouseOut="left_about_out()">
					</a>
					</div>

					<!-- photos Started -->
                    <div class="tlp4">
					<a href="../fb_profile/photos.php">
					<p id="photos" onMouseOver="left_photos_over()" onMouseOut="left_photos_out()">Photos</p>
					</a>
					</div>
                    <div class="timeline">
					<a href="../fb_profile/photos.php">
					 	<img src="background_file/background_icons/1/image.png" onMouseOver="left_photos_over()" onMouseOut="left_photos_out()" >
					</a>
					</div>
					
					<!-- Group Chat Started -->
                    <div class="tlp5">
					<a href="Group_Message.php">
					<p id="group_message" onMouseOver="left_group_message_over()" onMouseOut="left_group_message_out()">Group Chat</p>
					</a>
					
					</div>
                    <div class="timeline">
					<a href="Group_Message.php">
					<img src="background_file/background_icons/1/society.png" onMouseOver="left_group_message_over()" onMouseOut="left_group_message_out()">
					 </a>
						
					</div>
					
					<!-- Setting Started -->
                    <div class="tlp6">
					<a href="Settings.php">
					<p id="settings" onMouseOver="left_settings_over()" onMouseOut="left_settings_out()">Settings</p>
					 </a>
					</div>
                    <div class="timeline" style="margin-bottom: 10px;">
					<a href="Settings.php">
					<img src="background_file/background_icons/1/settings.png" onMouseOver="left_settings_over()" onMouseOut="left_settings_out()">
					</a>
					</div> 	
                    <hr>
				</div>
				<!-- End of sidebar left -->
</div>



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
<div style="position:fixed; left:84%; top:6%; background-color:#000000; opacity:0.5; height:89.2%; width:16%;"></div>

<?php
	 $query_online=mysqli_query($con,"select * from user_status where status='Online'");
	 $online_count=mysqli_num_rows($query_online);
	 $online_count=$online_count-1;
	 
	 if($online_count==0)
	 {
?>
		<div style="position:fixed; left:89%; top:8%; color:#FFF;"> Not found </div>
<?php
     }
?>
	<div style="position:fixed; left:84.5%; top:6%;">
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
			   	   <td>
						<a href="../fb_view_profile/view_profile.php?id=<?php echo $online_user_id; ?>">
							<img src="../../fb_users/<?php echo $online_user_gender; ?>/<?php echo $online_user_Email; ?>/Profile/<?php echo $online_user_pic; ?>" height="30" width="30">
						</a>
					</td>
				   <td style="color:#ffffff;">
				   		 <a href="../fb_view_profile/view_profile.php?id=<?php echo $online_user_id; ?>" style="text-transform:capitalize; text-decoration:none; color:#ffffff;">
							 <?php echo $online_user_name; ?> 
						</a> &nbsp;
					 </td>	
				   <td><img src="background_file/background_icons/online_symbol.png"  /></td>   
			 </tr>
 <?php	            
	  }
	}
?>
</table>
</div>
</div>

<div style="position:fixed; left:84%; top:95.2%;" id="up_online"> <input type="button" style=" height:30; width:216; border:groove;" value="Online(<?php echo $online_count; ?>)" onClick="up_online()"/>  </div>
<div style="position:fixed; left:84%; top:95.2%; display:none;" id="down_onlne"> <input type="button" style=" height:30; width:216; border: groove;" value="Online(<?php echo $online_count; ?>)" onClick="down_online()" />  </div>
<div style="position:fixed; left:88%; top:95.7%;" id="up_online_img"> <img src="background_file/background_icons/online.png" onClick="up_online()" /></div>
<div style="position:fixed; left:88%; top:95.7%; display:none;"id="down_onlne_img"> <img src="background_file/background_icons/online.png" onClick="down_online()" /></div>

</body>
</html>
