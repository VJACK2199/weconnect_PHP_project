<?php
	session_start();
	error_reporting(1);
	if(isset($_SESSION['fbuser']))
	{
		include("background.php");
		$id=$_GET['search1'];
		$user=$_SESSION['fbuser'];
?>
<html>
<head>
<title>WeConnect | <?php echo $id; ?> </title>

</head>
<body>
<?php
	$con=mysqli_connect("localhost","root","","weconnect");
	if($id!='')
	{
		$query1=mysqli_query($con,"select * from users where Name like('%$id%')");
		$count1=mysqli_num_rows($query1);
?>
	<div style="position:absolute; left:22.3%;top:10.5%; z-index:-1;"> <img src="background_file/background_icons/Search1.png" height="25" width="25" /> </div>
	<div style="position:absolute; left:25%;top:7%; z-index:-1;"> <h2> All results </h2> </div>
	<hr style="position:absolute;left:22%;top:15%;height:0;width:55%; border-color:#CCCCCC;">
	
	
	<div style="position:absolute;left:22%;top:20%; z-index:-1;background-color: white;border: 1px solid #B7B7B7;  box-shadow: 2px 6px 6px #999999;">
	<table cellspacing="0" border="0">
<?php
	while($rec1=mysqli_fetch_array($query1))
	{
		$uid=$rec1[0];
		$name=$rec1[1];
		$gender=$rec1[4];
		$userid=$rec1[0];
		$email=$rec1[2];
		$query2=mysqli_query($con,"select * from user_profile_pic where user_id=$userid");
		$rec2=mysqli_fetch_array($query2);
		$img=$rec2[2];
		
		 if($user==$email)
		 {
?>
		<tr>

		<td bgcolor="#FFFFFF" style="padding:15px;" id="Photo1<?php echo $uid ?>"> <a href="../fb_profile/Profile.php"> <img src="../../fb_users/<?php echo $gender; ?>/<?php echo $email; ?>/Profile/<?php echo $img; ?>" style="width: 80px; height:80; border-radius: 100px;"> </a>  </td>
		
		<td onMouseOver="serched_name_over1(<?php echo $uid;?>)" onMouseOut="serched_name_out1(<?php echo $uid;?>)" width="500" bgcolor="#FFFFFF" id="Name_bg1<?php echo $uid; ?>"> <a href="../fb_profile/Profile.php" style=" text-decoration:none; text-transform:capitalize; color:#5995fd; font-family:sans-serif; font-weight:500;" id="Name_font1<?php echo $uid;?>">  <?php echo $name; ?> (Me)</a></td>
		
		</tr>
		<tr>
			<td colspan="2"> <hr style="border-color:white;"> </td>
		</tr>
<?php 
		  }
		  else
		  {
?>
			<tr>

		<td bgcolor="#FFFFFF" style="padding:15px;" id="Photo1<?php echo $uid ?>"> <a href="../fb_view_profile/view_profile.php?id=<?php echo $uid; ?>"> <img src="../../fb_users/<?php echo $gender; ?>/<?php echo $email; ?>/Profile/<?php echo $img; ?>" style="width: 80px; height:80px; border-radius: 100px;"> </a>  </td>
		
		<td onMouseOver="serched_name_over1(<?php echo $uid;?>)" onMouseOut="serched_name_out1(<?php echo $uid;?>)" width="500" bgcolor="#FFFFFF" id="Name_bg1<?php echo $uid; ?>"> <a href="../fb_view_profile/view_profile.php?id=<?php echo $uid; ?>" style=" text-decoration:none; text-transform:capitalize; color:#5995fd; font-weight:500; font-family:sans-serif;" id="Name_font1<?php echo $uid;?>">  <?php echo $name; ?></a></td>
		
		</tr>
		<tr>
			<td colspan="2"> <hr style="border-color:#CCCCCC;"> </td>
		</tr>
<?php
		  }
		}
?>
	</table>
	</div>
<?php
	}
	if($count1==0)
	{ ?>
		
		<div style="position:absolute; left:22%; top:20%; background-color:#FFF9D7; height:8%; width:40%; box-shadow:0px 0px 10px 1px rgb(0,0,0);"> </div>
		<div style="position:absolute; left:22%; top:20%; background-color:#E2C822; height:0.2%; width:40%;"> </div>
		<div style="position:absolute; left:22%; top:20%; background-color:#E2C822; height:8%; width:0.1%;"> </div>
		<div style="position:absolute; left:22%; top:27.9%; background-color:#E2C822; height:0.2%; width:40%;"> </div>
		<div style="position:absolute; left:62%; top:20%; background-color:#E2C822; height:8%; width:0.1%;"> </div>
		<div style="position:absolute; left:23%; top:17.5%;"> <h4> No results found for your query. </h4> </div>
		<div style="position:absolute; left:23%; top:24%; color:#808080;"> Check your spelling or try another term. </div>
		
	<?php	
	}
?>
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
