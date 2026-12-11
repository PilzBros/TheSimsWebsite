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
		image1 = new Image();
		image1.src = "/images/button_community_blue.gif";
		
		image2 = new Image();
		image2.src = "/images/button_community_yellow.gif";
		
		//image3 = new Image();
		//image3.src = "/images/button_community_green.gif";
		
		image4 = new Image();
		image4.src = "/images/button_fansites_blue.gif";
		
		image5 = new Image();
		image5.src = "/images/button_fansites_yellow.gif";
		
		//image6 = new Image();
		//image6.src = "/images/button_fansites_green.gif";
		
		image7 = new Image();
		image7.src = "/images/button_chat_blue.gif";
		
		image8 = new Image();
		image8.src = "/images/button_chat_yellow.gif";
		
		//image9 = new Image();
		//image9.src = "/images/button_chat_green.gif";
		
		//image10 = new Image();
		//image10.src = "/images/button_webcam_blue.gif";
		
		//image11 = new Image();
		//image11.src = "/images/button_webcam_yellow.gif";
		
		//image12 = new Image();
		//image12.src = "/images/button_webcam_green.gif";
		
		image13 = new Image();
		image13.src = "/images/arrow_game_blue.gif";
		
		image14 = new Image();
		image14.src = "/images/arrow_game.gif";
		
		//image15 = new Image();
		//image15.src = "/images/arrow_game_green.gif";
		
		whichButton="chat";
</script>
</head>
<body bgcolor="4052B6" onload=stickyButtonHandler('chat')>
<!---begin main content area----->
<table width="794" border="0" align="center" cellpadding="0" cellspacing="0" background="images/background_design_community.jpg">
  <tr>
    <td>
	  <table width="794" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr align="center"> 
          <td height="77" colspan="3">		  
			<table width="794" height="174" border="0" cellpadding="0" cellspacing="0" background="images/background_top_community.gif">
              <tr> 
                <td> 
                  <!-- Begin Navbar layers -->
                  <table border="0" cellspacing="0" cellpadding="0" height="57">
 <tr> 
   <td valign="bottom" width="64" height="100"><img src="/images/pixel.gif" width="64" height="101"></td>
   <td width="79" valign="bottom"><a href="index_community.php" onMouseOver='community.src="/images/button_community_yellow.gif"' onMouseOut=stickyButtonHandler('community') onMouseDown='community.src="/images/button_community_yellow.gif"'><img src="/images/button_community_blue.gif" width="79" height="57" border="0" alt="Community" name="community"></a></td> 
   <td width="78" valign="bottom"><a href="news.php" onMouseOver='news.src="/images/button_news_yellow.gif"' onMouseOut=stickyButtonHandler('news') onMouseDown='news.src="/images/button_news_yellow.gif"'><img src="images/button_news_blue.gif" width="79" height="57" border="0" alt="News" name="news"></a></td>
   <td width="79" valign="bottom"><a href="fansites.php" onMouseOver='fansites.src="/images/button_fansites_yellow.gif"' onMouseOut=stickyButtonHandler('fansites') onMouseDown='fansites.src="/images/button_fansites_yellow.gif"'><img src="images/button_fansites_blue.gif" width="79" height="57" border="0" alt="Fan Sites" name="fansites"></a></td>		          
   <td width="79" valign="bottom"><a href="chat.php" onMouseOver='chat.src="/images/button_chat_yellow.gif"' onMouseOut=stickyButtonHandler('chat') onMouseDown='chat.src="/images/button_chat_yellow.gif"'><img src="images/button_chat_blue.gif" width="79" height="57" border="0" alt="Chat" name="chat"></a></td>
   <!-- <td width="79" valign="bottom"><a href="webcam.php" onMouseOver='webcam.src="/images/button_webcam_yellow.gif"' onMouseOut='webcam.src="/images/button_webcam_blue.gif"' onMouseDown='webcam.src="/images/button_webcam_yellow.gif"'><img src="images/button_webcam_blue.gif" width="79" height="57" border="0" alt="Webcam" name="webcam"></a></td> -->
   <!--  <td width="80" valign="bottom"><a href="index.php" onMouseOver='goodies.src="/images/button_goodies_yellow.gif"' onMouseOut='goodies.src="/images/button_goodies_blue.gif"' onMouseDown='goodies.src="/images/button_goodies_yellow.gif"'><img src="images/button_goodies_blue.gif" width="80" height="57" border="0" alt="Goodies" name="goodies"></a></td>   -->
  </tr>
 </table>						


                  <!-- End Navbar layers -->
                  <td align="right"><a href="index.php"><img src="images/pixel.gif" width="235" height="104" border="0""></a></td>
				  <td width="95" align="left"><a href="index.php"><img src="images/pixel.gif" width="10" height="100" border="0"></a></td>
                </td>
              </tr>
              <tr> 
                <td><img src="images/header_community.gif" width="215" height="62" hspace="120" vspace="0" border="0"></td>
                <td valign="top" align="right"><img src="images/pixel.gif" width="235" height="20" border="0"></td>
                <td valign="bottom" align="right"><a href="index_game.php" onMouseOver='arrow_game.src="/images/arrow_game.gif"' onMouseOut='arrow_game.src="/images/arrow_game_blue.gif"' onMouseDown='arrow_game.src="/images/arrow_game.gif"'><img src="images/arrow_game_blue.gif" alt="The Game" name="arrow_game" width="95" height="70" hspace="0" vspace="0" border="0"></a></td>
              </tr>
            </table> 	
		  </td>
        </tr>
        <tr> 
          <td width="59" valign="top" background="images/background_left_tile.gif"><img src="images/background_top_left.gif" width="59" height="268" hspace="0" vspace="0" border="0"></td>
          <td width="681" rowspan="2" valign="top">
		    <!-----begin content area------>
		    <table border="0" cellpadding="0" cellspacing="0" width="100%">			  
			  <!----item---->
			  <tr> 
			    <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
			    <td align="center" valign="top" width="111"><img src="/images/chat_header_green.gif" width="150" height="100" vspace="0" hspace="0" border="0"></td>
			    <td width="10"><img src="/images/pixel.gif" width="10" border="0"></td>
			    <td width="428" valign="top"><br>
			      <img src="/images/bellaMort_web.jpg" border="1">
				  <p>To get started, enter your nickname in the box below and press CONNECT!  </p>
				  <p>It may take a few moments to load the room after you press CONNECT to please be patient.</p>
				  <br>				 
				  <!-- *** START APPLET CODE *** -->
					<APPLET NAME="DigiChat"
									CODEBASE="http://host6.digichat.com/DigiChat/DigiClasses/"
									CODE="com.diginet.digichat.client.DigiChatApplet"
									WIDTH="200" HEIGHT="100" ALIGN="MIDDLE"
									ARCHIVE="client.jar">
									
								<PARAM NAME="siteID" VALUE="7000">
								<PARAM NAME="cabbase" VALUE="Client.cab">
								<PARAM NAME="HttpServlet" VALUE="http://host6.digichat.com/HttpServlet/HttpTunnelingServlet">
								<PARAM NAME="background" VALUE="B9E181">
								<PARAM NAME="textcolor" VALUE="000000">
								
								
					</APPLET>
					<br>
					<br>
					<span class="Legal">If you don't see the connect button or login box make sure you have <a href="http://www.java.com/en/download/windows_automatic.jsp" target="_new">Java</a> installed in your browser.</span>																								
					<!-- *** END APPLET CODE *** -->															
				</td>
			    <td width="101"><img src="/images/pixel.gif" width="50" border="0"></td>
			  </tr>			  
			  </table>		  
	         <!-----end content area---->
		  </td>
          <td width="66" align="left" valign="top" background="images/background_right_tile.gif"><img src="images/background_top_right.gif" width="66" height="268" hspace="0" vspace="0" border="0"></td>
        </tr>
        <tr> 
          <td width="59" height="283" valign="bottom" background="images/background_left_tile.gif"><img src="images/background_bottom_left.gif" width="59" height="257" hspace="0" vspace="0" border="0"></td>
          <td width="66" align="left" valign="bottom" background="images/background_right_tile.gif"><img src="images/background_bottom_right.gif" width="66" height="257" hspace="0" vspace="0" border="0"></td>
        </tr>
        <tr> 
          <td height="82" colspan="3"><img src="images/background_bottom.gif" width="794" height="83" hspace="0" vspace="0" border="0"></td>
        </tr>
      </table>
    </td>
  </tr>
</table>
  <br>
<!-- Begin copyright and privacy information -->


 <table width="577" border="0" cellspacing="0" cellpadding="0" align="center">
 <tr>					   
   <td align="center"><a href="http://www.maxis.com" target="_new"><img src="/images/footers/maxislogo.gif" width="86" height="50" hspace="15" border="0" alt="Maxis"></a><a href="http://www.thesims.com" target="_new"><img src="/images/footers/sims2xdeluxe_logo.gif" width="80" height="50" hspace="5" vspace="5" border="0" alt="The Sims&trade; Double Deluxe"></a><a href="http://simcity.ea.com" target="_new"><img src="/images/footers/sc4_logo.gif" width="120" height="50" hspace="5" vspace="5" border="0" alt="SimCity&trade; 4"></a><a href="http://www.thesimsonline.com" target="_new"><img src="/images/footers/tsologo.gif" width="67" height="50" hspace="5" vspace="5" border="0" alt="The Sims Online&trade;"></a><a href="http://thesims.max.ad.ea.com/us/index.html?frame_src_content=/us/about/bustinout/index.html" target="_new"><img src="/images/footers/simsbustinout_logo.gif" width="80" height="50" hspace="5" vspace="5" border="0" alt="The Sims&trade; Bustin' Out"></a><a href="http://www.ea.com" target="_new"><img src="/images/footers/eagames_logo.gif" width="50" height="50" hspace="15" border="0" alt="EA"></a></td>
 </tr>
 <tr>					   
   <td align="center"><a href="http://www.esrb.org" target="_new"><img src="/images/footers/rp_ad.gif" width="150" height="72" hspace="35" vspace="10" border="0" alt="Rating Pending"></a><a href="http://www.ea.com/global/legal/privacy.jsp" target="_new"><img src="/images/footers/Priv.jpg" width="116" height="43" hspace="35" vspace="10" border="0" alt="Privacy Policy"></a></td>
 </tr>
 <tr>					    
   <td align="center" class="LegalFooter"><p>&copy;2003 Electronic Arts Inc. All rights reserved.<br>
       <a href="http://www.ea.com/global/legal/legalnotice.jsp" class="Footer" target="_blank">Legal Notices</a> | <a href="http://www.ea.com/global/legal/tos.jsp" class="Footer" target="_blank" >Terms of Service</a> | <a href="http://www.ea.com/global/legal/privacy.jsp" class="Footer" target="_blank">Privacy Policy</a> | <a href="http://www.ea.com/global/popups/piracy.jsp" class="Footer" target="_new">Piracy</a></p></td>
 </tr>
</table><!-- End copyright and privacy information -->
<p>&nbsp; </p>
</body>
</html>
