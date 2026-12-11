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
		
		whichButton="videos";
</script>
</head>
<body bgcolor="4052B6" onLoad=stickyButtonHandler('videos')>
<!---begin main content area----->
<table width="794" border="0" align="center" cellpadding="0" cellspacing="0" background="images/background_design_game.jpg">
  <tr>
    <td>
	  <table width="794" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr align="center"> 
          <td height="77" colspan="3">
		    <table width="794" height="174" border="0" cellpadding="0" cellspacing="0" background="images/background_top_game.gif">
              <tr> 
                <td> 
                  <!-- Begin Navbar layers -->
                  <table border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td valign="bottom" width="64" height="100"><img src="/images/pixel.gif" width="64" height="101"></td>
	<td valign="bottom" width="79" height="57"><a href="index_game.php" onMouseOver='game.src="/images/button_game_yellow.gif"' onMouseOut=stickyButtonHandler('game') onMouseDown='game.src="/images/button_game_yellow.gif"'><img src="/images/button_game_blue.gif" width="79" height="57" border="0" alt="Game" name="game"></a></td> 
	<td valign="bottom" width="79" height="57"><a href="about.php" onMouseOver='about.src="/images/button_about_yellow.gif"' onMouseOut=stickyButtonHandler('about') onMouseDown='about.src="/images/button_about_yellow.gif"'><img src="/images/button_about_blue.gif" width="79" height="57" border="0" alt="About" name="about"></a></td>
	<td valign="bottom" width="79" height="57"><a href="screens.php" onMouseOver='screens.src="/images/button_screens_yellow.gif"' onMouseOut=stickyButtonHandler('screens') onMouseDown='screens.src="/images/button_screens_yellow.gif"'><img src="/images/button_screens_blue.gif" width="79" height="57" border="0" alt="Screenshots" name="screens"></a></td>
	<td valign="bottom" width="79" height="57"><a href="videos.php" onMouseOver='videos.src="/images/button_videos_yellow.gif"' onMouseOut=stickyButtonHandler('videos') onMouseDown='videos.src="/images/button_videos_yellow.gif"'><img src="/images/button_videos_blue.gif" width="79" height="57" border="0" alt="Videos" name="videos"></a></td>
	<!-- <td valign="bottom" width="80" height="57"><a href="index.php" onMouseOver='goodies.src="/images/button_goodies_yellow.gif"' onMouseOut='goodies.src="/images/button_goodies_blue.gif"' onMouseDown='goodies.src="/images/button_goodies_yellow.gif"'><img src="/images/button_goodies_blue.gif" width="80" height="57" border="0" alt="Goodies" name="goodies"></a></td> -->
  </tr>
</table>                  <!-- End Navbar layers -->
                  <td align="right"><a href="index.php"><img src="images/pixel.gif" width="235" height="104" border="0""></a></td>
				  <td width="95" align="left"><a href="index.php"><img src="images/pixel.gif" width="10" height="100" border="0"></a></td>
                </td>
              </tr>
              <tr> 
                <td><img src="images/header_game.gif" width="112" height="70" hspace="120" vspace="0" border="0" alt="Game"></a></td>
                <td valign="top" align="right"><a href="index.php"><img src="images/pixel.gif" width="235" height="20" border="0"></a></td>
                <td valign="bottom" align="right"><a href="index_community.php" onMouseOver='arrow_community.src="/images/arrow_community.gif"' onMouseOut='arrow_community.src="/images/arrow_community_blue.gif"' onMouseDown='arrow_community.src="/images/arrow_community.gif"'><img src="images/arrow_community_blue.gif" alt="Community" name="arrow_community" width="95" height="70" hspace="0" vspace="0" border="0"></a></td>
              </tr>
            </table>  
		  </td>
        </tr>
        <tr> 
          <td width="59" valign="top" background="images/background_left_tile.gif"><img src="images/background_top_left.gif" width="59" height="268" hspace="0" vspace="0" border="0"></td>
          <td width="681" rowspan="2" valign="top">
		    <!-----begin content area------>			  
			<!----videos table---->
				<table width="620" border="0" cellspacing="0" cellpadding="0" align="center">
				  <tr>				   
				    <td>					
					   <table width="361" height="296" border="0" align="center" cellpadding="0" cellspacing="0" background="/images/videos_background_main.gif" >
        				<tr>				          
          					<td colspan="3" align="center">&nbsp;</td>
				        </tr>
				        <tr>				          
          					<td width="19">&nbsp;</td>				          
          					<td width="320" align="center">	 
							<object classid="clsid:02BF25D5-8C17-4B23-BC80-D3488ABDDC6B" width="320" height="255" codebase="http://www.apple.com/qtactivex/qtplugin.cab">
                            <param name="SRC" value="/videos/sims2_flythru_120203_hi.mov">
                            <param name="AUTOPLAY" value="true">
                            <param name="CACHE" value="true">
                            <param name="CONTROLLER" value="true">
                            <embed name="movie" src="/videos/sims2_flythru_120203_hi.mov" width="320" height="255" autoplay="true" cache="true" pluginspage="http://www.apple.com/quicktime/download/" qtsrc="/videos/sims2_flythru_120203_hi.mov"></embed> 
                            </object>
						    </td>
          					<td width="19">&nbsp;</td>
				        </tr>
				        <tr>				          
          					<td colspan="3" align="center">&nbsp;</td>
				        </tr>
				      </table>					  
					</td>				
				  </tr>
				</table>
				<table align="center">
			      <tr>
			        <td>	
					 <br>				   
					 <strong>High Res:</strong> <a href="videos_5_play_hi.php">Play</a> | <a href="approval_videos5_hi.php">Download</a> - 8.85 Mb<br>					 
					 <br>
				    </td>
			     </tr>
			    </table>	
			<!----end videos table---->
				
<table width="511" height="92" border="0" align="center" cellpadding="0" cellspacing="0" background="/images/videos_background.gif">
  <tr>
    <td>				
      <table border="0" cellspacing="0" cellpadding="0" align="center">                    
        <tr>
          <td align="center"><a href="videos.php"><img src="/images/video_thumb_5.jpg" width="79" height="53" hspace="5" vspace="2" border="0"></a><a href="videos_4.php"><img src="/images/video_thumb_4.jpg" width="79" height="53" hspace="5" vspace="2" border="0"></a><a href="videos_3.php"><img src="/images/video_thumb_3.jpg" width="79" height="53" hspace="5" vspace="2" border="0"></a><a href="videos_1.php"><img src="/images/video_thumb_1.jpg" width="79" height="53" hspace="5" vspace="2" border="0"></a><a href="videos_2.php"><img src="/images/video_thumb_2.jpg" width="79" height="53" hspace="5" vspace="2" border="0"></a>
          </td>
	    </tr>						
      </table>				
    </td>
  </tr>			  
</table>					<table align="center">
				  <tr>
				    <td>					   
					  <br><a href="http://www.apple.com/quicktime/download/" target="_new" class="Legal">Quicktime Required</a><br>
					</td>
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
   <td align="center">
     <a onclick="window.open('http://preferences.fun.ea.com/ea/mf_TheSims2.asp', 'TheSims2Newsletter', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=yes,copyhistory=yes,width=450,height=540'); return(false)" href="http://preferences.fun.ea.com/ea/mf_TheSims2.asp" class="PromoFooter">Sign-Up For The Sims 2 Newsletter!</a>
	 <br>
	 <br>
   </td>
 </tr>
 <tr>					    
   <td align="center" class="LegalFooter"><p>&copy;2003 Electronic Arts Inc. All rights reserved.<br>
       <a href="http://www.ea.com/global/legal/legalnotice.jsp" class="Footer" target="_blank">Legal Notices</a> | <a href="http://www.ea.com/global/legal/tos.jsp" class="Footer" target="_blank">Terms of Service</a> | <a href="http://www.ea.com/global/legal/privacy.jsp" class="Footer" target="_blank">Privacy Policy</a> | <a href="http://www.ea.com/global/popups/piracy.jsp" class="Footer" target="_blank">Piracy</a></p></td>
 </tr>
</table>		



<!-- End copyright and privacy information -->
<p>&nbsp; </p>
</body>
</html>
