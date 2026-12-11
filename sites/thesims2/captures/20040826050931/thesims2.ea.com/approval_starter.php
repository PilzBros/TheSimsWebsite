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
		
		whichButton="showcase";
		
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
//-->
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
<!-----begin content area------>
		    <table border="0" cellpadding="0" cellspacing="0" width="100%">
			  <!----item---->
			  <tr> 
			    <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>				
				<td width="681" valign="top" align="left">                
				      <p align="center"><strong>EA TOOLS END USER LICENSE</strong></p>
				      <p>Electronic Arts Inc, and its subsidiaries, affiliates and licensors (collectively, 
				        &quot;EA&quot;) grants you a non- transferable non-exclusive license to 
				        download and/or install and use one copy of the software tool (&quot;Tool&quot;) 
				        and/or materials (&quot;Materials&quot;) (collectively the &quot;Tools 
				        &amp; Materials&quot;) solely for your personal noncommercial use in connection 
				        with EA's products, in accordance with the terms below.</p>
				      <p>EA owns all of the rights, title and interest in the Tools &amp; Materials. 
				        You may not alter any of EA's trademarks or logos, or alter or remove 
				        any of EA's trademark or copyright notices included in or with the Tools 
				        &amp; Materials or EA's products. Your right to use Tools &amp; Materials 
				        is limited to the license grant above, and you may not otherwise copy, 
				        display, distribute, perform, publish, modify, create works from, or use 
				        any of the Tools &amp; Materials. Without limiting the preceding sentence, 
				        you may not modify, reverse engineer, disassemble, license, transfer, 
				        distribute, create works from, or sell the Tool, or use the Tools &amp; 
				        Materials to further any commercial or unlawful purpose. Without limiting 
				        the foregoing, you may not use the Tools &amp; Materials to promote another 
				        product or business, or on any site that operates or promotes a server 
				        emulator.</p>
				      <p>You may include materials created with the Tools &amp; Materials on your 
				        personal noncommercial website for the noncommercial benefit of the fan 
				        community for EA's products, provided this is beneficial to the product(s) 
				        in EA's judgment, and provided that if you do so, you must also post the 
				        following notice on your site on the same web page(s) where those materials 
				        are located: &quot;This site is not endorsed by or affiliated with Electronic 
				        Arts, or its licensors. Trademarks are the property of their respective 
				        owners. Game content and materials copyright Electronic Arts Inc. and 
				        its licensors. All Rights Reserved.&quot; You will not represent that 
				        your site is endorsed or approved by or affiliated with EA or our licensors 
				        or that any other content on your site is endorsed or approved by or affiliated 
				        with EA or our licensors.</p>
				      <p>THESE TOOLS &amp; MATERIALS ARE PROVIDED &quot;AS IS&quot; WITHOUT ANY 
				        WARRANTIES OF ANY KIND, EXPRESS OR IMPLIED. EA SPECIFICALLY DISCLAIMS 
				        ANY WARRANTIES OF FITNESS FOR A PARTICULAR PURPOSE, MERCHANTABILITY AND 
				        NONINFRINGEMENT.</p>
				      <p>ANY USE YOU CHOOSE TO MAKE OF THESE TOOLS &amp; MATERIALS IS UNDERTAKEN 
				        BY YOU ENTIRELY AT YOUR OWN RISK. EA DOES NOT WARRANT THAT THESE TOOLS 
				        &amp; MATERIALS WILL NOT CAUSE DAMAGE TO YOUR COMPUTER SYSTEM, NETWORK, 
				        SOFTWARE OR OTHER TECHNOLOGY.</p>
				      <p>EA WILL NOT PROVIDE SUPPORT FOR THESE TOOLS &amp; MATERIALS. PLEASE DO 
				        NOT CALL OR SEND EMAIL TO EA CUSTOMER SUPPORT REGARDING THESE TOOLS &amp; 
				        MATERIALS, AS EA WILL NOT BE ABLE TO ANSWER THESE INQUIRIES.</p>
				      <p>IN NO EVENT SHALL EA BE LIABLE FOR ANY DIRECT, CONSEQUENTIAL, INCIDENTAL, 
				        SPECIAL, PUNITIVE OR OTHER DAMAGES WHATSOEVER, ARISING OUT OF OR RELATED 
				        TO THIS LICENSE EVEN IF EA HAS BEEN ADVISED OF THE POSSIBILITY OF SUCH 
				        DAMAGES.</p>
				      <p>EA RESERVES THE RIGHT TO DISCONTINUE THE AVAILABILITY OF THESE TOOLS 
				        &amp; MATERIALS, OR MODIFY THEM, AT ANY TIME, WITHOUT OBLIGATION TO ANYONE.</p>
				      <p>At EA's request, you agree to defend, indemnify and hold harmless EA 
				        from all liabilities, claims and expenses, including attorneys' fees, 
				        arising from any breach of this License by you and/or your use or misuse 
				        of the Tools &amp; Materials.</p>
				      <p>EA may make the Tools &amp; Materials available at its site(s) located 
				        in the United States and/or Canada and/or the European Union. You are 
				        solely responsible for knowing and complying with all federal, state, 
				        and local laws that may apply to your use of Tools &amp; Materials in 
				        your own locale. By downloading any Tools &amp; Materials, you warrant 
				        that you are not located in any country, or exporting the Tools &amp; 
				        Materials to any person or place, to which the United States and/or Canada 
				        and/or European Union or its member countries has embargoed goods.</p>
				      <p>EA may revoke or terminate this license at any time, for any reason or 
				        no reason, in its sole discretion. Upon termination, you must destroy 
				        or return to EA all Tools &amp; Materials. This License is governed by 
				        United States Copyright and California law (without regard to conflicts 
				        of law), and is the entire agreement between EA and you regarding the 
				        Tools &amp; Materials.</p>
				      <p>Please click &quot;Accept&quot; if you agree to the above terms, or &quot;Decline&quot; 
				        to discontinue. If you decline, you may not use the Tools &amp; Materials</p>
				    
                  <p align="center"><a href="bodyshop/TS2BodyShopStarter.zip" class="LinkGame">Agree</a> - <a href="bodyshop.php" class="LinkGame">Decline</a><br>
                    <br>
                    <a href="bodyshop.php">Return to The Sims 2 Body Shop Page</a></p>		 
				</td>
			    <td width="70"><img src="/images/pixel.gif" width="70" border="0"></td>
			  </tr>
			  <!----spacer---->
			  <tr> 
			    <td colspan="3" align="center" class="Legal"><img src="/images/pixel.gif" width="1" height="38" border="0">
				<table width="400" align="center">
				  <tr>
				    <td class="Legal" align="center">				
					<strong>Creating Fan Sites</strong><br> 
					We love it when fans create personal websites devoted to The Sims 2, but any and all use of our assets is strictly subject to the terms of our Fan Site and End User Tool License, without exception.
					</td>
				  </tr>
				</table>
				</td>
			  </tr>			  
			  <!----end dashes---->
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
