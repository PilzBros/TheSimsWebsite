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
var gkMaxPics = 120;
///////////////////

var giCurPic = 120;

function scrollPic(xsDirection) {
	switch(xsDirection) {
		case "next":
			giCurPic = 1 + (giCurPic % gkMaxPics);
			break;
		case "prev":
			giCurPic = 1 + ((giCurPic + (gkMaxPics - 2)) % gkMaxPics);
			break;
	}
	
	showScreen(giCurPic);
}

function showScreen(xiWhich) {
	giCurPic = xiWhich; // this is in case the function is called from the thumbnail click
	document["screenpic"].src = "/images/screenshots/screenshot_" + eval(xiWhich) + ".jpg";
}

function showFilm(xiWhich) {
	giCurPic = xiWhich; // this is in case the function is called from the thumbnail click
	document["screenpic"].src = "/images/screenshots/screenshot_big_" + eval(xiWhich) + ".jpg";
}

function popwin() {
	window.open("/images/screenshots/screenshot_big_" + eval(giCurPic) + ".jpg"  , "screens","toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,width=820,height=630")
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
                <td height="78" colspan="2" valign="top">
				  <table width="699" height="78" border="0" cellpadding="0" cellspacing="0">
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
            <table width="360" border="0" align="center" cellpadding="0" cellspacing="0">              
              <tr>                
                <td width="360"><a href="javascript:popwin();"><img src="/images/screenshots/screenshot_120.jpg" border="0" name="screenpic"></a></td>                
              </tr>   
			  <tr>
			    <td align="center"><br><< <a href="#" onclick='scrollPic("next");return false'>Prev</a> | <a href="#" onclick='scrollPic("prev");return false;'>Next</a> >></td>
			  </tr>           
              <tr align="center"> 
                <td colspan="3"><br>Click the small images below to see a BIG version.<br>  Click the BIG version to get a BIGGER VERSION!</td>
              </tr>
            </table> 
			<table width="343" border="0" align="center" cellpadding="0" cellspacing="0"> 
			  <tr>
			    <td><img src="/images/pixel.gif" width="30"><img src="/images/screenshots_tab_on.gif" width="91" height="23" hspace="3" border="0"><a href="filmstrips.php"><img src="/images/filmstrips_tab_off.gif" width="91" height="23" hspace="3" border="0"></a></td>
			  </tr>
			  <tr>
			    <td>						 
				  <!------NOTE- If you add pics in here you will also need to adjust the gkMaxPics value on the screens.php page ------>			
<table width="511" height="128" border="0" align="center" cellpadding="0" cellspacing="0" background="images/screens_background.gif">              
  <tr>
    <td><img src="/images/screens_top.gif"></td
  </tr>
  <tr>
    <td>
	  <table width="500" border="0" cellspacing="0" cellpadding="0" align="center" >
	    <tr>
		  <td align="left">&nbsp;&nbsp;&nbsp;&nbsp;<strong>Newest Screens</strong><br><br></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(120);"><img src="/images/screenshots/screenthumb_120.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(119);"><img src="/images/screenshots/screenthumb_119.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(118);"><img src="/images/screenshots/screenthumb_118.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>				
		<tr>
		  <td align="center"><a href="javascript:showScreen(117);"><img src="/images/screenshots/screenthumb_117.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(116);"><img src="/images/screenshots/screenthumb_116.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(115);"><img src="/images/screenshots/screenthumb_115.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(114);"><img src="/images/screenshots/screenthumb_114.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(113);"><img src="/images/screenshots/screenthumb_113.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>	
		<tr>
		  <td align="left"><br>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Screenshot Archive:</strong><br><br></td>
		</tr>
				<tr>
		  <td align="center"><a href="javascript:showScreen(112);"><img src="/images/screenshots/screenthumb_112.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>	
		<tr>
		  <td align="center"><a href="javascript:showScreen(111);"><img src="/images/screenshots/screenthumb_111.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(110);"><img src="/images/screenshots/screenthumb_110.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(109);"><img src="/images/screenshots/screenthumb_109.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(108);"><img src="/images/screenshots/screenthumb_108.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(107);"><img src="/images/screenshots/screenthumb_107.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>				
		<tr>
		  <td align="center"><a href="javascript:showScreen(106);"><img src="/images/screenshots/screenthumb_106.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(105);"><img src="/images/screenshots/screenthumb_105.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(104);"><img src="/images/screenshots/screenthumb_104.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(103);"><img src="/images/screenshots/screenthumb_103.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(102);"><img src="/images/screenshots/screenthumb_102.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>	
		<tr>
		  <td align="center"><a href="javascript:showScreen(101);"><img src="/images/screenshots/screenthumb_101.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(100);"><img src="/images/screenshots/screenthumb_100.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(99);"><img src="/images/screenshots/screenthumb_99.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(98);"><img src="/images/screenshots/screenthumb_98.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(97);"><img src="/images/screenshots/screenthumb_97.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(96);"><img src="/images/screenshots/screenthumb_96.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(95);"><img src="/images/screenshots/screenthumb_95.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(94);"><img src="/images/screenshots/screenthumb_94.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(93);"><img src="/images/screenshots/screenthumb_93.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(92);"><img src="/images/screenshots/screenthumb_92.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>	
		<tr>
		  <td align="center"><a href="javascript:showScreen(91);"><img src="/images/screenshots/screenthumb_91.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(90);"><img src="/images/screenshots/screenthumb_90.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(89);"><img src="/images/screenshots/screenthumb_89.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(88);"><img src="/images/screenshots/screenthumb_88.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(87);"><img src="/images/screenshots/screenthumb_87.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>	
		<tr>
		  <td align="center"><a href="javascript:showScreen(86);"><img src="/images/screenshots/screenthumb_86.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(85);"><img src="/images/screenshots/screenthumb_85.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(84);"><img src="/images/screenshots/screenthumb_84.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(83);"><img src="/images/screenshots/screenthumb_83.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(82);"><img src="/images/screenshots/screenthumb_82.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(81);"><img src="/images/screenshots/screenthumb_81.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(80);"><img src="/images/screenshots/screenthumb_80.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(79);"><img src="/images/screenshots/screenthumb_79.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(78);"><img src="/images/screenshots/screenthumb_78.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(77);"><img src="/images/screenshots/screenthumb_77.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>		
		<tr>
		  <td align="center"><a href="javascript:showScreen(76);"><img src="/images/screenshots/screenthumb_76.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(75);"><img src="/images/screenshots/screenthumb_75.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(74);"><img src="/images/screenshots/screenthumb_74.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(73);"><img src="/images/screenshots/screenthumb_73.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(72);"><img src="/images/screenshots/screenthumb_72.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr> 
		<tr>
		  <td align="center"><a href="javascript:showScreen(71);"><img src="/images/screenshots/screenthumb_71.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(70);"><img src="/images/screenshots/screenthumb_70.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(69);"><img src="/images/screenshots/screenthumb_69.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(68);"><img src="/images/screenshots/screenthumb_68.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(67);"><img src="/images/screenshots/screenthumb_67.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(64);"><img src="/images/screenshots/screenthumb_64.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(65);"><img src="/images/screenshots/screenthumb_65.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(66);"><img src="/images/screenshots/screenthumb_66.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(62);"><img src="/images/screenshots/screenthumb_62.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(63);"><img src="/images/screenshots/screenthumb_63.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(61);"><img src="/images/screenshots/screenthumb_61.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(59);"><img src="/images/screenshots/screenthumb_59.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(60);"><img src="/images/screenshots/screenthumb_60.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(57);"><img src="/images/screenshots/screenthumb_57.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(58);"><img src="/images/screenshots/screenthumb_58.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(55);"><img src="/images/screenshots/screenthumb_55.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(56);"><img src="/images/screenshots/screenthumb_56.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(52);"><img src="/images/screenshots/screenthumb_52.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(53);"><img src="/images/screenshots/screenthumb_53.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(54);"><img src="/images/screenshots/screenthumb_54.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(48);"><img src="/images/screenshots/screenthumb_48.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(49);"><img src="/images/screenshots/screenthumb_49.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(50);"><img src="/images/screenshots/screenthumb_50.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(51);"><img src="/images/screenshots/screenthumb_51.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(47);"><img src="/images/screenshots/screenthumb_47.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(46);"><img src="/images/screenshots/screenthumb_46.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(45);"><img src="/images/screenshots/screenthumb_45.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(44);"><img src="/images/screenshots/screenthumb_44.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(43);"><img src="/images/screenshots/screenthumb_43.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(42);"><img src="/images/screenshots/screenthumb_42.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(41);"><img src="/images/screenshots/screenthumb_41.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(40);"><img src="/images/screenshots/screenthumb_40.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(39);"><img src="/images/screenshots/screenthumb_39.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(38);"><img src="/images/screenshots/screenthumb_38.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(37);"><img src="/images/screenshots/screenthumb_37.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
	    <tr>
		  <td align="center"><a href="javascript:showScreen(36);"><img src="/images/screenshots/screenthumb_36.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(35);"><img src="/images/screenshots/screenthumb_35.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(34);"><img src="/images/screenshots/screenthumb_34.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(33);"><img src="/images/screenshots/screenthumb_33.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(32);"><img src="/images/screenshots/screenthumb_32.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
	    <tr>
		  <td align="center"><a href="javascript:showScreen(31);"><img src="/images/screenshots/screenthumb_31.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(30);"><img src="/images/screenshots/screenthumb_30.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(26);"><img src="/images/screenshots/screenthumb_26.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(27);"><img src="/images/screenshots/screenthumb_27.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(28);"><img src="/images/screenshots/screenthumb_28.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
	    <tr>
		  <td align="center"><a href="javascript:showScreen(20);"><img src="/images/screenshots/screenthumb_20.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(19);"><img src="/images/screenshots/screenthumb_19.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(18);"><img src="/images/screenshots/screenthumb_18.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(17);"><img src="/images/screenshots/screenthumb_17.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(29);"><img src="/images/screenshots/screenthumb_29.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(25);"><img src="/images/screenshots/screenthumb_25.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(23);"><img src="/images/screenshots/screenthumb_23.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(22);"><img src="/images/screenshots/screenthumb_22.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(21);"><img src="/images/screenshots/screenthumb_21.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(24);"><img src="/images/screenshots/screenthumb_24.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>	    
		<tr>
	  	  <td align="center"><a href="javascript:showScreen(16);"><img src="/images/screenshots/screenthumb_16.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(15);"><img src="/images/screenshots/screenthumb_15.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(14);"><img src="/images/screenshots/screenthumb_14.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(13);"><img src="/images/screenshots/screenthumb_13.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(12);"><img src="/images/screenshots/screenthumb_12.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(1);"><img src="/images/screenshots/screenthumb_1.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(2);"><img src="/images/screenshots/screenthumb_2.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(3);"><img src="/images/screenshots/screenthumb_3.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(4);"><img src="/images/screenshots/screenthumb_4.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(11);"><img src="/images/screenshots/screenthumb_11.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
		</tr>
		<tr>
		  <td align="center"><a href="javascript:showScreen(5);"><img src="/images/screenshots/screenthumb_5.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(7);"><img src="/images/screenshots/screenthumb_7.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(8);"><img src="/images/screenshots/screenthumb_8.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(9);"><img src="/images/screenshots/screenthumb_9.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a><a href="javascript:showScreen(10);"><img src="/images/screenshots/screenthumb_10.gif" width="81" height="55" hspace="2" vspace="2" border="0"></a></td>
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
