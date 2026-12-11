<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>The Sims&trade; 2</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" type="text/css" href="stylesheets/main.css">
<SCRIPT LANGUAGE="JavaScript" src="menu.js"></script>
<SCRIPT LANGUAGE="JavaScript">
		whichButton="screens";
</script>
<SCRIPT language="Javascript"><!--
/////////////////// CHANGE THIS TO THE TOTAL OF IMAGES AND THUMBNAILs and the # of # field	
var gkMaxPics = 23;
///////////////////

var giCurPic = 23;

function scrollPic(xsDirection) {
	switch(xsDirection) {
		case "next":
			//giCurPic = 1 + (giCurPic % gkMaxPics);
			giCurPic = giCurPic-1;
			if (giCurPic<1) giCurPic=gkMaxPics;
			break;
		case "prev":
			giCurPic = giCurPic + 1;
			if (giCurPic>gkMaxPics) giCurPic=1;
			//giCurPic = 1 + ((giCurPic + (gkMaxPics - 2)) % gkMaxPics);
			break;
	}
	
	showScreen(giCurPic);
}

function showScreen(xiWhich) {
	giCurPic = xiWhich; // this is in case the function is called from the thumbnail click
	document["screenpic"].src = "/images/scoop/screenshot_" + eval(xiWhich) + ".jpg";
}

function showFilm(xiWhich) {
	giCurPic = xiWhich; // this is in case the function is called from the thumbnail click
	document["screenpic"].src = "/images/scoop/screenshot_" + eval(xiWhich) + "_big.jpg";
}

function popwin() {
	window.open("/images/scoop/screenshot_" + eval(giCurPic) + "_big.jpg"  , "screens","toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,width=820,height=625")
}

function getNumPics() {
	return gkMaxPics;
}


// -->
</SCRIPT>
</head>
<body bgcolor="003062" onload=stickyButtonHandler('screens')>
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
		   <!----start screens table---->
            <table width="343" border="0" align="center" cellpadding="0" cellspacing="0">              
              <tr>                
                <td width="320"><a href="javascript:popwin();"><img src="/images/scoop/screenshot_23.jpg" border="0" name="screenpic"></a></td>                
              </tr>
			  <tr>
			    <td align="center"><br><< <a href="#" onclick='scrollPic("prev");return false'>Prev</a> | <a href="#" onclick='scrollPic("next");return false;'>Next</a> >></td>
			  </tr>           
              <tr align="center"> 
                <td colspan="3"><br>Click the small images below to see a BIG version.<br>  Click the BIG version to get a BIGGER VERSION!</td>
              </tr>  
            </table> 
			<table width="343" border="0" align="center" cellpadding="0" cellspacing="0"> 
			  <tr>
			    <td><img src="/images/pixel.gif" width="30"><img src="/images/screenshots_tab_on.gif" width="91" height="23" hspace="3" border="0"></td>
			  </tr>
			  <tr>
			    <td>						 
				  <!------NOTE- If you add pics in here you will also need to adjust the gkMaxPics value on the screens.php page ------>			
<table width="511" border="0" align="center" cellpadding="0" cellspacing="0" background="images/screens_background.gif">              
  <tr>
    <td><img src="/images/screens_top.gif"></td
  </tr>
  <tr>
    <td>
	  <table width="500" border="0" cellspacing="0" cellpadding="0" align="center" >
	  	<tr>
		  <td align="center">
		  <a href="javascript:showScreen(23);"><img src="/images/scoop/screenthumb_23.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(22);"><img src="/images/scoop/screenthumb_22.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>		  
		  <a href="javascript:showScreen(21);"><img src="/images/scoop/screenthumb_21.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
     	  </td>
	  </tr>
	  <tr>
		  <td align="center">
		  <a href="javascript:showScreen(20);"><img src="/images/scoop/screenthumb_20.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(19);"><img src="/images/scoop/screenthumb_19.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(18);"><img src="/images/scoop/screenthumb_18.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(17);"><img src="/images/scoop/screenthumb_17.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>		  
		  <a href="javascript:showScreen(16);"><img src="/images/scoop/screenthumb_16.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
     	  </td>
	  </tr>
	  <tr>
		  <td align="center">
		  <a href="javascript:showScreen(15);"><img src="/images/scoop/screenthumb_15.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>		    
		  <a href="javascript:showScreen(14);"><img src="/images/scoop/screenthumb_14.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(13);"><img src="/images/scoop/screenthumb_13.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(12);"><img src="/images/scoop/screenthumb_12.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(11);"><img src="/images/scoop/screenthumb_11.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>		  
		  </td>
		</tr>
	   <tr>
		  <td align="center">
		  <a href="javascript:showScreen(1);"><img src="/images/scoop/screenthumb_1.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(2);"><img src="/images/scoop/screenthumb_2.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(3);"><img src="/images/scoop/screenthumb_3.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(4);"><img src="/images/scoop/screenthumb_4.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(5);"><img src="/images/scoop/screenthumb_5.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  </td>
		</tr>
	    <tr>
		  <td align="center">
		  <a href="javascript:showScreen(6);"><img src="/images/scoop/screenthumb_6.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(7);"><img src="/images/scoop/screenthumb_7.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(8);"><img src="/images/scoop/screenthumb_8.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(9);"><img src="/images/scoop/screenthumb_9.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  <a href="javascript:showScreen(10);"><img src="/images/scoop/screenthumb_10.gif" width="79" height="53" hspace="2" vspace="2" border="0"></a>
		  </td>
		</tr>
	  </table>
	</td>
  <tr>
    <td><img src="/images/screens_bottom.gif"></td
  </tr>
  </tr>					 
</table>					</td>
              </tr>			  
            </table>						
	        <!-----end screens table---->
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
