		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>TheSims2.com - Community - Interview World Sims</title>
							<link href="http://thesims2.ea.com/stylesheets/main.css" rel="stylesheet" type="text/css">
									<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="P3P" content="CP='NOI NID CUR OUR STP'">
		<link rel="SHORTCUT ICON" href="/favicon.ico" type="image/ico">
		
				</head>
		<body bgcolor="#003062">
		
		<div style='position:absolute; visibility:hidden;'><!-- SiteCatalyst code version: H.2.
		Copyright 1997-2005 Omniture, Inc. More info available at
		http://www.omniture.com -->
		<script language='JavaScript' src='/jscript/s_code.js'></script>
		<script language='JavaScript'><!--
		/* You may give each page an identifying name, server, and channel on
		the next lines. */
		var s_pageName='/community/interview_worldsims.php';
		s.pageName='/community/interview_worldsims.php';
		var s_pageURL='http://thesims2.ea.com/community/interview_worldsims.php';
		s.pageURL='http://thesims2.ea.com/community/interview_worldsims.php';
		s.server='';
		s.channel='Community';
		s.pageType='Community';
		s.prop1='Logged Out';
		s.prop2='';
		s.prop3='';
		s.prop4='';
		s.prop5='';
		/* E-commerce Variables */
		s.campaign='';
		s.state='';
		s.zip='';
		s.events='';
		s.products='';
		s.purchaseID='';
		s.eVar1='';
		s.eVar2='';
		s.eVar3='';
		s.eVar4='';
		s.eVar5=''; //-->
		/************* DO NOT ALTER ANYTHING BELOW THIS LINE ! **************/
		var s_code=s.t();if(s_code)document.write(s_code)//--></script>
		<script language='JavaScript' type='text/javascript'><!--
		if(navigator.appVersion.indexOf('MSIE')>=0)document.write(unescape('%3C')+'\!-'+'-')
		//--></script><!--/DO NOT REMOVE/-->
		<!-- End SiteCatalyst code version: H.2. --></div>				<div id="puck" style="position:absolute; width:149px; height:149px; left: 20px; top: 41px; z-index:2;">
				<a href="http://thesims2.ea.com/index.php"><img src="http://thesims2.ea.com/images/logo_puck_small.gif" alt="" width="149" height="149" border="0"></a>
				</div>
							
			<!----table width not to exceed 983 pixels----->
							<!-- flash nav -->
				<div style="position: absolute; left: 132; top: 25; z-index: 0">
				
	<OBJECT classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=6,0,0,0" WIDTH="855" HEIGHT="80" id="nav_bar" ALIGN="" cache="" >
	 <PARAM NAME=movie VALUE="http://thesims2.ea.com/nav/nav_bar.swf"> 
	 <PARAM NAME=quality VALUE="">
	 <PARAM NAME=bgcolor VALUE="003062">
	 <PARAM name=FlashVars VALUE="NAV_PATH=http://thesims2.ea.com/nav&fix=1">
	 <PARAM name=WMode VALUE="opaque">
	 <PARAM name=menu VALUE="false">
	 <PARAM name=quality VALUE="">
	 <EMBED src="http://thesims2.ea.com/nav/nav_bar.swf"  
	 		quality="" 
			bgcolor="003062"  
			WIDTH="855" 
			HEIGHT="80" 
			NAME="http://thesims2.ea.com/nav/nav_bar.swf" 
			ALIGN="" 
			TYPE="application/x-shockwave-flash" 
			PLUGINSPAGE=http://www.macromedia.com/go/getflashplayer 
			wmode="opaque" 
			menu="false" 
			quality="" 
			FlashVars="NAV_PATH=http://thesims2.ea.com/nav&fix=1" 
			cache=>
	  </EMBED>
	</OBJECT>
					</div>
							
			<script language=javascript>
				if (navigator.userAgent.indexOf("Mozilla/5") != -1)  document.write("<div style=\"padding:1; height:5\"></div>");
			</script>
			<!-- start IE 7 Flash Fix -->	
			<script type="text/javascript" src="/jscript/fixit.js"></script>
			<!-- end IE 7 Flash Fix -->
<!-- 			<!-- Snow script --
			<script language=javascript>
			// CREDITS:
			// Snowmaker Copyright (c) 2003 Peter Gehrig. All rights reserved.
			// Distributed by http://www.hypergurl.com
			// Permission given to use the script provided that this notice remains as is.
			
			// Set the number of snowflakes (more than 30 - 40 not recommended)
			var snowmax=35
			
			// Set the colors for the snow. Add as many colors as you like
			var snowcolor=new Array("#aaaacc","#ddddFF","#ccccDD")
			
			// Set the fonts, that create the snowflakes. Add as many fonts as you like
			var snowtype=new Array("Arial Black","Arial Narrow","Times","Comic Sans MS")
			
			// Set the letter that creates your snowflake (recommended:*)
			var snowletter="*"
			
			// Set the speed of sinking (recommended values range from 0.3 to 2)
			var sinkspeed=0.6
			
			// Set the maximal-size of your snowflaxes
			var snowmaxsize=22
			
			// Set the minimal-size of your snowflaxes
			var snowminsize=8
			
			// Set the snowing-zone
			// Set 1 for all-over-snowing, set 2 for left-side-snowing 
			// Set 3 for center-snowing, set 4 for right-side-snowing
			var snowingzone=1
			
			///////////////////////////////////////////////////////////////////////////
			// CONFIGURATION ENDS HERE
			///////////////////////////////////////////////////////////////////////////
			
			
			// Do not edit below this line
			var snow=new Array()
			var marginbottom
			var marginright
			var timer
			var i_snow=0
			var x_mv=new Array();
			var crds=new Array();
			var lftrght=new Array();
			var browserinfos=navigator.userAgent 
			var ie5=document.all&&document.getElementById&&!browserinfos.match(/Opera/)
			var ns6=document.getElementById&&!document.all
			var opera=browserinfos.match(/Opera/)  
			var browserok=ie5||ns6||opera
			
			function randommaker(range) {		
				rand=Math.floor(range*Math.random())
			    return rand
			}
			
			function initsnow() {
				if (ie5 || opera) {
					marginbottom = document.body.clientHeight
					marginright = document.body.clientWidth
				}
				else if (ns6) {
					marginbottom = window.innerHeight
					marginright = window.innerWidth
				}
				var snowsizerange=snowmaxsize-snowminsize
				for (i=0;i<=snowmax;i++) {
					crds[i] = 0;                      
			    	lftrght[i] = Math.random()*15;         
			    	x_mv[i] = 0.03 + Math.random()/10;
					snow[i]=document.getElementById("s"+i)
					snow[i].style.fontFamily=snowtype[randommaker(snowtype.length)]
					snow[i].size=randommaker(snowsizerange)+snowminsize
					snow[i].style.fontSize=snow[i].size
					snow[i].style.color=snowcolor[randommaker(snowcolor.length)]
					snow[i].sink=sinkspeed*snow[i].size/5
					if (snowingzone==1) {snow[i].posx=randommaker(marginright-snow[i].size)}
					if (snowingzone==2) {snow[i].posx=randommaker(marginright/2-snow[i].size)}
					if (snowingzone==3) {snow[i].posx=randommaker(marginright/2-snow[i].size)+marginright/4}
					if (snowingzone==4) {snow[i].posx=randommaker(marginright/2-snow[i].size)+marginright/2}
					snow[i].posy=randommaker(6*marginbottom-marginbottom-6*snow[i].size)
					snow[i].style.left=snow[i].posx
					snow[i].style.top=snow[i].posy
				}
				movesnow()
			}
			
			function movesnow() {
				for (i=0;i<=snowmax;i++) {
					crds[i] += x_mv[i];
					snow[i].posy+=snow[i].sink
					snow[i].style.left=snow[i].posx+lftrght[i]*Math.sin(crds[i]);
					snow[i].style.top=snow[i].posy
					
					if (snow[i].posy>=marginbottom-6*snow[i].size || parseInt(snow[i].style.left)>(marginright-3*lftrght[i])){
						if (snowingzone==1) {snow[i].posx=randommaker(marginright-snow[i].size)}
						if (snowingzone==2) {snow[i].posx=randommaker(marginright/2-snow[i].size)}
						if (snowingzone==3) {snow[i].posx=randommaker(marginright/2-snow[i].size)+marginright/4}
						if (snowingzone==4) {snow[i].posx=randommaker(marginright/2-snow[i].size)+marginright/2}
						snow[i].posy=0
					}
				}
				var timer=setTimeout("movesnow()",50)
			}
			
			for (i=0;i<=snowmax;i++) {
				document.write("<span id='s"+i+"' style='position:absolute;top:-"+snowmaxsize+"'>"+snowletter+"</span>")
			}
			if (browserok) {
				window.onload=initsnow
			}
			</script> -->
			
			<table width="983" border="0" cellspacing="0" cellpadding="0">
				<tr valign="top">
					<td width="19"></td>
					<td width="964" align="right" height="91" valign="bottom">
								</td>
				</tr>
				<tr>
					<td></td>
					<td>
									<table width="948" border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td width="17"></td>
								<td width="183" valign="top">
									<table width="183" border="0" cellspacing="0" cellpadding="0">
										<tr>
											<td width="183" height="92" background="http://thesims2.ea.com/images/toolbar_top.gif">
												<table width="183" border="0" cellspacing="0" cellpadding="0">
													<tr>
														<td height="11" colspan="2"><img src="http://thesims2.ea.com/images/pixel.gif" height="11"></td>
													</tr>
													<tr>
														<td><img src="http://thesims2.ea.com/images/pixel.gif" width="115" height="10"></td>
														<td>
															<img src=http://thesims2.ea.com/images/logout_face_temp.gif>														</td>
													</tr>
																		<tr>
														<td colspan="2" height="30">
															<div style="padding-left: 115px;"><b class="link">::</b> <a href="http://thesims2.ea.com/community/interview_worldsims.php?loginForm=true" class="SmallWhite">Log in</a></div>
															<div style="padding-left: 102px;"><b class="link">::</b> <a href="http://register.ea.com/" target="_blank" class="SmallWhite">Register</a></div>
														</td>
													</tr>
																			</table>
											</td>
										</tr>
										<tr>
											<td valign="top" background="http://thesims2.ea.com/images/toolbar_bg.gif">
												<a href="/about/ep5_index.php"><img src="/images/about/ep5/advert_seasons_instores.gif" border=0 width=183 height=150 alt="The Sims 2 Pets"></a>																							</td>
										</tr>
										<tr>
											<td background="http://thesims2.ea.com/images/toolbar_bg.gif" style="padding-top: 10px" align="center"><script language="JavaScript1.1" src="http://ad.doubleclick.net/adj/sims2/community-chat;dcopt=ist;ag=;tile=1;sz=160x600;ord=754305168"></script><noscript><a href="http://ad.doubleclick.net/jump/sims2/community-chat;dcopt=ist;ag=;tile=1;sz=160x600;ord=754305168" target="ad" class="skyscraper"><img src="http://ad.doubleclick.net/ad/sims2/community-chat;dcopt=ist;ag=;tile=1;sz=160x600;ord=754305168" width="160" height="600" alt="Click Here!"></a></noscript></td>
										</tr>
										<tr>
											<td><a href="http://thesims2.ea.com/pets/pets_surprise.php" onClick="window.open('http://thesims2.ea.com/pets/pets_surprise.php', 'pets_surprise', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=730,height=860,top=10,left=10'); return(false)" target="_blank"><img src="http://thesims2.ea.com/images/toolbar_bottom.gif" border="0" width="183" height="97"></a></td>
										</tr>
									</table>
								</td>
								<td width="748" valign="top">
									<table width="748"  border="0" cellspacing="0" cellpadding="0">
										<tr>
																<td><img src="/images/header_community.jpg" alt="TheSims2.com - Community - Interview World Sims" width="748" height="102" hspace="0" vspace="0" border="0"></td>
										</tr>
										<tr>
											<td align="center" background="http://thesims2.ea.com/images/content_bg.gif"><img src="http://thesims2.ea.com/images/pixel.gif" width="1" height="10"></td>
																</tr>
										<tr>
											<td align="center" height="433px" valign="top" background="http://thesims2.ea.com/images/content_bg.gif">
					
<table width="685" border="0" cellspacing="5" cellpadding="0">
  <tr>
    <!-----start 1st column----->
    <td width="550" valign="top">	<table width="685" border="0" cellspacing="0" cellpadding="0">
    	<tr>
    		<td><img src="../images/pod_top_big.gif" width="685" height="6"></td>
	 </tr>
    	<tr>
    		<td background="../images/pod_bg_big.gif"><table width="100%" border="0" cellspacing="0" cellpadding="0">
    			<tr>
    				<td><img src="../images/community/title_chat.gif" width="38" height="12" hspace="10"></td>
    				<td align="right"><img src="../images/community/icon_chat.gif" width="26" height="36" hspace="10"></td>
			 </tr>
   			</table></td>
	 </tr>
    	<tr>
    		<td><img src="../images/pod_divider_big.gif" width="685" height="7"></td>
	 </tr>
    	<tr>
    		<td background="../images/pod_bg_big.gif"><table width="100%" border="0" cellspacing="0" cellpadding="10">
    			<tr>
    				<td><p><strong>What is your name?</strong><br>
							ManagerJosh</p>

							<p><strong>What do you do for a living?</strong><br>
							Student</p>

							<p><strong>How old are you?</strong><br>
							I'll abstain from the question, respectfully of course.</p>

							<p><strong>What Sims fan-site do you operate?</strong><br>
							<a href="http://www.WorldSims.org" target="_new">WorldSims.org</a></p>

							<p><strong>How did you go about creating it?</strong><br>
							Started up with a few friends in my neighborhood.</p>
							
							<p><strong>What's your role on the site?</strong><br>
							Director of Operations, Security</p>

							<p><strong>How long have you been playing the Sims games?</strong><br>
							Eeish...when SimCity Classic was still on the shelves.</p>

							<p><strong>What drew you to them?</strong><br>
							I got SimCity Classic as a birthday gift...was addict it to it like crazy.</p>

							<p><strong>What is your favorite Expansion Pack?</strong><br>
							Must it be an Expansion pack? Because right now my heart is set on The Sims 2</p>
							
							<p><strong>Do you play any other games, or types of games as fervently?</strong><br>
							I do play quite a bit of Star Trek StarFleet Command 3</p>

							<p><strong>Do you have any great Sims fan-site stories?</strong><br>
							Nope...nothing here.</p>
							
							<p><strong>What can visitors expect when they come to your site?</strong><br>
							Plenty of high quality downloads, chat events, chat rooms, frequently asked questions, news, technical support, me, forums/bbs, and a very creepy person who lives in the Midnight Central Forum.</p>
							
							<p><strong>What are you most looking forward to about The Sims 2?</strong><br>
							The feature I'm not allowed to talk about and the ability to have custom content :-)</p>
							
							<p><strong>Now that you've seen it, what do you think of EA? The Sims 2?</strong><br>
							EA Redwood Shores doesn't remind me of a college campus or workplace. It reminds me of something surreal and unbelieveable. Walking around the many buildings of the EA campus is just breathtaking and it is just something that you can't believe or imagine from pictures or descriptions. Pictures may say a thousand words, but being actually there says about a couple trillion words.</p>
							
							<p><strong>What do you think of the Create-A-Sim tool?</strong><br>
							Though CaSIE is not even done, it is filled with lots of fun filled hours that will keep people busy for hours.<p>

							<p><strong>How'd you like meeting Will Wright?</strong><br>
							*screams and faints*</p>
							<p>Meeting Will Wright was the best, and playing foosball against him was even more fun :-p</p>

							<p><strong>Any parting thoughts for the Community?</strong><br>
							Work together with other people in the community to strengthen the community, and not against them which will weaken the community. Rather than competiting, cooperate to make the community a better place. Make risks, create blunders, but have fun always.</p>


				<p><< <a href="fansites.php">Return</a></p></td>
			 </tr>
   			</table></td>
    	</tr>
    	<tr>
    		<td><img src="../images/pod_bottom_big.gif" width="685" height="6"></td>
	 </tr>
   	</table></td>
	<!-----start 2nd column----->
  </tr>  
</table>
											</td>
										</tr>
										<tr>
											<td><img src="http://thesims2.ea.com/images/content_bottom.jpg" width="748" height="21" hspace="0" vspace="0" border="0"></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
										</td>
				</tr>
			</table>
			
			<p>
			<!-- Begin copyright and privacy information -->
			<table width="983" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td align="center"><a href="http://www.thesims.com" target="_new"><img src="http://thesims2.ea.com/images/footers/sims_complete.gif" width="80" height="58" hspace="10" vspace="10" border="0" alt="The Sims&trade; Complete Collection"></a><a href="http://www.ea.com" target="_new"><img src="http://thesims2.ea.com/images/footers/ea_green.gif" width="60" height="60" hspace="10" vspace="15" border="0" alt="EA&trade;"></a><a href="http://www.esrb.org" target="_new"><img src="http://thesims2.ea.com/images/footers/esrb.gif" width="107" height="53" hspace="10" vspace="20" border="0"></a><a href="http://www.ea.com/global/legal/privacy.jsp" target="_new"><img src="http://thesims2.ea.com/images/footers/Priv.jpg" width="116" height="43" hspace="10" vspace="20" border="0" alt="Privacy Policy"></a></td>
				</tr>
				<tr>
					<td align="center" class="LegalFooter"><br>
					<a href="http://www.macromedia.com/shockwave/download/download.cgi?P1_Prod_Version=ShockwaveFlash" target="_new">This site requires Flash 7</a><br>
						<a href="http://www.ea.com/global/legal/legalnotice.jsp" class="Footer" target="_new">&copy;2007 Electronic Arts Inc. All rights reserved.</a><br>
						<a href="http://www.ea.com/global/legal/legalnotice.jsp" class="Footer" target="_blank">Legal Notices</a> | <a href="http://www.ea.com/global/legal/tos.jsp" class="Footer" target="_blank" >Terms of Service</a> | <a href="http://www.ea.com/global/legal/privacy.jsp" class="Footer" target="_blank">Privacy Policy</a> | <a href="http://www.ea.com/global/popups/piracy.jsp" class="Footer" target="_new">Piracy</a> | <a href="/help/sitemap.php" class="Footer">Sitemap</a>
					</td>
				</tr>
			</table>
					</body>
		</html>
		<p>
	<script language="JavaScript" type="text/JavaScript">
<!--


function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
//-->
</script>
</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
