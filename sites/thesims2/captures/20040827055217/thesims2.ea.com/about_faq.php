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
				<strong>The Sims&trade; 2 FAQ</strong></td><td width="25">&nbsp;</td></tr>
				<tr><td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
				<td colspan="2">
				<p><strong>What is The Sims 2?</strong><br>
				The Sims 2 is the first entirely-new generation of The Sims, the ground-breaking game that allowed players to create and control people. The Sims 2 challenges you to direct the journey of your Sims' lives as they grow from infancy through childhood, teenage life and adulthood.<br>
				Read more in the <a href="about.php">About Section</a>.</p>
				
				<p><strong>Is The Sims 2 a stand-alone or an add on pack?</strong><br>
				It's first entirely new stand-alone version in four years, since the original launched in 2000.</p>
				
				<p><strong>When is The Sims 2 coming out?</strong><br>
				The game will be available worldwide on September 17, 2004<p>
				
				<p><strong>What are the PC system requirements?</strong><br>
				Check out the <a href="about_system_specs.php">System Requirements</a> to learn more.
				
				<p><strong>How will aging of the Sims go?</strong><br>
				Players will guide their Sims' lives as they grow up. You will be able to guide them thru key life phases including baby, toddler, child, teen, adult and seniors. In The Sims 2, actions will have repercussions, and decisions made when your Sim is a toddler, child or teen will affect their life choices and ultimate happiness as an adult. As your Sims age, they will collect a variety of memories over the course of their lives that shape who they are.</p>
				
				<p><strong>How long will each lifespan be?</strong><br>
				Each Sim lifespan will progress thorough six different stages:  infant, toddler, child, teen, adult and elder.  As Sims  age into elders, they will live long enough to experience their grandkids growing up. The exact time table, in game time, has not been finalized.</p>
				
				<p><strong>I own The Sims and expansion packs for The Sims. Will any of the expansion packs for The Sims work with The Sims 2?</strong><br>
				No, The Sims 2 is an entirely new version, based on the original game. There will be new expansion packs for The Sims 2.</p>
				
				<p><strong>Will players be able to create content for Sims 2?</strong><br>
				Yes, absolutely. We've already released The Sims 2 Body Shop for players to make their own content before the game ships. Check out the showcase to see tens of thousands of player-made Sims, or download <a href="http://thesims2.ea.com/bodyshop.php">The Sims 2 Body Shop</a> tool yourself.
</p>
				
				<p><strong>What types of objects are there for Sims of different ages?</strong><br>
				We are working on a variety of objects that are appropriate for Sims of different ages. For example toddlers will have special toys, including xylophone, teddy bear and building blocks.</p>
				
				<p><strong>Will there be cheat codes just like the original version and the expansion packs?</strong><br>
				The Sims 2 will have cheat codes, but we anticipate that they will be new.</p>
				
				<p><strong>Will there be a community area in the game or will we have to wait for an expansion pack?</strong><br>
				In The Sims 2 Community lots are part of the neighborhood. At this point we're planning on letting you take your Sims to this community area to go grocery shopping or purchase clothing.</p>
				
				<p><strong>Will the Newbies and Goths be in The Sims 2?</strong><br>
				Yes, of course. It wouldn't be a Sims game without them.</p>
				
				<p><strong>What is the maximum number of Sims in a household?</strong><br>
				There will be a total of eight in each household to keep it manageable for the player.</p>
				
				<p><strong>What will the neighborhoods look like?</strong><br>
				The neighborhoods in The Sims 2 will be much richer and more customizable. You'll be able to import your own sculpted territories from SimCity 4 to shape the landscape of neighborhoods in The Sims 2. When you are in a lot, you will not see the grey background like in the first version of The Sims.</p>
				
				<p><strong>Will there be divorces?</strong><br>
				Yes, the Sims will be able to get divorced.</p>
				
				<p><strong>Will teens be able to "woohoo?"</strong><br>
				No, but adults and elders will be able to "woohoo". However, there will be unique social options for each age, including teens.</p>
				
				<p><strong>Will Sims know which room is theirs, and not sleep in their parents room, and parent sleep in the kids room?</strong><br>
				They will not initially automatically know to sleep in their own bed but you will be able to teach them to.</p>
				
				<p><strong>What build and buy mode objects can be placed in diagonal walls?</strong><br>
				You can place windows and doors in diagonal walls. At this time we are still exploring the details around other objects.</p>
				
				<a name="#part2"></a>
				<p class="date"><strong>Part 2 Added on 1.22.04</strong></p>				
				
				<p><strong>Will separate families be able to live together? </strong><br>
				Yes, you’ll be able to create households of Sims living together that are not genetically related to one another. Create anything from a sorority house to a commune or a retirement home to a bachelor pad! You can also create a huge extended family household all under one roof, including grandparents, parents, kids, and various relatives such as aunts, uncles and cousins.</p>		
				
				<p><strong>How many floors can a house have?</strong><br>
				In The Sims 2, buildings will have three stories. In addition, there will be the ability to build a rooftop floor.</p>
				
				<p><strong>Will we be able to do more interactions with babies besides sing, feed, and play? If so, what are some of them?</strong><br>
				There will be a lot of special social interactions for babies beyond singing, feeding and playing with them. Your Sims will be able to teach their babies to walk and talk. Adult Sims can toss the babies up in the air and catch them safely. Plus, the babies will need to be changed, bathed and put to sleep. Sometimes, a baby will surprise everyone and toddle over to play in the toilet on their very own.</p>	
				
				<p><strong>How will the careers be different in The Sims 2?</strong><br>
				We’ve made several changes to the career game.   First, as your Sims progress though their career tracks, they will have access to different clothes to show off their career levels. In addition, if they make it to the top, not only will they have “styling new threads,” but they'll also unlock a special career object. Your Sims will also now have weekends with some time off from work to spend a little more time at home with their family and friends. Finally, teenage and elder Sims will have different career choices from adult Sims.</p>
				
				<p><strong>Are there any new types of deaths?</strong><br>
				Yes, in The Sims 2 your Sims will now die of old age.</p>
				
				<p><strong>How much detail will there be for big life events?</strong><br>
				In The Sims 2, big life moments will have a lot more texture and detail compared to the original Sims. For example, when your Sim gets married or abducted by aliens there will be in-game cinematics and special effects that bring that event vividly to life and effectively emphasize the drama.</p>
				
				<p><strong>Will they able to do laundry?</strong><br>
				We don’t plan on letting Sims do their laundry in The Sims 2.  Why is everyone so fixated with laundry?</p>
				
				<p><strong>If one Sim is involved with another Sim and then has and affair and gets pregnant by that other Sim, will the first Sim that they were seriously involved with know that it isn't their baby when it's born?</strong><br>
				Yes, there is the possibility that Sims will have affairs and their indiscretions will be revealed.</p>
				
				<p><strong>How will move outs occur?</strong><br>
				When Sims move out they will take all the objects they own with them. Those will then be available to them in their new dwelling.</p>				
				</td>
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
