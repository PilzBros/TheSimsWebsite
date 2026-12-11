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
		    <table border="0" cellpadding="0" cellspacing="0" width="100%">			  
			  <!----item---->
			  <tr> 
			    <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
		       <td align="left" valign="top" width="545"><img src="/images/about_header_blue.gif" width="150" height="100" border="0" align="left">
				<!-- removed extra td and made images inline - cs -->
			    <!-- <td width="10"><img src="/images/pixel.gif" width="10" border="0"></td>
			    <td width="428" valign="top"> -->
				<br><b>The sequel to the best-selling PC game of all-time</b>
				<br><br>In the The Sims&trade; 2, you direct your Sims over a lifetime and mix their genes from one generation to the next.
				You set your Sims' goals in life; fame, fortune, family, 
				<table width="224" align="right" cellspacing="9" cellpadding="2">
                	<tr>
                		<td width="100%" bgcolor="#4DCCD5">
                			<table width="100%" bgcolor="#D7DFFA" align="center">
                				<tr>
                					<td width="100%">Have Questions?<br>
										Read <strong><a href="about_faq.php">The Sims 2 FAQ</a></strong><br>
										<br>
										What are The Sims 2 <strong><a href="about_system_specs.php">Minimum System Specs</a>?</strong>
									</td>
           					 	</tr>
                			</table>
           			 	</td>
           		 	</tr>
                </table>
				romance or knowledge. Give them a long, successful existence or leave their lives in shambles. Take them to extremes, from getting busted to seeing a ghost, from marrying an alien to writing a great novel. Unleash your creativity with the all-new Create-A-Sim, new building options, and the new in-game movie camera. Get ready to mix their genes, fulfill their dreams, and push them to extremes. What do you want to do with your Sims' lives? <br>		    		
				</td>
				<td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
			  </tr>
			  <tr>
			  	<td>&nbsp;</td>
			  	<td align="left"><b><br>
		  		Mix Genes</b>: Your Sims have DNA and inherit physical and personality traits. Take your Sims through an infinite number of generations as you evolve their family tree. <br>
				</td>
			  	<td>&nbsp;</td>
		  	</tr>
			<tr>
			  	<td>&nbsp;</td>
			  	<td align="center"><a href="images/screenshots/screenshot_119.jpg" onClick="window.open('images/screenshots/screenshot_119.jpg', 'screenshot_119', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_119.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_120.jpg" onClick="window.open('images/screenshots/screenshot_120.jpg', 'screenshot_120', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_120.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><br><br></td>
			  	<td>&nbsp;</td>
		  	</tr>
			  <tr>
			  	<td>&nbsp;</td>
			  	<td align="left"><br>
                    <b>Fulfill Dreams</b>: Your Sims now have purpose in life. Do they aspire to a life of fame, fortune, family, knowledge, or romance? It's up to you to decide if they will be a lover or a loser, a prince or a pauper, a fool or a mastermind, and many other choices. Give them what they want and they'll lead a long, successful existence; indulge their fears and risk ruining their lives. It's all in your hands. </td>
			  	<td>&nbsp;</td>
		  	</tr>
			<tr>
			  	<td>&nbsp;</td>
			  	<td align="center"><a href="images/screenshots/screenshot_80.jpg" onClick="window.open('images/screenshots/screenshot_80.jpg', 'screenshot_80', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_80.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_87.jpg" onClick="window.open('images/screenshots/screenshot_87.jpg', 'screenshot_87', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_87.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_85.jpg" onClick="window.open('images/screenshots/screenshot_85.jpg', 'screenshot_85', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_85.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_78.jpg" onClick="window.open('images/screenshots/screenshot_78.jpg', 'screenshot_78', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_78.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_118.jpg" onClick="window.open('images/screenshots/screenshot_118.jpg', 'screenshot_118', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_118.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><br><br></td>
			  	<td>&nbsp;</td>
		  	</tr>
			<tr>
			  	<td>&nbsp;</td>
			  	<td align="left"><b>Push The Extremes</b>: Will your Sims be left at the altar and need a shrink, or inherit a fortune and become filthy rich? Witness the big moments that make every Sim's life uniquely memorable. </td>
			  	<td>&nbsp;</td>
		  	</tr>
			  <tr>
			  	<td>&nbsp;</td>
			  	<td align="center"><a href="images/screenshots/screenshot_99.jpg" onClick="window.open('images/screenshots/screenshot_99.jpg', 'screenshot_99', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_99.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_89.jpg" onClick="window.open('images/screenshots/screenshot_89.jpg', 'screenshot_89', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_89.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_105.jpg" onClick="window.open('images/screenshots/screenshot_105.jpg', 'screenshot_105', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_105.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_23.jpg" onClick="window.open('images/screenshots/screenshot_23.jpg', 'screenshot_23', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_23.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_104.jpg" onClick="window.open('images/screenshots/screenshot_104.jpg', 'screenshot_104', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_104.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><br><br></td>
			  	<td>&nbsp;</td>
		  	</tr>
			  <tr>
			  	<td>&nbsp;</td>
			  	<td align="left"><b>Unlimited Creativity</b>: Generate unique Sims with the new Create-A-Sim, packed with a vast selection of facial features, hairstyles, and outfits. Build dream homes and design neighborhoods with new building, design, and home furnishing options. </td>
			  	<td>&nbsp;</td>
		  	</tr>
			  <tr>
			  	<td>&nbsp;</td>
			  	<td align="center"><a href="images/screenshots/screenshot_39.jpg" onClick="window.open('images/screenshots/screenshot_39.jpg', 'screenshot_39', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_39.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_42.jpg" onClick="window.open('images/screenshots/screenshot_42.jpg', 'screenshot_42', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_42.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><a href="images/screenshots/screenshot_20.jpg" onClick="window.open('images/screenshots/screenshot_20.jpg', 'screenshot_20', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=525,height=380'); return(false)" target="_blank"><img src="images/screenshots/screenthumb_20.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a><br><br></td>
			  	<td>&nbsp;</td>
		  	</tr>
			  <tr>
			  	<td>&nbsp;</td>
			  	<td align="left"><b>Revolutionary Movie-making</b>: Make your own Sim films with the all-new movie-making feature. Create the cast, set the stage, take control of the camera, and capture your own screenplay in action. Zoom in close to record every detail as your very own Sims sitcom unfolds.</td>
			  	<td>&nbsp;</td>
		  	</tr>
			  <tr>
			    <td width="70" height="70"><img src="/images/pixel.gif" width="70" border="0"></td>
				<td align="center">					<a href="videos_8.php"><img src="images/video_thumb_9.gif" width="81" height="55" border="0"></a><a href="videos_9.php"><img src="images/video_thumb_8.gif" width="81" height="55" hspace="2" vspace="0" border="0"></a>
			   </td>
				<td width="50"><img src="/images/pixel.gif" width="50" border="0"></td>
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
