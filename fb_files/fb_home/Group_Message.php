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
		
		if(isset($_POST['Message_send']))
		{
			$chat_txt=$_POST['chat_txt'];
			$chat_time=$_POST['chat_time'];
			mysqli_query($con,"insert into group_chat(user_id,chat_txt,time) values($userid,'$chat_txt','$chat_time')");
		}
		
		if(isset($_POST['delete_chat']))
		{
			$chat_id=intval($_POST['chat_id']);
			mysqli_query($con,"delete from group_chat where chat_id=$chat_id");
		}
		
		
		include("background.php");
?>
<html>
<head>
<title>WeConnect | Group Chat </title>
<style>
#chat_button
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
  margin-left: 110px;
}
#chat_button:hover{
	background-color: #394a68;color: white;
}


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

.tdusername{
	font-family: "Poppins", sans-serif;
}



</style>
<script>
	function blank_chat_check()
	{
		var chat_txt=document.chat_form.chat_txt.value;
		if(chat_txt=="")
		{
			return false;
		}
		return true;
	}
	function chat_name_underLine(fid)
	{
		document.getElementById("uname"+fid).style.textDecoration = "underline";
	}
	function chat_name_NounderLine(fid)
	{
		document.getElementById("uname"+fid).style.textDecoration = "none"
	}
	
	function time_get()
	{
			d = new Date();
			mon = d.getMonth()+1;
			time = d.getDate()+"-"+mon+"-"+d.getFullYear()+" "+d.getHours()+":"+d.getMinutes();
			chat_form.chat_time.value=time;
	}
</script>
</head>
<body>
<div class="outerbox">

<div class="imgclass">
	<img src="img/1/group-therapy-animate (1).svg"> 
</div> 

<div class="innerbox">
<p>Group Chat</p>

<div class="inner2">	
    <form method="post" name="chat_form" onSubmit="return blank_chat_check()">
	<textarea name="chat_txt" maxlength="511" placeholder="What's on your mind?"></textarea>
   	<input type="hidden" name="chat_time">
    <input type="submit" value="Send" name="Message_send" id="chat_button" onClick="time_get()"> 
    </form>
</div>
</div>
</div>












    
<?php
		$que_chat=mysqli_query($con,"select * from group_chat order by chat_id desc");
?>
    <div style="position:absolute; left:20%; top:80%;background-color: white;border: 1px solid #B7B7B7; border-radius: 10px; box-shadow: 2px 6px 6px #999999;">
    <table border="0">
<?php
	while($chat_data=mysqli_fetch_array($que_chat))
	{
		$chat_id=$chat_data[0];
		$fb_user_id=$chat_data[1];
		$chat_txt=$chat_data[2];
		$chat_time=$chat_data[3];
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
				<input type="hidden" name="chat_id" value="<?php echo $chat_id; ?>" >
				<input type="submit" name="delete_chat" value=" " style="background-color:#FFFFFF; border:#FFFFFF; background-image:url(img/delete_post.gif); width:2%;"> 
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
    	<td style="padding-left:30;" rowspan="2"> <img src="../../fb_users/<?php echo $user_gender; ?>/<?php echo $user_email; ?>/Profile/<?php echo $user_pic; ?>" style="width: 80px; height:80px; border-radius: 100px; ">  </td>
        <td colspan="2" style="padding:7;"> <a href="../fb_view_profile/view_profile.php?id=<?php echo $fb_user_id; ?>" style="text-transform:capitalize; text-decoration:none; color:#5995fd;" onMouseOver="chat_name_underLine(<?php echo $chat_id; ?>)" onMouseOut="chat_name_NounderLine(<?php echo $chat_id; ?>)" id="uname<?php echo $chat_id; ?>"> <p class="tdusername"><?php echo $user_name; ?></p> </a>   </td>
       
    </tr>
   
    
    <?php
	$len=strlen($chat_data[2]);
	if($len>0 && $len<=73)
	{
		$line1=substr($chat_data[2],0,73);
	?>
	<tr>
		<td colspan="2" style="padding-left:7;" class="tdusername"><?php echo $line1; ?> </td>
        <td> </td>
	</tr>
	<?php
	}
	else if($len>73 && $len<=146)
	{
		$line1=substr($chat_data[2],0,73);
		$line2=substr($chat_data[2],73,73);
	?>
	<tr>
		<td colspan="2" style="padding-left:7;"><?php echo $line1; ?> </td>	
        <td> </td>
        
	</tr>
	<tr>
    	<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line2; ?> </td>
        <td> </td>
	</tr>
	<?php
	}
	else if($len>146 && $len<=219)
	{
		$line1=substr($chat_data[2],0,73);
		$line2=substr($chat_data[2],73,73);
		$line3=substr($chat_data[2],146,73);
	?>
	<tr>
		
		<td colspan="2" style="padding-left:7;"><?php echo $line1; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line2; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line3; ?> </td>	
        <td> </td>
	</tr>
	<?php
	}
	else if($len>219 && $len<=292)
	{
		$line1=substr($chat_data[2],0,73);
		$line2=substr($chat_data[2],73,73);
		$line3=substr($chat_data[2],146,73);
		$line4=substr($chat_data[2],219,73);
	?>
	<tr>
		<td colspan="2" style="padding-left:7;"><?php echo $line1; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line2; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line3; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line4; ?> </td>	
        <td> </td>
	</tr>
	
	
	<?php
	}
	else if($len>292 && $len<=365)
	{
		$line1=substr($chat_data[2],0,73);
		$line2=substr($chat_data[2],73,73);
		$line3=substr($chat_data[2],146,73);
		$line4=substr($chat_data[2],219,73);
		$line5=substr($chat_data[2],292,73);
	?>
	<tr>
		<td colspan="2" style="padding-left:7;"><?php echo $line1; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line2; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line3; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line4; ?> </td>	
        <td> </td>
	</tr>
	
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line5; ?> </td>	
        <td> </td>
	</tr>
	
	
	<?php
	}
	else if($len>365 && $len<=438)
	{
		$line1=substr($chat_data[2],0,73);
		$line2=substr($chat_data[2],73,73);
		$line3=substr($chat_data[2],146,73);
		$line4=substr($chat_data[2],219,73);
		$line5=substr($chat_data[2],292,73);
		$line6=substr($chat_data[2],365,73);
	?>
	<tr>
		<td colspan="2" style="padding-left:7;"><?php echo $line1; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td></td>
		<td colspan="2" style="padding-left:7;"><?php echo $line2; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line3; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line4; ?> </td>	
        <td> </td>
	</tr>
	
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line5; ?> </td>	
        <td> </td>
	</tr>
	
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line6; ?> </td>
        <td> </td>	
	</tr>
	
	<?php
	}
	else if($len>438 && $len<=511)
	{
		$line1=substr($chat_data[2],0,73);
		$line2=substr($chat_data[2],73,73);
		$line3=substr($chat_data[2],146,73);
		$line4=substr($chat_data[2],219,73);
		$line5=substr($chat_data[2],292,73);
		$line6=substr($chat_data[2],365,73);
		$line7=substr($chat_data[2],438,73);
	?>
	<tr>
		<td colspan="2" style="padding-left:7;"><?php echo $line1; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line2; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line3; ?> </td>	
        <td> </td>
	</tr>
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line4; ?> </td>	
        <td> </td>
	</tr>
	
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line5; ?> </td>	
        <td> </td>
	</tr>
	
	<tr>
		<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line6; ?> </td>	
        <td> </td>
	</tr>
	
	<tr>
    	<td> </td>
		<td colspan="2" style="padding-left:7;"><?php echo $line7; ?> </td>	
        <td> </td>
	</tr>
    <?php
	}
    ?>
    
    <tr>
    	<td> </td>
        <td> &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#999999;" class="tdusername"> <?php echo $chat_time; ?> </span> </td>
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