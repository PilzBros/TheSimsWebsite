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
	
<SCRIPT LANGUAGE="JavaScript" src="menu.js"></script>
<SCRIPT LANGUAGE="JavaScript">
		whichButton="showcase";
</script>
</head>
<body bgcolor="003062" onload="stickyButtonHandler('showcase')">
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
                <td align="center" valign="top" width="111"><img src="/images/showcase/bodyshop_header.gif" vspace="0" hspace="0" border="0"></td>
                <td width="10"><img src="/images/pixel.gif" width="10" border="0"></td>
                <td align="center"><br>
                  <img src="/images/icon_link.gif"><strong>Welcome to The Sims&trade; 2 Body <br>
				  Shop Help Page</strong></td>
                <td width="10"><img src="/images/pixel.gif" width="70" border="0"></td>
              </tr>
			  </table>
<!--- End News Title Area ---->		  
			  <table>
              <tr> 
                <td colspan="5"> 
                  <!----start news area---->
                  <table>                    
                    <tr> 
                      <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
                      <td> 
					    <table>
						<!--- start FAQ item---->
                          <tr> 
                            <td colspan="5"> <p><strong>Q - I get a crash on startup; I can’t see any Sims in the preview area; my Sims and thumbnails are red; I can not start Body Shop ...</strong><br>
                                <br>
                                <strong>A -</strong> The most likely reason for any of these problems is that your graphics card is below the minimum spec for The Sims 2 Body Shop (a 32 MB Direct3D capable video card with DirectX 
                                9.0b compatible driver capable of T&amp;L (<a href="http://www.nvidia.com/page/t" target="_blank">Transfer &amp; Lighting</a>).
								<br><br>There are some steps, however, that you can try to run the tool.
                              <br><br>Try each numbered step, and if that doesn’t work, move on to the next:
							  <ol>
                                <li>Identify your graphics card and update the drivers</li>
									<ol type="a">
										<li> In Windows, click START > RUN > enter &quot;dxdiag&quot; in the RUN window and click the &quot;OK&quot; button</li>
										<li>In the DirectX Diagnostic Tool, click the &quot;Display&quot; tab</li>
										<li>In the &quot;Device&quot; box, write down the info displayed next to &quot;Name&quot; (this is your graphics card) and &quot;Manufacturer.&quot;</li>
										<li>Go to the Web site of your graphics card manufacturer</li>
										<li>Look for a section titled &quot;Download Drivers&quot; or &quot;Drivers and Software&quot; or something similar</li>
										<li>Follow the site instructions for downloading and installing new drivers for your graphics card</li>
										<li>Restart The Sims 2 Body Shop</li>
									</ol>
                                <li>Change your Windows Display Settings to 16 bit</li>
									<ol type="a">
										<li>Right-click your computer's desktop and select &quot;Properties&quot;</li>
										<li>Click the &quot;Settings&quot; tab</li>
										<li>Under Color Quality, choose &quot;16 bit&quot;</li>
										<li>Click &quot;OK&quot;</li>
										<li>Restart The Sims 2 Body Shop</li>
									</ol>
                                <li>Run in 800x600 full screen mode</li>
									<ol type="a">
										<li>Find or create a shortcut to TS2BodyShop.exe. The default install location of this file is C:\Program Files\EA GAMES\The Sims 2 Body Shop\CSBin. </li>
										<li>Right-click the shortcut icon and select "Properties" from the context menu.</li>
										<li>Select the "Shortcut" tab. </li>
										<li>In the "Target" text box, you will see the following text (or something similar): "C:\Program Files\EA GAMES\The Sims 2 Body Shop\CSBin\TS2BodyShop.exe"</li>
										<li>After \TS2BodyShop.exe type the following: " -f -r800x600" </li>
										<li>Do not type the quotation marks; note the space before "-f" </li>
										<li>The "Target" text box should look similar to this:</li>
										<br><img src="images/showcase/bodyshop_help_2.gif" hspace="0" vspace="0" border="0">
										<li>Click "OK" </li>
										<li>Double-click the shortcut icon to start The Sims 2 Body Shop </li>
										<li>Note: To switch to another program while The Sims 2 Body Shop is running in full screen mode, hit ALT+TAB on your keyboard. </li>
										<li>Restart The Sims 2 Body Shop</li>
									</ol>
                                <li>Force to software rendering mode</li>
									<ol type="a">
										<li>Find or create a shortcut to TS2BodyShop.exe. The default install location of this file is C:\Program Files\EA GAMES\The Sims 2 Body Shop\CSBin. </li>
										<li>Right-click the shortcut icon and select "Properties" from the context menu. </li>
										<li>Select the "Shortcut" tab. </li>
										<li>In the "Target" text box, you will see the following text (or something similar): "C:\Program Files\EA GAMES\The Sims 2 Body Shop\CSBin\TS2BodyShop.exe" </li>
										<li>After &quot;-800x600&quot; type the following: " -cardconfig:1" </li>
										<li>Do not type the quotation marks; note the space before "-cardconfig"; after the colon is the numeral one (not the letter &quot;l&quot;) </li>
										<li>The "Target" text box should look similar to this:</li>
										<br><img src="images/showcase/bodyshop_help_3.gif" hspace="0" vspace="0" border="0">
										<li>Click "OK"</li>
										<li>Double-click the shortcut icon to start The Sims 2 Body Shop</li>
										<li>Note: To switch to another program while The Sims 2 Body Shop is running in full screen mode, hit ALT+TAB on your keyboard.</li>
										<li>Restart The Sims 2 Body Shop</li>
									</ol>
                              </ol></p>
                              </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end FAQ item---->
                          <!--- start FAQ item---->
                          <tr> 
                            <td colspan="5"> <p><strong>Q - The Starter Content pack doesn't seem to work after I installed it.</strong><br>
                                <br>
                                <strong>A -</strong> This could happen if you attempt to install the .sims2skin file while The Sims 2 Body Shop is running. To make sure that all new content gets installed correctly:  
                              <ol>
                                <li>Make sure The Sims 2 Body Shop is not running</li>
                                <li>Open My Documents</li>
                                <li>Go to the directory named \EA Games\The Sims 2 Body Shop\Downloads</li>
                                <li>Delete the files named: <strong>TS2BodyShopStarter.package</strong> and <strong>starter.package</strong> </li>
								<li>Find the starter pack file you downloaded and double-click the <strong>TS2BodyShopStarter.sims2skin</strong> to reinstall it</li>
								<li>Follow the on-screen instructions</li>
								<li>Re-start The Sims 2 Body Shop </li>
                              </ol></p>
                              </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end FAQ item---->
						  <!--- start FAQ item---->
                          <tr> 
                            <td colspan="5"> <p><strong>Q - When I double-click The Sims 2 Body Shop Installer .exe icon to install it, it doesn't do anything.</strong><br>
                                <br>
                                <strong>A -</strong> There will be a pause while the installer is unpacking itself, this delay could take a while depending on your system. The best thing to do is to be patient and let the program do its' work.</p>
                              </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end FAQ item---->
                          <!--- start FAQ item---->
                          <tr> 
                            <td colspan="5"><strong>Q - Installing the Starter Content back just gives me a blank blue screen or the error message: "Please double click on a custom content package file to install the content."</strong><br>
							 <br>
							 <strong>A -</strong> This is a known-issue that may occur if you installed The Sims 2 Body Shop to a directory path that doesn't contain any spaces.<br>
							  <br>
							  <ol>
							  <li>Make sure The Sims 2 Body Shop is not running</li>
							  <li>Go to the directory where you installed the program </li>
							  <li>Open the folder named \CSBin </li>
							  <li>Move <strong>TS2BodyShopStarter.sims2skin</strong> into this folder</li>
							  <li>Double-click the <strong>TS2BodyShopStarter.sims2skin</strong> to install it </li>
							  <li>Follow the on-screen instructions</li>
							  <li>Re-start The Sims 2 Body Shop </li>
							  </ol>
							 </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end FAQ item---->
                          <!--- start FAQ item---->
                          <tr> 
                            <td colspan="5"><strong>Q - After naming a Project to Export, clicking the &quot;Accept Project Name&quot; button does nothing.</strong></td>
                          </tr>
                          <tr> 
                            <td colspan="5"><div align="center"><img src="images/showcase/bodyshop_help_1.gif" width="400" height="170" hspace="0" vspace="0" border="0"></div></td>
                          </tr>
                          <tr> 
                            <td colspan="5"> <p> <strong><br>
                                A -</strong> This can happen in rare situations when the &quot;Projects&quot; directory contains subdirectories that are all empty. To fix this case: </p>
                              <ol>
                                <li>Exit The Sims 2 Body Shop</li>
                                <li>Go to your My Documents directory</li>
                                <li>Open the directory named \My Documents\EA 
                                  Games\The Sims 2 Body Shop\Projects</li>
                                <li>Delete all directories within \Projects 
                                  that are empty (no files inside)</li>
                                <li>Re-start The Sims 2 Body Shop</li>
                              </ol></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end FAQ item---->
                          <!--- start FAQ item---->
                          <tr> 
                            <td colspan="5"> <p><strong>Q - Performance is very 
                                slow when rotating Sims, changing age/gender/body 
                                type, clicking on thumbnails &#8230; </strong><br>
                                <br>
                                <strong>A -</strong> This is most likely to happen 
                                if the video card in your computer is below the 
                                minimum specification for The Sims 2 Body Shop 
                                -- a 32 MB Direct3D capable video card with DirectX 
                                9.0b compatible driver capable of T&amp;L (<a href="http://www.nvidia.com/page/t" target="_blank">Transfer &amp; Lighting</a>).</p>
                              <p>To improve performance, see &quot;<a href="#tips">Tips for improving performance</a>,&quot; below.<br>
                                <br>
                                <br>
                              </p></td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- 
                              - - -</td>
                          </tr>
                          <!----end FAQ item---->
                          <!--- start FAQ item---->
                          <tr> 
                            <td colspan="5"><strong>Q - The mouse cursor moves 
                              very slow on some Windows<br>
                              2000 systems &#8230;</strong><br> <br> <strong>A 
                              -</strong> This appears to occur on Nvidia Quadro-based video cards running on the Windows 2000 operating 
                              system. <br> <br>
                              To improve performance, see &quot;<a href="#tips">Tips for improving performance</a>,&quot; below.<br> <br> </td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end FAQ item---->
                          <!--- start FAQ item---->
                          <tr> 
                            <td colspan="5"><strong>Q - Textures (skin, clothing, makeup, etc) becomes very blurry &#8230;</strong><br>
							  <br>
							  <br>
							  <strong>A -</strong> This can occur on video cards that have lower memory, especially if your computer is running at a high desktop resolution. 
                              <br>
							  <br>
                              To improve performance, see &quot;<a href="#tips">Tips for improving performance</a>,&quot; below.<br>
							  <br>
							</td>
                          </tr>
                          <tr> 
                            <td colspan="2" align="center" class="dash_game">- - - -</td>
                          </tr>
                          <!----end FAQ item---->
                          <!--- start FAQ item---->                          
						  <tr> 
                            <td colspan="5"><a name="tips"><strong>TIPS FOR IMPROVING PERFORMANCE</strong><br>
                              These tips can be helpful for addressing any of the issues listed above:<br><br>
							  <br>
							  <ol>
							    <li>Update the drivers of your video card. These can usually be found on the Web site of your video card's hardware manufacturer.</li>
							    <li>Run The Sims 2 Body Shop in full screen and at 800x600 resolution. To do this:</li>
							      <ol type="a">
							        <li>Exit The Sims 2 Body Shop</li>
							        <li>Find or create a shortcut to TS2BodyShop.exe. The default install location of this file is C:\Program Files\EA GAMES\The Sims 2 Body Shop\CSBin.</li>
							        <li>Right-click the shortcut icon and select &quot;Properties&quot; from the context menu.</li>
							  	    <li>Right-click the shortcut icon and select &quot;Properties&quot; from the context menu.</li>
							  	    <li>Select the &quot;Shortcut&quot; tab.</li>
							  	    <li>In the &quot;Target&quot; text box, you will see the following text (or something similar): &quot;C:\Program Files\EA GAMES\The Sims 2 Body Shop\CSBin\TS2BodyShop.exe&quot;</li>
							  	    <li>After \TS2BodyShop.exe type the following: &quot; -f -r800x600&quot;</li>
							  	    <li>Do not type the quotation marks; note the space before &quot;-f&quot;</li>
							  	    <li>The &quot;Target&quot; text box should look similar to this:</li><br>
									<img src="images/showcase/bodyshop_help_2.gif" width="367" height="468" vspace="10">
									<li>Click &quot;OK&quot;</li>
									<li>Double-click the shortcut icon to start The Sims 2 Body Shop</li>
									<li>Note: To switch to another program while The Sims 2 Body Shop is running in full screen mode, hit ALT+TAB on your keyboard.</li>
							    </ol>							  
							  </ol>
 							</td>
                          </tr> 
						  <tr> 
                            <td colspan="5"><strong>Q - Why do my uploaded Sims appear with smaller thumbnails and large black areas to the bottom and right?&#8230;</strong><br>
							  <br>
							  <br>
							  <strong>A -</strong> This problem may appear if your graphics card is not supported by The Sims 2 Body Shop, and therefore the tool is running in software-rendering mode. While everything will render correctly, you may notice that the tool is slow to rotate the Sim and load new screens. Upgrading your graphics card will improve performance and should fix the small thumbnail issue. The graphics card minimum system requirements are: 32 MB Direct3D capable video card with DirectX 9.0b compatible driver capable of T&L. 
							</td>
                          </tr>                         
                          <!----end FAQ item---->
                          <!--- start FAQ item---->
                          <!----end FAQ item---->
                        </table>
				      </td>
                    <td width="50"><img src="/images/pixel.gif" width="50" border="0"></td>
                  </tr>
                </table>
<!----end news area---->
              </td>
            </tr>
          </table> 
<!-----end content framing table----->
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
