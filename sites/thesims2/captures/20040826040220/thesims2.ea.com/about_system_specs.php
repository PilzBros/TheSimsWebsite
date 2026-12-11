<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>The Sims&trade; 2</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" type="text/css" href="stylesheets/main.css">
<SCRIPT LANGUAGE="JavaScript">

		// this is the sticky button handler
		function stickyButtonHandler(srcRef) {
			xsImageName="button" + "_" + srcRef; 
			if (xsImageName == "button_" + whichButton) {
				document.images[srcRef].src = "/images/" + xsImageName + "_yellow.gif";
			} else {
				document.images[srcRef].src = "/images/" + xsImageName + "_blue.gif";
			}
		}


		// change the image xsImageName to the xsImageSrc
		function changeImages(xsImageName, xsImageSrc) {
			if (document.images && (preloadFlag == true)) {
				//alert("Image name = " + xsImageName + " ,Changed image = " + xsImageSrc);
				document.images[xsImageName].src = xsImageSrc;
			}
		}

		// declares a new image
		function newImage(xsSrc) {
			if (document.images) {
				voTheImage = new Image();
				voTheImage.src = xsSrc;
				return voTheImage;
			}
		}
</SCRIPT>
	
<SCRIPT LANGUAGE="JavaScript">
		//image1 = new Image();
		//image1.src = "/images/button_news_blue.gif";
		
		//image2 = new Image();
		//image2.src = "/images/button_news_yellow.gif";
		
		//image3 = new Image();
		//image3.src = "/images/button_news_green.gif";
		
		image4 = new Image();
		image4.src = "/images/button_about_blue.gif";
		
		image5 = new Image();
		image5.src = "/images/button_about_yellow.gif";
		
		//image6 = new Image();
		//image6.src = "/images/button_about_green.gif";
		
		image7 = new Image();
		image7.src = "/images/button_screens_blue.gif";
		
		image8 = new Image();
		image8.src = "/images/button_screens_yellow.gif";
		
		//image9 = new Image();
		//image9.src = "/images/button_screens_green.gif";
		
		image10 = new Image();
		image10.src = "/images/button_videos_blue.gif";
		
		image11 = new Image();
		image11.src = "/images/button_videos_yellow.gif";
		
		//image12 = new Image();
		//image12.src = "/images/button_videos_green.gif";
		
		//image13 = new Image();
		//image13.src = "/images/button_goodies_blue.gif";
		
		//image14 = new Image();
		//image14.src = "/images/button_goodies_yellow.gif";
		
		//image15 = new Image();
		//image15.src = "/images/button_goodies_green.gif";
		
		image16 = new Image();
		image16.src = "/images/arrow_community_blue.gif";
		
		image17 = new Image();
		image17.src = "/images/arrow_community.gif";
		
		//image18 = new Image();
		//image18.src = "/images/arrow_community_green.gif";

		whichButton="about";

</script>
</head>
<body bgcolor="003062" onload=stickyButtonHandler('about')>
<!---begin main content area----->
<table width="794" border="0" align="center" cellpadding="0" cellspacing="0" background="images/background_design_game.jpg" bgcolor="#4052B6">
  <tr>
    <td>
<!----begin inner table---->
	  <table width="794" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr align="center"> 
          <td height="193" colspan="3">
            <!----begin content framing table---->
            <table width="794" height="196" border="0" cellpadding="0" cellspacing="0" background="images/background_top_game.gif">
                            
              <tr>                 
                <td width="464" height="115">                   
                  <!-- Begin Navbar layers -->                  
                  <table border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td valign="bottom" width="64" height="100"><img src="/images/pixel.gif" width="64" height="101"></td>
	<td valign="bottom" width="79" height="64"><a href="index_game.php" onMouseOver='game.src="/images/button_game_yellow.gif"' onMouseOut=stickyButtonHandler('game') onMouseDown='game.src="/images/button_game_yellow.gif"'><img src="/images/button_game_blue.gif" width="79" height="64" border="0" alt="Game" name="game"></a></td> 
	<td valign="bottom" width="79" height="64"><a href="about.php" onMouseOver='about.src="/images/button_about_yellow.gif"' onMouseOut=stickyButtonHandler('about') onMouseDown='about.src="/images/button_about_yellow.gif"'><img src="/images/button_about_blue.gif" width="79" height="64" border="0" alt="About" name="about"></a></td>
	<td valign="bottom" width="79" height="64"><a href="screens.php" onMouseOver='screens.src="/images/button_screens_yellow.gif"' onMouseOut=stickyButtonHandler('screens') onMouseDown='screens.src="/images/button_screens_yellow.gif"'><img src="/images/button_screens_blue.gif" width="79" height="64" border="0" alt="Screenshots" name="screens"></a></td>
	<td valign="bottom" width="79" height="64"><a href="videos.php" onMouseOver='videos.src="/images/button_videos_yellow.gif"' onMouseOut=stickyButtonHandler('videos') onMouseDown='videos.src="/images/button_videos_yellow.gif"'><img src="/images/button_videos_blue.gif" width="79" height="64" border="0" alt="Videos" name="videos"></a></td>
	<td valign="bottom" width="79" height="64"><a href="goodies.php" onMouseOver='goodies.src="/images/button_goodies_yellow.gif"' onMouseOut='goodies.src="/images/button_goodies_blue.gif"' onMouseDown='goodies.src="/images/button_goodies_yellow.gif"'><img src="/images/button_goodies_blue.gif" width="79" height="64" border="0" alt="Goodies" name="goodies"></a></td>
  </tr>
</table>                  
                  <!-- End Navbar layers -->
                </td>
                <td width="235" align="right"><a href="index.php"><img src="images/pixel.gif" width="235" height="104" border="0"></a></td>
                <td width="95" align="left"><a href="index.php"><img src="images/pixel.gif" width="10" height="100" border="0"></a></td>
              </tr>              
              <tr>                
                <td height="78" colspan="2" valign="top"><table width="699" height="78" border="0" cellpadding="0" cellspacing="0">
                    <tr> 
                      <td width="363" align="center"><img src="images/header_game.gif" width="112" height="70" hspace="0" vspace="0" border="0"></td>
                      <td width="336" height="78" align="right" valign="top"><a href="index.php"><img src="images/pixel.gif" width="234" height="78" border="0"></a></td>
                    </tr>                    
                  </table>
				 </td>
                 <td valign="bottom" align="right"><a href="index_community.php" onMouseOver='arrow_community.src="/images/arrow_community.gif"' onMouseOut='arrow_community.src="/images/arrow_community_blue.gif"' onMouseDown='arrow_community.src="/images/arrow_community.gif"'><img src="images/arrow_community_blue.gif" alt="Community" name="arrow_community" width="95" height="70" hspace="0" vspace="0" border="0"></a></td>
              </tr>            
            </table>
            <!----begin header area---->
		    </td>
        </tr>
        <tr> 
          <td width="59" valign="top" background="images/background_left_tile.gif"><img src="images/background_top_left.gif" width="59" height="225" hspace="0" vspace="0" border="0"></td>
          <td width="681" rowspan="2" valign="top">
           <!-----begin content area------>
		    <table border="0" cellpadding="10" cellspacing="0" width="100%">			  
			  <!----item---->
			  <tr> 
			    <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
			    <td align="left" valign="top" width="150"><img src="/images/about_header_blue.gif" width="150" height="100" border="0" align="left"></td>
			    <td width="428" valign="middle" align="left">
				<strong>The Sims&trade; 2 Minimum System Specs</strong></td><td width="25">&nbsp;</td></tr>
				<tr><td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
				<td colspan="2">
				If you have a T&amp;L capable video card with at least 32 MB of video RAM then you need at least:<ul>
					<li>800 MHz processor or better</li>
					<li>256 MB RAM if Windows XP, Windows ME, Windows 98 or Windows 2000</li>
					<li>At least 3.5 GB of hard drive space</li>
				</ul>
				If you have a non-T&amp;L capable video card (an Intel Extreme Graphics or a Radeon 7000/VE Series) then you need at least:<ul>
					<li>2.0 GHz processor or better</li>
					<li>256 MB RAM if Windows XP, Windows ME, Windows 98, or Windows 2000</li>
					<li>At least 3.5 GB of hard drive space</li>
				</ul>
				<p><b>Get the most current driver for your video card.</b> The manufacturers usually have the video drivers on their sites for you to download.  Visit the <a href="http://www.nvidia.com/content/drivers/drivers.asp" target="_blank">nVidia</a> site, the <a href="http://www.ati.com/support/driver.html" target="_blank">ATI</a> site or the support site for your computer's manufacturer for the latest drivers for those video cards.</p>
				<b>Supported video cards</b> <em>(and the more video memory the better)</em>:<ul>
				  <li>ATI Radeon<sup><font size="-1">TM</font></sup> series (7000 or better)</li>
				  <ul><li>Radeon 7000/VE series (non-T&amp;L; requires 2.0 GHz processor)</li>
				  <li>7200, 7500</li>
				  <li>8500, All-In-Wonder 8500</li>
				  <li>9000, 9200, 9500, 9600, 9700, 9800</li>
				  <li>X300, X600, X800</li></ul></ul></p>
				  <p>
				  <ul>
				  <li>Nvidia<sup>&reg;</sup> Quadro<sup><font size="-1">TM</font></sup> series</li>
				  <ul><li>Quadro, Quadro2, Quadro4</li></ul></ul></p>
				  <p>
				  <ul>
				  <li>Nvidia<sup>&reg;</sup> Geforce series (GeForce2 and better)</li>
				  <ul><li>GeForce2</li>
				  <li>GeForce3, 3 Ti</li>
				  <li>GeForce4, 4Ti, MX 420, 440</li>
				  <li>GeForce FX 5200, 5600, 5700, 5800, 5900, 5950</li>
				  <li>GeForce 6600, 6800</li></ul></ul></p>
				  <p>
				  <ul>
				  <li>Intel<sup>&reg;</sup> Extreme Graphics (non-T&amp;L; requires 2.0 GHz processor)</li>
				  <ul><li>82845, 82865, 82915</li></ul></ul></p>
				<br>
				<p class="Legal"><em>From the <a href="http://www.nvidia.com" target="_blank">nVidia</a> website's glossary</em><br>Transform & Lighting (T&L) definition:
					Two separate engines on the GPU (Graphics Processing Unit) that provide for a powerful, balanced PC platform and enable extremely high polygon count scenes. Transform performance determines how complex objects can be and how many can appear in a scene without sacrificing frame rate. Lighting techniques add to a scene's realism by changing the appearance of objects based on light sources.</p>
				<p class="Legal"><em>Some other notes about video cards: </em><br>T&amp;L video cards started shipping around 4 years ago, so if you got your computer in the last couple of years you should check and see if you have a T&amp;L card.</p>
				<br></td>
				<td>&nbsp;</td>
			  </tr>
			  <tr>
			    <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
				<td colspan="2" align="center" valign="middle"><a href="about.php">Back</a></td>
				<td>&nbsp;</td>
		      </tr>	
			</table>		  
	        <!-----end content area---->
		  </td>
	      <td width="66" align="left" valign="top" bgcolor="4052B6" background="images/background_right_tile.gif"><img src="images/background_top_right.gif" width="66" height="225" hspace="0" vspace="0" border="0"></td>
	  </tr>
	  <tr> 
	    <td width="59" height="283" valign="bottom" bgcolor="4052B6" background="images/background_left_tile.gif"><img src="images/background_bottom_left.gif" width="59" height="257" hspace="0" vspace="0" border="0"></td>
	    <td width="66" align="left" valign="bottom" bgcolor="4052B6" background="images/background_right_tile.gif"><img src="images/background_bottom_right.gif" width="66" height="257" hspace="0" vspace="0" border="0"></td>
	  </tr>
	  <tr> 
	      <td height="82" colspan="3"><img src="images/background_bottom.gif" width="794" height="94" hspace="0" vspace="0" border="0"></td>
	  </tr>
	</table>
<!----end inner table---->
  </td>
 </tr>
</table>
<!---end main content area----->
<br>
<!-- Begin copyright and privacy information -->

 <table width="577" border="0" cellspacing="0" cellpadding="0" align="center">
 <tr>					   
   <td align="center"><a href="http://www.maxis.com" target="_new"><img src="/images/footers/maxislogo.gif" width="86" height="50" hspace="15" border="0" alt="Maxis"></a><a href="http://www.thesims.com" target="_new"><img src="/images/footers/SimsMD_weblogo.gif" width="80" height="50" hspace="5" vspace="5" border="0" alt="The Sims&trade; Mega Deluxe"></a><a href="http://simcity.ea.com" target="_new"><img src="/images/footers/sc4_logo.gif" width="120" height="50" hspace="5" vspace="5" border="0" alt="SimCity&trade; 4"></a><a href="http://www.thesimsonline.com" target="_new"><img src="/images/footers/tsologo.gif" width="67" height="50" hspace="5" vspace="5" border="0" alt="The Sims Online&trade;"></a><a href="http://urbzsims.com" target="_new"><img src="/images/footers/urbz_logo.gif" width="95" height="49" hspace="5" vspace="5" border="0" alt="TheUrbz&trade;"></a><a href="http://thesims.ea.com/bustinout/" target="_new"><img src="/images/footers/simsbustinout_logo.gif" width="80" height="50" hspace="5" vspace="5" border="0" alt="The Sims&trade; Bustin' Out"></a><a href="http://www.ea.com" target="_new"><img src="/images/footers/eagames_logo.gif" width="50" height="50" hspace="15" border="0" alt="EA"></a></td>
 </tr>
 <tr>					   
   <td align="center"><a href="http://www.esrb.org" target="_new"><img src="/images/footers/ticon.gif" width="32" height="45" hspace="35" vspace="10" border="0" alt="Teen"></a><a href="http://www.ea.com/global/legal/privacy.jsp" target="_new"><img src="/images/footers/Priv.jpg" width="116" height="43" hspace="35" vspace="10" border="0" alt="Privacy Policy"></a></td>
 </tr>
 <tr>					    
   <td align="center" class="LegalFooter"><p><a href="http://www.ea.com/global/legal/legalnotice.jsp" class="Footer" target="_new">&copy;2004 Electronic Arts Inc. All rights reserved.</a><br>
       <a href="http://www.ea.com/global/legal/legalnotice.jsp" class="Footer" target="_blank">Legal Notices</a> | <a href="http://www.ea.com/global/legal/tos.jsp" class="Footer" target="_blank" >Terms of Service</a> | <a href="http://www.ea.com/global/legal/privacy.jsp" class="Footer" target="_blank">Privacy Policy</a> | <a href="http://www.ea.com/global/popups/piracy.jsp" class="Footer" target="_new">Piracy</a></p></td>
 </tr>
</table>


<!-- End copyright and privacy information -->
<p>&nbsp; </p>
</body>
</html>
