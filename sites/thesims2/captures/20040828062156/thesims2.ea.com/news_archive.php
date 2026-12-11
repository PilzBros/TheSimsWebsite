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
		
		whichButton="news";
</script>
</head>
<body bgcolor="003062" onload="stickyButtonHandler('news')">
<!---begin main content area----->
<table width="794" border="0" align="center" cellpadding="0" cellspacing="0" background="images/background_design_community.jpg" bgcolor="#4052B6">
  <tr>
    <td>
<!----begin inner table---->
	  <table width="794" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr align="center"> 
          <td height="193" colspan="3">
            <!----begin content framing table---->
            <table width="794" height="196" border="0" cellpadding="0" cellspacing="0" background="images/background_top_community.gif">
                            
              <tr>                 
                <td width="464" height="115">                   
                  <!-- Begin Navbar layers -->                  
                  <table border="0" cellspacing="0" cellpadding="0" height="57">
 <tr> 
   <td valign="bottom" width="64" height="100"><img src="/images/pixel.gif" width="64" height="101"></td>
   <td width="79" valign="bottom"><a href="http://thesims2.ea.com/index_community.php" onMouseOver='community.src="/images/button_community_yellow.gif"' onMouseOut=stickyButtonHandler('community') onMouseDown='community.src="/images/button_community_yellow.gif"'><img src="/images/button_community_blue.gif" width="79" height="64" border="0" alt="Community" name="community"></a></td> 
   <td width="79" valign="bottom"><a href="http://thesims2.ea.com/news.php" onMouseOver='news.src="/images/button_news_yellow.gif"' onMouseOut=stickyButtonHandler('news') onMouseDown='news.src="/images/button_news_yellow.gif"'><img src="images/button_news_blue.gif" width="79" height="64" border="0" alt="News" name="news"></a></td>
   <td width="79" valign="bottom"><a href="http://thesims2.ea.com/fansites.php" onMouseOver='fansites.src="/images/button_fansites_yellow.gif"' onMouseOut=stickyButtonHandler('fansites') onMouseDown='fansites.src="/images/button_fansites_yellow.gif"'><img src="images/button_fansites_blue.gif" width="79" height="64" border="0" alt="Fan Sites" name="fansites"></a></td>		          
   <td width="79" valign="bottom"><a href="http://thesims2.ea.com/chat.php" onMouseOver='chat.src="/images/button_chat_yellow.gif"' onMouseOut=stickyButtonHandler('chat') onMouseDown='chat.src="/images/button_chat_yellow.gif"'><img src="images/button_chat_blue.gif" width="79" height="64" border="0" alt="Chat" name="chat"></a></td>
   <td width="79" valign="bottom"><a href="http://thesims2.ea.com/showcase.php" onMouseOver='showcase.src="/images/button_showcase_yellow.gif"' onMouseOut='showcase.src="/images/button_showcase_blue.gif"' onMouseDown='showcase.src="/images/button_showcase_yellow.gif"'><img src="images/button_showcase_blue.gif" width="79" height="64" border="0" alt="The Sims&trade; 2 Body Shop Showcase" name="showcase"></a></td>
  </tr>
 </table>
                  
                  <!-- End Navbar layers -->
                </td>
                <td width="235" align="right"><a href="index.php"><img src="images/pixel.gif" width="235" height="104" border="0"></a></td>
                <td width="95" align="left"><a href="index.php"><img src="images/pixel.gif" width="10" height="100" border="0"></a></td>
              </tr>              
              <tr>                
                <td height="78" colspan="2"><table width="699" height="78" border="0" cellpadding="0" cellspacing="0">
                    <tr> 
                      <td width="363" align="right"><img src="images/header_community.gif" width="215" height="62" hspace="24" vspace="0" border="0"></td>
                      <td width="336" height="78" align="right" valign="top"><a href="index.php"><img src="images/pixel.gif" width="234" height="78" border="0"></a></td>
                    </tr>
                    
                  </table></td>
                <td valign="bottom" align="right"><a href="index_game.php" onMouseOver='arrow_game.src="/images/arrow_game.gif"' onMouseOut='arrow_game.src="/images/arrow_game_blue.gif"' onMouseDown='arrow_game.src="/images/arrow_game.gif"'><img src="images/arrow_game_blue.gif" alt="The Game" name="arrow_game" width="95" height="70" hspace="0" vspace="0" border="0"></a></td>
              </tr>            
            </table>
            <!----begin header area---->
		    </td>
        </tr>
        <tr> 
          <td width="59" valign="top" background="images/background_left_tile.gif"><img src="images/background_top_left.gif" width="59" height="222" hspace="0" vspace="0" border="0"></td>
          <td width="681" rowspan="2" valign="top">
		   <!--- Begin News Title Area ---->
		    <table border="0" cellpadding="0" cellspacing="0" width="100%">				  
			  <tr> 
			    <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
			    <td align="center" valign="top" width="111"><img src="/images/news_header_green.gif" width="150" height="100" vspace="0" hspace="0" border="0"><!-- <img src="/images/header_big_news2.gif" width="148" height="103" vspace="0" hspace="0" border="0"> --></td>
			    <td width="10"><img src="/images/pixel.gif" width="10" border="0"></td>
			    <td>If you missed some news, this is the place to find it.<br>
				<br>
				<< <a href="news.php" lass="LinkGame">Return to News</a>
				</td>
				<td width="10"><img src="/images/pixel.gif" width="70" border="0"></td>
			  </tr>
			  </table>
<!--- End News Title Area ---->
			  <table border="0" cellpadding="0" cellspacing="0">		
              <tr>
			    <td colspan="5">
				<!----start news area---->	
				<table>				
				  <td>
				    <tr>
				      <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
					    <td>
					      <table>
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 24, 2004</span><br>
							 <span class="NewsTitle">Romance Sim In Action</span><br>
                             A tried and true Romance Sim wants to find love as much as possible, and damn the consequences! Check out Donnie on his path through life!<br>
							 <span class="LinkArrows">>></span> <a href="videos.php" class="LinkGame">Go To Videos</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						<!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 17, 2004</span><br>
							 <span class="NewsTitle">Interview With The Sims 2 Producer, Jonathan Knight</span><br>
                             What are aspirations? How many hats is enough for a Producer on The Sims 2?  Find out the answers to these questions and more!<br>
							 <span class="LinkArrows">>></span> <a href="news_interview_jonathanknight.php" class="LinkGame">Read Interview</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						<!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 17, 2004</span><br>
							 <span class="NewsTitle">Designer Diary #8</span><br>
                             "Without a doubt, The Sims 2 will be one of the biggest gaming events of the year when it is released in September. The sequel to one of the most successful games of all time, The Sims 2 is more than just a graphical upgrade of the original game."<br>
							 <span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/preview_6100496.html" target="_new" class="LinkGame">Read Interview</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                        <!----end news item---->
						<!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 17, 2004</span><br>
							 <span class="NewsTitle">The Sims Resource Bodyshop Contest</span><br>
                              The Sims Resource is looking for clothing items created in BodyShop that sport the color schemes and logos of The Sims 1 and the Expansion Packs. Check out the rules and start making clothes!<br>
							 <span class="LinkArrows">>></span> <a href="http://sims2.thesimsresource.com/competitions/retroskins.php" target="_new" class="LinkGame">Go To TheSimsResource.com</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                        <!----end news item---->
						<!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 17, 2004</span><br>
							 <span class="NewsTitle">Rapunzle, Rapunzle... Let me mod your hair!</span><br>
                             Do you want to start making hair for your Sims but you're feeling kinda lazy?  Check out this awesome community-made tutorial to get you started. <br>
							 <span class="LinkArrows">>></span> <a href="http://members.fortunecity.com/lpx/tutorials/hair.html" target="_new" class="LinkGame">School Me!</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                        <!----end news item---->
						<!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 10, 2004</span><br>
							 <span class="NewsTitle">Goodies!</span><br>
                             We have opened a new Goodies section and posted new wallpapers for you! Now you can decortate you desktop in style with The Sims 2.<br>
							 <span class="LinkArrows">>></span> <a href="goodies.php" class="LinkGame">Decorate Your Desktop</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item----> 
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 10, 2004</span><br>
							 <span class="NewsTitle">Exclusive Flirting 101 Video</span><br>
                             How do Sims flirt?  Here is a video teaching you how it's done, the wrong way.<br>
							 <span class="LinkArrows">>></span> <a href="videos.php" class="LinkGame">Watch The Video</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item----> 
						 <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 3, 2004</span><br>
							 <span class="NewsTitle">Like Our New Look?</span><br>
                             We got a new logo and have updated the site to match!  We have also updated the fan site kit so you can have a copy of the new logo.<br>
							 <span class="LinkArrows">>></span> <a href="fansites.php" class="LinkGame">Download The Fan Site Kit</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item----> 
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 3, 2004</span><br>
							 <span class="NewsTitle">Inspiring New Aspirations Screens</span><br>
                             You probably have wishes and dreams and aspirations of your own. Check out these Sims living out their aspirations.<br>
							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item----> 
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, June 3, 2004</span><br>
							 <span class="NewsTitle">We Want Your Opinion About The Sims 2</span><br>
                             We will be conducting focus groups to discuss The Sims 2 on the evening of Wednesday, June 16, in Sunnyvale, California.<br>
							 <br>
							 If you own The Sims on PC and are interested in participating, please email your name & phone number to: <a href="mailto:gameplay@nicholsresearch.com">gameplay@nicholsresearch.com</a> and mention The Sims groups.  An indepent research group will then contact you to discuss the details, as needed to select the final participants.<br>
							 </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->                   	
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, May 27, 2004</span><br>
							 <span class="NewsTitle">E3 Demo Exclusives</span><br>
                             See exclusive screenshots from the E3 demo.  See what happens at the family BBQ when old flames ignite.<br>
							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, May 27, 2004</span><br>
							 <span class="NewsTitle">Aspirations Screens</span><br>
                              We gathered up a bunch of screenshots that were exclusive to other sites and haven't been posted here yet.  Now they are all in one place for your viewing pleasure. <br>
							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          											
						  <!--- start news item---->
						  <tr> 
                            <td colspan="5"><img src="/images/e3_awards/editorschoice.gif" width="100" hspace="5" border="0"><img src="/images/e3_awards/bestofshow.gif" width="80" hspace="5" border="0"><img src="/images/e3_awards/gamespot.gif" width="81" hspace="5" border="0"></td>
                          </tr>
                          <tr> 
                            <td colspan="5"> <span class="Date">Tuesday, May 25, 2004</span><br>
							 <span class="NewsTitle">The Sims 2 Returns From E3 With Accolades!</span><br>
                             Critics dole out accolades at E3 Tradeshow. The Sims 2 garners the Editors Choice Award, Best Strategy Game and Best PC Simulation. Read the reviews to see what else they had to say!<br>
							 <span class="LinkArrows">>></span> <a href="http://www.gamespot.com/features/6098994/p-17.html" target="_new" class="LinkGame">GameSpot.com</a><br>
							 <span class="LinkArrows">>></span> <a href="http://www.gamespy.com/articles/516/516868p2.html" target="_new" class="LinkGame">GameSpy.com</a><br>
							 <span class="LinkArrows">>></span> <a href="http://pc.ign.com/articles/517/517944p3.html" target="_new" class="LinkGame">IGN.com</a>
							 </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, May 20, 2004</span><br>
							 <span class="NewsTitle">Get Intimate With Your Body (Shop)!</span><br>
                              So, you've downloaded the Body Shop, but your Sims 2 creations keep turning out less than divine. What do you do? You check out the new Sims 2 Body Shop tutorial, that's what!<br>
							 <span class="LinkArrows">>></span> <a href="tutorial_1.php" class="LinkGame">School My Body!</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, May 20, 2004</span><br>
							 <span class="NewsTitle">The Sims 2 E3 Video</span><br>
                              It was shown to thousands of people that attened E3 on a huge screen and now you can watch it in the peace and quiet of your own home without waiting in a huge line.<br>
							 <span class="LinkArrows">>></span> <a href="videos.php" class="LinkGame">Go To Videos</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, May 13, 2004</span><br>
							 <span class="NewsTitle">Chat With Darren Futa About The Sims 2 Body Shop</span><br>
                              Get your questions answered from our chat event about The Sims 2 Body Shop with Producer, Darren Futa and lead Engineer, Bruce Wilkie.<br>
							  <span class="LinkArrows">>></span> <a href="chat_05_13_04.php" class="LinkGame">Read The Transcripts</a>
							</td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, May 13, 2004</span><br>
							 <span class="NewsTitle">Sims 2 In The News</span><br>
                              With a release date officially announced (Sept. 17th, FYI) and the game-tastic Electronic Entertainment Expo in full swing, The Sims 2 has been popping up all over lately. Check out some of the Sims 2 articles and interviews below.<br>
							 <span class="LinkArrows">>></span> <a href="http://pc.gamespy.com/articles/513/513412p1.html?fromint=1" target="_blank" class="LinkGame">Gamespy Interview With Maxis General Manager Neil Young</a><br>
							<span class="LinkArrows">>></span> <a href="http://insider.ign.com/videos/teasers/512/512724.html" target="_blank" class="LinkGame">IGN Video Interview</a> (Subscription Required)
							 </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Tuesday, May 11, 2004</span><br>
							 <span class="NewsTitle">The Sims 2 Body Shop Is Here!</span><br>
                              It's here! The (second) most anticipated day in Sims 2 history arrives with the release of The Sims 2 Body Shop! Create customized friends and family 'til your heart's content. You won't believe the control you'll have over Sims creation with The Sims 2 Body Shop. Tailor your Sims in The Sims 2 Body shop until they're perfect, and then upload them onto our Sims 2 Showcase, so others can see your handiwork!<br>
							 <span class="LinkArrows">>></span> <a href="showcase.php" class="LinkGame">Visit The Sims 2 Body Shop Showcase</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, May 6, 2004</span><br>
							 <span class="NewsTitle">The Sims 2 Music Sample</span><br>
                              DJ Lucy Bradshaw drops a little mp3 musical montage on you so you can get a feel for just what sort of sounds will be pumping out your speakers when you finally pop that Sims 2 cd in your computers cd tray. <br>
							 <span class="LinkArrows">>></span> <a href="goodies/the_sims2_musical_montage.mp3" class="LinkGame">Download Musical Montage MP3</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 29, 2004</span><br>
							 <span class="NewsTitle">Designer Diary #7 with Lucy Bradshaw</span><br>
                              Hear what Lucy Bradshaw has to say about a cool new feature we have added to The Sims 2, called "Sims Movie Making."<br>
							 <span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/preview_6094864.html" target="_new" class="LinkGame">Go To GameSpot.com</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 29, 2004</span><br>
							 <span class="NewsTitle">Get The 411 on The Urbz</span><br>
                              Thanks to everyone that attended our chat event today.  We will be posting the transcripts on TheSims.com for those of you that couldn't make it.<br>
							 <span class="LinkArrows">>></span> <a href="http://www.thesims.com/us/" class="LinkGame">Go To TheSims.com</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 29, 2004</span><br>
							 <span class="NewsTitle">Sunny Spring Screens for Landscape Architects</span><br>
                              Using the new landscape architecture options found in The Sims 2 we tip our hats to Landscape Architects everywhere right from the comfort of our workstations.<br>
							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          						
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 22, 2004</span><br>
							 <span class="NewsTitle">EA Announces Plans for The URBZ* Sims In The City!</span><br>
                              The Sims are living in the city where reputation is everything. Players will custom-create these new Sims, called Urbz, by customizing their unique style and building their status to become the biggest "player" in the city.<br>
							  * URBZ is the working title.<br>
							 <span class="LinkArrows">>></span> <a href="http://thesims.ea.com/us/index.html?frame_src_content=/us/news/urbz-announce_pressrelease.php" target="_new" class="LinkGame">Go To Press Release</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 22, 2004</span><br>
							 <span class="NewsTitle">More Salacious Screenshots</span><br>
                              We have posted more screenshots with eye candy and some skins created using The Sims 2 Body Shop!<br>
							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          						
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 22, 2004</span><br>
							 <span class="NewsTitle">Interview With The Sims 2 Body Shop Producer, Darren Futa</span><br>
                              How will your Sims keep fit?  Here are a few new screenshots to show you some of your new options.<br>
							 <span class="LinkArrows">>></span> <a href="news_interview_darrenfuta.php" class="LinkGame">Go To Interview</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 8, 2004</span><br>
							 <span class="NewsTitle">Spring Break Screenshots!</span><br>
                              Do boys only have one thing on their mind?  Bet you can't guess what it is! Check out the new screenshots to see if you're right.<br>
							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 8, 2004</span><br>
							 <span class="NewsTitle">Live Sims Quiz at The Sims Chat</span><br>
                              This Sunday, April 11th 2004, The Sims Resource will be holding a Live Sims Quiz at The Sims Chat. The Quiz is open to anyone and will be great fun to take part in, regardless how competitively you play. They have some fantastic prizes to give away to the winners as well as to random players.<br>
							 <span class="LinkArrows">>></span> <a href="http://www.thesimschat.com/index.php" target="_new" class="LinkGame">Go To TheSimsChat.com</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, April 1, 2004</span><br>
							 <span class="NewsTitle">The Sims 2: Exclusive Screens on GameSpy</span><br>
                              These screens show off the new Camera Mode, which allows you to travel around the game as if you were a Sim, and view the game from ground level instead of the typical bird's-eye view. <br>
							 <span class="LinkArrows">>></span> <a href="http://archive.gamespy.com/screenshots/pc/thesims2/march04/" target="_new" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Tuesday, March 30, 2004</span><br>
							 <span class="NewsTitle">Lucy Bradshaw live in Chat, Thursday 4/01/04 3pm PST!</span><br>
                             Thank You to everyone that showed up at our chat event today.  We will be posting transcripts for those of you that couldn't make it.<br>
							 <span class="LinkArrows">>></span> <a href="chat_04_01_04.php" class="LinkGame">Read Transcripts</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 18, 2004</span><br>
							 <span class="NewsTitle">Happy St. Patricks Day!</span><br>
                             Are you wearing green today?  If not you're going to get pinched!  Happy St. Patricks Day from The Sims 2 team.<br>
 							 <span class="LinkArrows">>></span> <a href="images/screenshots/Happy_StPatricks_Day.jpg" onClick="window.open('images/screenshots/Happy_StPatricks_Day.jpg', 'Happy_StPatricks_Day', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=no,width=1054,height=798'); return(false)" target="_blank" class="LinkGame">Go To Greeting Card</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 18, 2004</span><br>
							 <span class="NewsTitle">Pool Party!</span><br>
                             Swiming, diving, swinging, and more!  See The Sims 2 summer pool party in the screenshots area!<br>
 							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 18, 2004</span><br>
							 <span class="NewsTitle">We Interrupt This Regularly Scheduled Program...</span><br>
                             There will be no SimDay next week due to the fact that Maxis is moving to EA's Redwood City campus. However, SimDay will return the following Thursday, April 1st where we plan on providing a slew of truthful, honest information.<br></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 11, 2004</span><br>
							 <span class="NewsTitle">Interview With The Sims 2 Assistant Producer, Lyndsay McGaw</span><br>
                             Many members of the team are incredibly passionate and dedicate far more than the average 40 hours a week sweating the details. We would like you to meet some of the people behind the game that are rarely in the limelight.  We recently sat down with Lyndsay McGaw to get her thoughts on everything from playing games to making them.<br>
 							 <span class="LinkArrows">>></span> <a href="news_interview_lyndsaymcgaw.php" class="LinkGame">Read Interview</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 11, 2004</span><br>
							 <span class="NewsTitle">2 New Exclusive Screenshots!</span><br>
                             We have 2 new exclusive screenshots that show how the new camera angles really let you get close to your Sims.<br>
 							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 4, 2004</span><br>
							 <span class="NewsTitle">Setting The Right Mood</span><br>
                             Moods, bubble bathes, food and art.  What more could a Sim want?  These new screenshots will show you how your new Sims will be spending their time!<br>
 							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 4, 2004</span><br>
							 <span class="NewsTitle">Caught On Tape!</span><br>
                             Watch how a cheating couple wait for the perfect moment to get together.<br>
 							 <span class="LinkArrows">>></span> <a href="filmstrips.php" class="LinkGame">Go To Filmstrips</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 4, 2004</span><br>
							 <span class="NewsTitle">The Sims Resource Super Weekend!</span><br>
                             This weekend (March 5th to 7th), The Sims Resource will be celebrating one of its popular Super Weekends to celebrate the launch their new Installation Wizard. To test this fantastic new feature (which installs and uninstalls complete sets and items directly into and out of your game at the simple click of a link), over 6,500 downloads will be available for free! <br>
 							 <span class="LinkArrows">>></span> <a href="http://www.thesimsresource.com" target="_new" class="LinkGame">Go To TheSimsResource.com</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, March 4, 2004</span><br>
							 <span class="NewsTitle">The Sims 2 Newsletter Archive Opened!</span><br>
                             If you have missed a newsletter or just want to re-read an old one, the Sims 2 Newsletter Archive is now open!<br>
 							 <span class="LinkArrows">>></span> <a href="newsletter_archive.php" class="LinkGame">Go To Newsletter Archive</a></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, February 26, 2004</span><br>
							 <span class="NewsTitle">KillerSims.com Celebrates its' 4th Anniversay With KSIMS-TV!</span><br>
                             KillerSims.com is celebrating 4 years on the web by launching a new program called KSIMS-TV!  The makers of KILLERSIMS just launched the TV project that allows broadcasting live from any Sims home into the living rooms of Sim City.<br>
 							 <span class="LinkArrows">>></span> <a href="http://www.killersims.com" target="_new" class="LinkGame">Go To KillerSims.com</a></td>
                            </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						   <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday, February 26, 2004</span><br>
							 <span class="NewsTitle">3 New Romantic Screenshots!</span><br>
                             Have you ever kissed up someone's arm? Or maybe put a tender kiss on their cheek? Find out how Sims work their magic!<br>
 							 <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a></td>
                            </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Monday, February 23, 2004</span><br>
							 <span class="NewsTitle">Artsy Chat, Thursday 2/26/04 3pm PST!</span><br>
                             Ever wonder what it is like to be a Maxis artist and work with Sims for a living? Find out when Maxis Art Directors Bob King and Dave Patch join us online this Thursday at 3pm PST!<br>
						    </td>
 						  </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
					  	  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Friday, February 20, 2004</span><br>
							 <span class="NewsTitle">We're Looking For Focus Group Particpants</span><br>
                              Own a Sims console product and live in Encino, CA?<br>
							  We'd love to hear from you!<br>
 							  <span class="LinkArrows">>></span> <a href="http://thesims.ea.com/us/index.html?frame_src_content=/us/news/focusgroup_2004march4.html" class="LinkGame">Find out more!</a> </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday February 19, 2004</span><br>
							 <span class="NewsTitle">More Slices Of The Sims 2 Life</span><br>
                              4 new slices of life have been added to the screenshots area. Becoming wealthy sure does pay off!<br> <span class="LinkArrows">>></span> 
                              <a href="screens.php" class="LinkGame">Show Me The Life!</a> </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday February 19, 2004</span><br>
							 <span class="NewsTitle">Interview With The Sims 2 Producer, Tim LeTourneau</span><br>	
                              "Another new mode dubbed camera mode, provides you with the opportunity to travel all over the game environment as if you were a Sim."<br>
							  <span class="LinkArrows">>></span> <a href="http://homelanfed.com/index.php?id=20640" class="LinkGame" target="_new">Go to HomeLanFed.com</a>*</td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday February 19, 2004</span><br>
							 <span class="NewsTitle">A Change in Chat</span><br>
                             Maxis is putting it’s nose to the grindstone working on The Sims 2, so starting this week Sim Chats will occur every other week. Tune in Thurs February 26 at 3pm PST for the next Sims Chat!<br></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
						  <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday February 12, 2004</span><br>
							 <span class="NewsTitle">Sims 2 Has All The Hot Shots!</span><br>
                              In this newly added filmstrip, two sims find chemistry at the hippest store in town. But can their money buy them love?<br>
							  <span class="LinkArrows">>></span> <a href="filmstrips.php" class="LinkGame">Take Me To The Strip!</a> </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Wednesday February 11, 2004</span><br> 
							<span class="NewsTitle">Maxis is Moving!</span><br>
                             When we started situating employees in our break rooms, we knew something had to change...<br>
							 <span class="LinkArrows">>></span> <a href="http://thesims.ea.com/us/index.html?frame_src_content=/us/news/maxismoves.html" class="LinkGame" target="_new">Moving News</a> </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
					      <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Tuesday February 10, 2004</span><br>
							 <span class="NewsTitle">MaxisLuc in Chat, Thursday 2/12/04 3pm PST!</span><br>
                              Thanks to everyone that showed up at this event, we have posted transcripts soon for those of you that couldn't make it.<br>
							  <span class="LinkArrows">>></span> <a href="chat_02_12_04.php" class="LinkGame">Read The Transcripts</a> </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday February 5, 2004</span><br>
							 <span class="NewsTitle">Building Tool And Career Option Screenshots</span><br>
                              We have some new buildings for you to look at and some new careers as well. Plus we have 2 new shots of female and male Sims.<br>
							  <span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a>	
                            </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end news item---->
                          <!--- start news item---->
                          <tr> 
                            <td colspan="5"> <span class="Date">Thursday February 5, 2004</span><br> <span class="NewsTitle">Interview 
                              With Heather Castillo from SimFreaks.com</span><br>
                              Who is the main freak behind the popular SimFreaks.com website? Meet Heather Castillo and find out how 
                              she got started!<br>
							  <span class="LinkArrows">>></span> <a href="news_interview_simfreaks.php" class="LinkGame">Go To Interview</a> </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                       <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 29, 2004</span><br>
						    <span class="NewsTitle">Interview With ChEeTaH from TheSimsZone.co.uk</span><br>					
							Who is this Sim Brother and who gave him that Asian money?  Find out who his dream fooseball partner is and more in our interview with ChEeTaH from TheSimsZone.co.uk.<br>
							<span class="LinkArrows">>></span> <a href="news_interview_thesimszone.php" class="LinkGame">Go To Interview</a>	
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 29, 2004</span><br>
						    <span class="NewsTitle">3 New Screenshots Showing Decor</span><br>					
							Modern, Japanese and Eastern themes are shown in 3 new screenshots.  Head on over to the screenshots section to view these fabulous new interiors.<br>
							<span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a>	
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Wednesday January 28, 2004</span><br>
						    <span class="NewsTitle">And Now for Something Completely Different…</span><br>					
							The Maxiods are all packed up and ready to roll! We won’t be holding a chat event this week on the Sims site, instead we are taking a virtual school bus for a field trip over to The Sims Resource to hang out in their chat room. Chat with MaxisLucky, MaxisDano, Maxiskitty and MaxisMojo at the Sims Resource site this Thursday at 11am PST.<br>
							<span class="LinkArrows">>></span> <a href="http://www.thesimschat.com/index.php" target="_new" class="LinkGame">Go To TheSimsChat.com</a>	
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Tuesday January 27, 2004</span><br>
						    <span class="NewsTitle">The Sims 2 Update</span><br>					
							"EA will ship The Sims 2 in the later half of Calandar Year '04."<br>
							<span class="LinkArrows">>></span> <a href="news_releasedate.php" class="LinkGame">Read Annoucement</a>		
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 22, 2004</span><br>
						    <span class="NewsTitle">Ooo la la! Luc Barthelet in Chat, Thursday 1/22/04 3pm PST!</span><br>					
							Thank you to everyone that showed up to our chat event with Luc.  We have posted the chat transcripts for those of you that couldn't make it.<br>
							<span class="LinkArrows">>></span> <a href="chat_01_22_04.php" class="LinkGame">Go To Transcripts</a>		
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 22, 2004</span><br>
						    <span class="NewsTitle">Updated FAQ About The Sims 2</span><br>					
							How many floors can a house have? Will separate families be able to live together?  Find out the answers to these important questions and more on the updated FAQ page!<br>
							<span class="LinkArrows">>></span> <a href="about_faq.php#part2" class="LinkGame">FAQ me!</a>		
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 22, 2004</span><br>
						    <span class="NewsTitle">Interview With WorldSims.org</span><br>					
							Who is ManagerJosh and why does he think he's a manager?  Find out what makes this webmaster scream and faint.<br>
							<span class="LinkArrows">>></span> <a href="news_interview_worldsims.php" class="LinkGame">Go To Interview</a>	
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->	
					   	<!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 15, 2004</span><br>
						    <span class="NewsTitle">More New Screenshots</span><br>					
							Get your screenshot fix with juggling bikini babes, newlyweds kissing on the alter, a BBQ romance and more fun with the obstacle course.<br>
							<span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a>		
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 15, 2004</span><br>
						    <span class="NewsTitle">The Story Of The Sims 2 Screenshots</span><br>					
							SidDog has created his own story about The Sims 2 screenshots. Find out how it all started one night at Jenny's house.<br>
							<span class="LinkArrows">>></span> <a href="http://www.thesims.com/us/index.html?action=viewalbum&family_id=196415" target="_new" class="LinkGame">Read The Screenshot Story</a>		
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 15, 2004</span><br>
						    <span class="NewsTitle">ActionTrip.com Previews The Sims 2</span><br>					
							"The best part is that the camera is extremely flexible, giving you a possibility to set the tone of the in-game atmosphere to your preference."<br>
							<span class="LinkArrows">>></span> <a href="http://www.actiontrip.com/previews/thesims2_p.phtml" target="_new" class="LinkGame">Read Preview</a>		
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 8, 2004</span><br>
						    <span class="NewsTitle">The Sims 2 Designer Diary - Part 6</span><br>					
							"Playing The Sims 2 in camera mode is a revelation. You feel like you are there." - Lucy Bradshaw, VP of PC development. <br>
							<span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/preview_6086123.html" target="_new" class="LinkGame">Go To GameSpot.com</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 8, 2004</span><br>
						    <span class="NewsTitle">More Screenshots!</span><br>					
							Kissing, spying, a cheerleader obstacle course, helicopters, dorm rooms, and Sims getting busted are all just part of another day here at TheSims2.com<br>
							<span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday January 8, 2004</span><br>
						    <span class="NewsTitle">Fansite Kit Updated</span><br>					
							We have updated the fan site kit with Buddy Icons, buttons, wallpapers, and more so you can be creative with your fan site. Don't forget to submit your fan site to the <a href="http://thesims2.ea.com/fansites.php?action=linkForm&category_id=0">fan site list</a> when you're done!<br>
							<span class="LinkArrows">>></span> <a href="approval_fansitekit.php" class="LinkGame">Go To Fan Site Kit</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday December 25, 2003</span><br>
						    <span class="NewsTitle">Happy Holidays!!</span><br>					
							We hope that you are enjoying the holidays and we have left you with a few presents under our vitural tree.  Check out the screenshots section to see more new dream houses and a picture of a wedding!<br>
							<br>
							We will be back the first week of January with more updates but until then we're on holiday. Cheers! See you in 2004!
						<br>
							<span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday December 25, 2003</span><br>
						    <span class="NewsTitle">Interview With Will Wright</span><br>					
							"Apropos the season where "you better be good, you better be nice," GameSpot sought out Will Wright to investigate the nuances of the The Sims 2..."<br>
							<span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/news_6085945.html" target="_new" class="LinkGame">Go To GameSpot.com</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday December 18, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Dream Homes</span><br>					
							We have 4 new pictures in the Screenshots area!  Follow the links below see a few fabulous new options for building and customizing your Sims’ dream home.<br>
							<span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">Go To Screenshots</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Monday December 15, 2003</span><br>
						    <span class="NewsTitle">The Sims&trade; 2 Chat Thursday 12.18.03 3pm PST!</span><br>					
							Thanks to everyone that showed up, we have posted the transcripts for those of you that were unable to make it.<br>
							<span class="LinkArrows">>></span> <a href="chat_12_18_03.php" class="LinkGame">Go To Chat Transcripts</a>
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday December 11, 2003</span><br>
						    <span class="NewsTitle">Want To See The Sims 2 Neighborhood?</span><br>					
							Rainbows, bridges, water and more can all be seen in this spectacular neighborhood fly-through.<br>
							<span class="LinkArrows">>></span> <a href="videos.php" class="LinkGame">Go To Videos</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday December 11, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Hardware Survey Sweepstake</span><br>					
							Those hard working guys over at The Sims Resource have created a new website called TheSimsWorkshop.com featuring tutorials for the Sims games. They are also hosting a The Sims 2 Hardware Survey Sweepstakes where you could win an awesome video card! Check your system to see if it will run The Sims 2 and enter!<br>
							<span class="LinkArrows">>></span> <a href="http://www.thesimsworkshop.com" target="_new" class="LinkGame">Go To TheSimsWorkshop.com</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday December 11, 2003</span><br>
						    <span class="NewsTitle">Interview With SimPrograms.com</span><br>					
							Who is the brain behind SimPrograms.com? What makes this guy tick?  Find out all you ever wanted to know about him and more!<br>
							<span class="LinkArrows">>></span> <a href="news_interview_simprograms.php" class="LinkGame">Read Interview</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
			   <!--- start news item---->
		       <tr>
			     <td colspan="5">						
			        <span class="Date">Thursday December 4, 2003</span><br>
				    <span class="NewsTitle">The Sims 2 Designer Diary</span><br>					
					Learn all about the new neighborhood in The Sims 2 from Lucy Bradshaw and Tim LeTourneau.<br>
					<span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/preview_6084981.html" target="_new" class="LinkGame">Go To GameSpot.com</a>						
				  </td>					      
			   </tr>
			   <tr> 
			     <td colspan="2" align="center" class="dash_game">- - - -</td>
			   </tr>
			   <!----end news item---->
			    <!--- start news item---->
		       <tr>
			     <td colspan="5">						
			        <span class="Date">Thursday December 4, 2003</span><br>
				    <span class="NewsTitle">Interview With SimSational.co.uk</span><br>					
					Chris from SimSational.co.uk took a few moments during The Sims 2 University to speak with us.  What does a successful webmaster do in their spare time? 
					<br>
					<span class="LinkArrows">>></span> <a href="news_interview_simsational.php" class="LinkGame">Read Interview</a>						
				  </td>					      
			   </tr>
			   <tr> 
			     <td colspan="2" align="center" class="dash_game">- - - -</td>
			   </tr>
			   <!----end news item---->
			  <!--- start news item---->
		       <tr>
			     <td colspan="5">						
			        <span class="Date">Thursday December 4, 2003</span><br>
				    <span class="NewsTitle">The Sims 2 University Chat Session</span><br>					
					Want to know what happened at The Sims 2 University? WorldSims will be hosting a Sims 2 University Chat session this Saturday, December 6, 2003 @ 12:00PM PST.<br>
					<span class="LinkArrows">>></span> <a href="http://worldsims.org" target="_new" class="LinkGame">Go To WorldSims.org</a>						
				  </td>					      
			   </tr>
			   <tr> 
			     <td colspan="2" align="center" class="dash_game">- - - -</td>
			   </tr>
			   <!----end news item---->
			  <!--- start news item---->
		       <tr>
			     <td colspan="5">						
			        <span class="Date">Tuesday December 2, 2003</span><br>
				    <span class="NewsTitle">Chat With Will Wright!</span><br>					
					Thanks to those who joined us in chat today! For those of you that couldn't make it, transcripts will be posted on TheSims.com.<br>
					<span class="LinkArrows">>></span> <a href="http://thesims.ea.com/us/">Go To TheSims.com</a>						
				  </td>					      
			   </tr>
			   <tr> 
			     <td colspan="2" align="center" class="dash_game">- - - -</td>
			   </tr>
			   <!----end news item---->			  
				<!--- start news item---->
			       <tr>
				     <td colspan="5">						
				        <span class="Date">Thursday November 27, 2003</span><br>
					    <span class="NewsTitle">Happy Thanksgiving!</span><br>					
						We have sent out a special Thanksgiving treat to all of our fans.<br>
						<span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/screens.html?page=31" target="_new" class="LinkGame">Get Your Thanksgiving Treat</a>						
					  </td>					      
				   </tr>
				   <tr> 
				     <td colspan="2" align="center" class="dash_game">- - - -</td>
				   </tr>
				<!----end news item---->
				<!--- start news item---->
			       <tr>
				     <td colspan="5">						
				        <span class="Date">Thursday November 27, 2003</span><br>
					    <span class="NewsTitle">Interview With KillerSims.com</span><br>					
						Jerry from KillerSims.com took a few moments during The Sims 2 University to speak with us.  What does a successful webmaster do in their spare time? 
						<br>
						<span class="LinkArrows">>></span> <a href="news_interview_killersims.php" class="LinkGame">Read Interview</a>						
					  </td>					      
				   </tr>
				   <tr> 
				     <td colspan="2" align="center" class="dash_game">- - - -</td>
				   </tr>
			   <!----end news item---->
			   <!--- start news item---->
			       <tr>
				     <td colspan="5">						
				        <span class="Date">Thursday November 27, 2003</span><br>
					    <span class="NewsTitle">Do You Play The PC Version Of The Sims And Like To Give Your Opinion? </span><br>					
						We will be conducting consumer research on the evenings of Monday, December 8, and Tuesday, December 9, in Los Angeles, California.<br> 
						<br>If you are a female between the ages of 15-24 year old  or a male between the ages of 18 and 34, own The Sims on PC, and are interested in participating, we invite you to come to our facility for a three-hour group to talk about your experiences with The Sims.<br>
						<span class="LinkArrows">>></span> <a href="news_money2.php" class="LinkGame">Sign Me Up!</a>						
					  </td>					      
				   </tr>
				   <tr> 
				     <td colspan="2" align="center" class="dash_game">- - - -</td>
				   </tr>
			   <!----end news item---->
			   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 20, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 University Review</span><br>					
							12 of the top fan sites were invited to EA to attend The Sims 2 University where they were treated to a day with The Sims 2 production team.  Find out what they learned about!
							<br>
							<span class="LinkArrows">>></span> <a href="news_sims2u.php" class="LinkGame">Enter The Sims 2 University.</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
			   <!----end news item---->
			   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 20, 2003</span><br>
						    <span class="NewsTitle">First Kiss Movie</span><br>					
							We have a new movie this week featuring twin teen sisters and their mutual quest for a first kiss (and memory) with the cute boy from next door. The body language of both sisters is truly amazing and really conveys their different personality types.
							<br>
							<span class="LinkArrows">>></span> <a href="videos_4.php" class="LinkGame">Go To Videos</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 20, 2003</span><br>
						    <span class="NewsTitle">Interview With TheSimsResource.com</span><br>					
							We took a few moments during The Sims 2 University to interview TheSimsResource.com.  Hear what they have to say about The Sims 2, The Sims Community, Expansion Packs and more! 
							<br>
							<span class="LinkArrows">>></span> <a href="news_interview_thesimsresource.php" class="LinkGame">Read Interview</a>						
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->				
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 13, 2003</span><br>
						    <span class="NewsTitle">New Screenshots Of Beds and Couches</span><br>
							2 new screenshots of beds and couches have been added to the Screenshots page.<br>
							<span class="LinkArrows">>></span> <a href="screens.php" lass="LinkGame">Go To Screenshots</a>							
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 13, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Minimun System Specs Announced</span><br>
							Will your system run The Sims 2?  Check and see in the About section.<br>
							<span class="LinkArrows">>></span> <a href="about_system_specs.php" lass="LinkGame">Go To Minimum System Specs</a>							
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 6, 2003</span><br>
						    <span class="NewsTitle">Announcing The Sims 2 Newsletter</span><br>
							Get the latest on The Sims 2 development with the newsletter.<br>
							<span class="LinkArrows">>></span> <a onclick="window.open('http://preferences.fun.ea.com/ea/mf_TheSims2.asp', 'TheSims2Newsletter', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=yes,copyhistory=yes,width=450,height=540'); return(false)" href="http://preferences.fun.ea.com/ea/mf_TheSims2.asp" lass="LinkGame">Get the Sims 2 Newsletter</a>							
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 6, 2003</span><br>
						    <span class="NewsTitle">Do you play the PC version of The Sims? And, are you between the ages of 14 and 34?</span><br>
							Wonderful! Finally, do you want to make some money by talking to us about The Sims on PC?<br>
							<span class="LinkArrows">>></span> <a href="news_money.php" lass="LinkGame">Show Me The Money!</a>							
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 6, 2003</span><br>
						    <span class="NewsTitle">Chat With Luc Barthelet About Bella Goth and Sims 2</span><br>
							A whopping 500 people were in attendance to hear what Luc had to say about Bella Goth and what the characters of Sims2 are like. For those of you that couldn't make it, the transcripts are available in the Chat area.<br>
							<a href="chat_11_6_03.php" lass="LinkGame">Go To Chat Transcripts</a>
							
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 6, 2003</span><br>
						    <span class="NewsTitle">Vote, and Be Counted</span><br>
							EGM is teaming up with MTV for a new show and you can vote for The Sims in MTV's Ultimate Video Game Countdown!<br>
							<span class="LinkArrows">>></span> <a href="http://www.egmmag.com/article2/0,4364,1372785,00.asp" class="LinkGame" target="_new">Go To EGM.com</a>
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 6, 2003</span><br>
						    <span class="NewsTitle">Baby Pics Added To The Screenshots Area!</span><br>
							2 new screenshots highlighting toddlers and pregnancy have been added to the Screenshots area.<br>
							<span class="LinkArrows">>></span> <a href="screens.php" class="LinkGame">I want to see the baby pics!</a>
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday November 6, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 FAQ Posted</span><br>
							How much will The Sims 2 cost?  How long will each lifespan be? Will players be able to create content for Sims 2?  Find the answers to all your questions in The Sims 2 FAQ!  We will be answering more questions each week so check back next Simday to see what we answer next!<br>
							<span class="LinkArrows">>></span> <a href="about_faq.php" class="LinkGame">Go To The Sims 2 FAQ</a>
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->					   
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday October 30, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Sneak Preview CD</span><br>
							Makin' Magic ships with a special 'Sneak Preview of The Sims 2' CD. The CD includes interviews with Will Wright, Luc Barthelet, and Lucy Bradshaw and more!  You can see a clip from it in the videos area!<br>
							<span class="LinkArrows">>></span> <a href="videos_3.php" class="LinkGame">Go To Videos</a> 
						  </td>					      
					   </tr>
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end news item---->	
					   					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday October 30, 2003</span><br>
						    <span class="NewsTitle">New Teen Party Filmstrip!</span><br>
							Check out the new Teen Party filmstrip.  See what happens when you have your first kiss!<br>
							<span class="LinkArrows">>></span> <a href="filmstrips.php" class="LinkGame">Go To Filmstrips</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					  <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->		
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Tuesday October 21, 2003</span><br>
						    <span class="NewsTitle">This Just In: The Sims 2 Site Welcomes Onrush of Fans</span><br>
							Eager, impatient fans awaiting the release of The Sims 2 now have a new option in the ongoing battle to kill the time between now and the release of the hotly anticipated The Sims 2 PC game – The Sims 2 Web Site!  The entire The Sims 2 Team would like to take a moment out of our busy, busy schedules to invite you to explore the site and all that it has to offer. Welcome! Sit and stay a while!
						  </td>					      
					   </tr>
					   <!--- end news item---->
					  <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->		
					  <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday October 9, 2003</span><br>
						    <span class="NewsTitle">Chat With Luc Barthelet About Sexy Sims and ?!?</span><br>
						    A BIG Thank You to the 350+ users that showed up to chat with Luc! For those who couldn't make it we have posted the transcripts for you.<br>
						    <span class="LinkArrows">>></span> <a href="chat_10_9_03.php" class="LinkGame">Read Transcripts</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					  <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->				  
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday September 25, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Designer Diary #3</span><br>
						    GameSpot.com has the third installment of The Sims 2 designer diary. Lucy Bradshaw and Charles London discuss emotions in The Sims 2.<br>
						    <span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/preview_6075605.html" class="LinkGame" target="_new">Go To GameSpot.com</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					  <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday September 18, 2003</span><br>
						    <span class="NewsTitle">Yahoo Previews The Sims 2</span><br>
						    "We have seen The Sims 2, and it rocks."<br>
						    <span class="LinkArrows">>></span> <a href="http://gamesource.yahoo.com/feature?fid=0" class="LinkGame" target="_new">Go To Yahoo.com</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					  <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday September 17, 2003</span><br>
						    <span class="NewsTitle">Chat With Luc Barthelet About Web Hosting For Fan Sites</span><br>
						    Thank you to everyone that showed up at our chat with Luc. Transcripts are now available for those of you that were unable to make it.<br>
						    <span class="LinkArrows">>></span> <a href="chat_9_13_03.php" class="LinkGame">Read Transcripts</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					  <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->	
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday September 11, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Trailer</span><br>
						    Have you seen The Sims 2 trailer? Now you can see it at Yahoo.com!<br>
						    <span class="LinkArrows">>></span> <a href="http://gamesource.yahoo.com/feature?fid=41" class="LinkGame" target="_new">Enter The Sims 2 Theater</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					  <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday August 21, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Designer Diary #2 with Charles London</span><br>
						    Gamespot gets up close and personal with The Sims 2 Creative Director, Charles London.<br>
						    <span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/preview_6073607.html" class="LinkGame" target="_new">Go To GameSpot.com</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					  <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday August 14, 2003</span><br>
						    <span class="NewsTitle">The Sims 2: Exclusive Interview</span><br>
						    ComputerAndVideoGames.com interviews The Sims 2 Associate Producer, Destry Davison.<br>
						    <span class="LinkArrows">>></span> <a href="http://www.computerandvideogames.com/news/news_story.php?id=94930" class="LinkGame" target="_new">Go To ComputerAndVideoGames.com</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					   <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday August 14, 2003</span><br>
						    <span class="NewsTitle">GameSpot Looks at The Sims 2</span><br>
						    "We also saw that The Sims 2 will feature at least one bizarre-looking face type: that of a green-skinned, bug-eyed alien."<br>
						    <span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/preview_6071381.html" class="LinkGame" target="_new">Go To GameSpot.com</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					   <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday July 24, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Designer Diary</span><br>
						    Tim LeTourneau, Senior Producer for The Sims 2 spills the beans about creating the sequal to the number one game of all time.<br>
						    <span class="LinkArrows">>></span> <a href="http://www.gamespot.com/pc/strategy/thesims2/preview_6071900.html" class="LinkGame" target="_new">Go To GameSpot.com</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					   <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday, June 12, 2003</span><br>
						    <span class="NewsTitle">GameGal Previews The Sims 2</span><br>
						    "After a quick look behind closed doors at E3, the answer comes as a resounding “oh yeah!”"<br>
						    <span class="LinkArrows">>></span> <a href="http://www.gamegal.com/sims2-pc-1/index.htm" class="LinkGame" target="_new">Go To GameGal.com</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					   <!----dashes---->
					   <tr> 
					     <td colspan="2" align="center" class="dash_game">- - - -</td>
					   </tr>
					   <!----end dashes---->
					   <!--- start news item---->
				       <tr>
					     <td colspan="5">						
					        <span class="Date">Thursday, May 8, 2003</span><br>
						    <span class="NewsTitle">The Sims 2 Now In Development!</span><br>
						    We're excited to announce that development is underway on The Sims 2, a game that will truly take you and your Sims into the next generation.<br>
						    <span class="LinkArrows">>></span> <a href="sims2_announcement.php" class="LinkGame">Read More...</a> 
						  </td>					      
					   </tr>
					   <!--- end news item---->
					 </table>
				   </td>
				   <td width="50"><img src="/images/pixel.gif" width="50" border="0"></td>
			     </tr>
			   </table>
			 <!----end news area---->			 
	         </td>
		    </tr>
		  </table>
	         <!-----end content area---->
		   
          </td>
	      <td width="66" align="left" valign="top" bgcolor="4052B6" background="images/background_right_tile.gif"><img src="images/background_top_right.gif" width="66" height="222" hspace="0" vspace="0" border="0"></td>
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
