<?php
	session_start();
	error_reporting(1);
	if(isset($_SESSION['fbuser']))
	{
		$con=mysqli_connect("localhost","root","","weconnect");
		$user_email=$_SESSION['fbuser'];
		$que_user_info=mysqli_query($con,"select * from users where Email='$user_email'");
		$user_data=mysqli_fetch_array($que_user_info);
		$userid=$user_data[0];
		
		if(isset($_POST['feedback']))
		{
			$fb_txt=$_POST['feedback_txt'];
			$star=$_POST['star'];
			$fb_time=$_POST['feedback_time'];
			mysqli_query($con,"insert into feedback(user_id,feedback_txt,star,Date) values($userid,'$fb_txt','$star','$fb_time')");
		}
		
		if(isset($_POST['delete_feedback']))
		{
			$fb_id=intval($_POST['feedback_id']);
			mysqli_query($con,"delete from feedback where feedback_id=$fb_id");
		}
		
		
		include("background.php");
?>
<html>
<head>
<title> WeConnect | Feedback </title>
<style>
#feedback_button
{
	width: 120px;
  background-color: #5995fd;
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
  margin-left: 120px;
}

#feedback_button:hover{
	background-color: #394a68;color: white;}


@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap");

.outerbox{
	width: 820px;
	height: 400px;
		position:absolute; 
			left:20%; 
			top:12%; 
			background-color: #FFFFFF;
			border: 1px solid #B7B7B7;
			border-radius: 10px;
			box-shadow: 2px 6px 6px #999999;

}

.imgclass img{
	width: 400px;
	float: left;
	margin-left: 0px;
	
}


.innerbox{
	position: relative;
	float: right;
	background:#5995fd; 
	height:90%; 
	width:45.4%;
	box-shadow: 2px 6px 6px #999999;
	/* box-shadow:0px 2px 10px 1px rgb(0,0,0); */
	top: 20px;
	right: 20px;
	border-radius: 10px;
}
.innerbox p{
		font-size: 25px;
		font-family: "Poppins", sans-serif;
		font-weight: 600;
		text-align: center;
		margin-top: 10px;
		color: white;
}

.inner2{
	background-color: white;
	height: 260px;
	width: 352px;
	margin-left: 10px;
	margin-top: -10px;
	margin-right: 10px;
	border-radius:10px;
}
.inner2 textarea{
	height:150; width:320;	
	margin: 15px;
	font-family: "Poppins", sans-serif;	
}

.inner3{
	width: 75px;
	margin-left: 20px;
	margin-top: 10px;
	float: left;
}
.inner3 img{
	height: 35px;
	width: 35px;
}

.inner3 select{
	display: block;
width: 30px;
float: right;
margin-top: 8px;
font-family: "Poppins", sans-serif;
cursor: pointer;
font-size: 1rem;
color: black;
font-weight: 600;
 background-color: #5995fd;
 border: none;
 border-radius: 5px;
  -webkit-appearance: none;
  text-align: center;	
}
.inner3 select:hover{
	background-color: #394a68;
  color: white;
}

.tdusername{
	font-family: "Poppins", sans-serif;
}

</style>
<script>
	function blank_feedback_check()
	{
		var feedback_txt=document.feedback_form.feedback_txt.value;
		if(feedback_txt=="")
		{
			return false;
		}
		return true;
	}
	function feedback_name_underLine(fid)
	{
		document.getElementById("uname"+fid).style.textDecoration = "underline";
	}
	function feedback_name_NounderLine(fid)
	{
		document.getElementById("uname"+fid).style.textDecoration = "none"
	}
	
	function time_get()
	{
			d = new Date();
			mon = d.getMonth()+1;
			time = d.getDate()+"-"+mon+"-"+d.getFullYear()+" "+d.getHours()+":"+d.getMinutes();
			feedback_form.feedback_time.value=time;
	}
</script>
</head>
<body>
	
	<!-- <div style="position:absolute; left:25%; top:10%;">
	 <img src="img/icon-feedback.png"> 
	 </div> -->
<!-- 	
    
    <form method="post" name="feedback_form" onSubmit="return blank_feedback_check()">
	
	<div style="position:absolute; left:25.3%; top:32.5%;">
		<textarea name="feedback_txt" maxlength="100" placeholder="What's on your mind?"></textarea>
	</div>	
    <div style="position:absolute; left:26%; top:48.4%;"> <img src="img/star.png"> </div>
    <div style="position:absolute; left:30%; top:50.5%;">
    	<select name="star"> 
			<option value="5"> 5 </option> 
			<option value="4"> 4 </option> 
            <option value="3"> 3 </option> 
			<option value="2"> 2 </option>
            <option value="1"> 1 </option> 
		</select> 
    </div>
    <input type="hidden" name="feedback_time">
    <div style="position:absolute; left:59%; top:50%;">
	 <input type="submit" value="feedback" name="feedback" id="feedback_button" onClick="time_get()"> </div>
    </form> -->

	
<div class="outerbox">

<div class="imgclass">
	<img src="img/1/Feedback-rafiki.png"> 
</div> 

<div class="innerbox">
<p>Feedback</p>

<div class="inner2">

	
<form method="post" name="feedback_form" onSubmit="return blank_feedback_check()">
	<center>
	<textarea name="feedback_txt" maxlength="100" placeholder="What's on your mind?"></textarea>
	</center>	
	<div class="inner3">
    <img src="img/1/star.png">
    	<select name="star"> 
			<option value="5"> 5 </option> 
			<option value="4"> 4 </option> 
            <option value="3"> 3 </option> 
			<option value="2"> 2 </option>
            <option value="1"> 1 </option> 
		</select> 
	</div>
    <input type="hidden" name="feedback_time">
	 <input type="submit" 
	 	value="feedback" 
		 name="feedback" 
		 id="feedback_button" onClick="time_get()">
    </form>
</div>



</div>


</div>

    








<?php
		$que_feedback=mysqli_query($con,"select * from feedback order by feedback_id desc");
?>
    <div style="position:absolute; left:20%; top:80%; background-color: white;border: 1px solid #B7B7B7; border-radius: 10px; box-shadow: 2px 6px 6px #999999; ">
    <table border="0">
<?php
	while($feedback_data=mysqli_fetch_array($que_feedback))
	{
		$feedback_id=$feedback_data[0];
		$fb_user_id=$feedback_data[1];
		$fb_txt=$feedback_data[2];
		$fb_star=$feedback_data[3];
		$fb_time=$feedback_data[4];
		$que_fb_user_info=mysqli_query($con,"select * from users where user_id=$fb_user_id");
		$fb_user_data=mysqli_fetch_array($que_fb_user_info);
		$user_name=$fb_user_data[1];
		$user_email=$fb_user_data[2];
		$user_gender=$fb_user_data[4];
		$que_fb_user_pic=mysqli_query($con,"select * from user_profile_pic where user_id=$fb_user_id");
		$fetch_user_pic=mysqli_fetch_array($que_fb_user_pic);
		$user_pic=$fetch_user_pic[2];
?>
	<tr>
<?php    
    if($fb_user_id==$userid)
    {
?>
	<td colspan="3"align="right" style="border-top:outset; border-top-width:thin;"> 
			<form method="post">  
				<input type="hidden" name="feedback_id" value="<?php echo $feedback_id; ?>" >
				<input type="submit" name="delete_feedback" value=" " style="background-color:#FFFFFF; border:#FFFFFF; background-image:url(img/delete_post.gif); width:2%;"> 
			</form>
     </td>
     <td>  </td>
<?php
	}
	else
	{
?>
	<td colspan="3"align="right" style="border-top:outset; border-top-width:thin;">&nbsp;  </td>
     <td>  </td>
     
			 
<?php
	}
?>
			
     </tr>
    
	<tr>
    	<td style="padding-left:30;" rowspan="2"> <img src="../../fb_users/<?php echo $user_gender; ?>/<?php echo $user_email; ?>/Profile/<?php echo $user_pic; ?>" style="width: 80px; height:80px; border-radius: 100px; " >  </td>
        <td colspan="2" style="padding:7;"> 
		<a href="../fb_view_profile/view_profile.php?id=<?php echo $fb_user_id; ?>" style="text-transform:capitalize; text-decoration:none; color:#5995fd;" onMouseOver="feedback_name_underLine(<?php echo $feedback_id; ?>)" onMouseOut="feedback_name_NounderLine(<?php echo $feedback_id; ?>)" id="uname<?php echo $feedback_id; ?>"> <p class="tdusername"><?php echo $user_name; ?></p> </a>   </td>
       
    </tr>
    <tr>
		<td colspan="2" style=" padding-left:7; "> <p class="tdusername"><?php echo $fb_txt; ?></p></td>
        <td> </td>
        <td> </td>
	</tr>
    <tr>
    	<td> </td>
        <td style=" padding-left:7;"> <span style="color:#999999;" class="tdusername">  Give's <?php echo $fb_star; ?> star </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#999999;" class="tdusername"> <?php echo $fb_time; ?> </span> </td>
        <td> </td>
    </tr>
    <tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr>
<?php
	}
	
?>
   </table></div>
   
   <div style="position:absolute; left:90%; top:100%;" > &nbsp; </div>	

</body>
</html>
<?php
	}
	else
	{
		header("location:../../index.php");
	}
?>