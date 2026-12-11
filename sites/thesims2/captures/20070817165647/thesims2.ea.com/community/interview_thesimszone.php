		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>TheSims2.com - Community - Interview TheSimsZone</title>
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
		var s_pageName='/community/interview_thesimszone.php';
		s.pageName='/community/interview_thesimszone.php';
		var s_pageURL='http://thesims2.ea.com/community/interview_thesimszone.php';
		s.pageURL='http://thesims2.ea.com/community/interview_thesimszone.php';
		s.server='';
		s.channel='About';
		s.pageType='Marketing';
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
															<div style="padding-left: 115px;"><b class="link">::</b> <a href="http://thesims2.ea.com/community/interview_thesimszone.php?loginForm=true" class="SmallWhite">Log in</a></div>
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
											<td background="http://thesims2.ea.com/images/toolbar_bg.gif" style="padding-top: 10px" align="center"><script language="JavaScript1.1" src="http://ad.doubleclick.net/adj/sims2/community-chat;dcopt=ist;ag=;tile=1;sz=160x600;ord=963022757"></script><noscript><a href="http://ad.doubleclick.net/jump/sims2/community-chat;dcopt=ist;ag=;tile=1;sz=160x600;ord=963022757" target="ad" class="skyscraper"><img src="http://ad.doubleclick.net/ad/sims2/community-chat;dcopt=ist;ag=;tile=1;sz=160x600;ord=963022757" width="160" height="600" alt="Click Here!"></a></noscript></td>
										</tr>
										<tr>
											<td><a href="http://thesims2.ea.com/pets/pets_surprise.php" onClick="window.open('http://thesims2.ea.com/pets/pets_surprise.php', 'pets_surprise', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=730,height=860,top=10,left=10'); return(false)" target="_blank"><img src="http://thesims2.ea.com/images/toolbar_bottom.gif" border="0" width="183" height="97"></a></td>
										</tr>
									</table>
								</td>
								<td width="748" valign="top">
									<table width="748"  border="0" cellspacing="0" cellpadding="0">
										<tr>
																<td><img src="/images/header_community.jpg" alt="TheSims2.com - Community - Interview TheSimsZone" width="748" height="102" hspace="0" vspace="0" border="0"></td>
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
							ChEeTaH. My real name is a secret that only a few people know.</p>

							<p><strong>What do you do for a living?</strong><br>
							Currently, not so much... I go to university (a real one), receive a college fund and that's about it. I'm looking for a job though ;-)</p>

							<p><strong>How old are you?</strong><br>
							SimYears or real-life years?</p>

							<p><strong>What Sims fan-site do you operate?</strong><br>
							The best of course (ok, not really...): The Sims Zone at <a href="http://www.thesimszone.co.uk" target="_new">www.thesimszone.co.uk</a>. It's also often abbreviated to TSZ, just for the sake of it.</a>

							<p><strong>How did you go about creating it?</strong><br>
							Looong story, which comes down to that I didn't actually create it. Matt started the site back in the early days of The Sims, I think it was very early 2000 or perhaps late 1999. I was asked to join his site, which was moving from SimsZone to TheSimsFusion, after submitting the first public version of my program for The Sims: The Neighborhood Handler. I'd made that because I felt that there was a lack of neighborhoods in the original game (that was before there were any expansions, and the game only had one neighborhood), and I wanted to easily create new ones without having to copy files manually. Because of lack of time he gave up webmastership and gave it to Matthew, who later left and let me be the webmaster in early 2001. After the network TheSimsFusion was part of died in April 2001, I restarted the (now independent) site, which is now known as The Sims Zone, in November 2001. Indeed, it's old name again, and it celebrated its second birthday a couple of months ago. I must give credit to Matt for (still) doing all the designing for the site. It wouldn't have been as popular as it is now if I'd designed it (nobody wants to see that). I prefer technical things like programming.</p>
							
							<p><strong>What's your role on the site?</strong><br>
							I started off with The Neighborhood Handler, basically as programmer. I quickly started searching and posting the latest news too. Besides the occasional article I write (The Sims 2 University caused me to do that a lot in a short time!), I'm now the webmaster and news poster, but I also do quite some programming. I'm very busy indeed, and often spend about an hour (if not more) every day on the site.</p>

							<p><strong>How long have you been playing the Sims games?</strong><br>
							I started with the old DOS version of SimCity 2000, in early 1996, when my mother bought it. I've also played SimCity 3000 and SimCity 4 (including Rush Hour), and quite a selection of other sim-games including Sim Farm, SimAnt and SimCopter. I first installed The Sims in February 2000, no more than a few weeks after the release, and now have all expansion packs - and hardly any time to play it! You could say I'm a bit of a Maxis fan I guess...</p>
							
							<p><strong>What drew you to them?</strong><br>
							I remember a preview in a games magazine made me interested in The Sims right away. At the time, the first series of Big Brother in the world (that's right, in the Netherlands) had just ended and I thought the similarity between the two projects was quite interesting. When it comes to SimCity 2000, I just played it because my mom had bought it and it was one of the very few games we had at home. I just loved it!</p>

							<p><strong>What is your favorite Expansion Pack?</strong><br>
							Unleashed, because it added the expanded neighborhood and the community area. I also liked the pets a lot. I thought Superstar and House Party were the more disappointing ones, the first because of the major amount of bugs (I'd still like to see a patch for those who have to do without Makin' Magic), and House Party didn't add too much gameplay in my opinion.</p>
							
							<p><strong>Do you play any other games, or types of games as fervently?</strong><br>
							I play a ton of games, from Carmageddon (yes, the blood version :-D) to Worms (got all versions), Outcast (a not-too-popular action-adventure game, unfortunately with a cancelled sequel) to Lemmings, and SimCity to The Sims. I sometimes play one of those games for some time, and then stop playing it again after a week, maybe 2. It's pretty much the same with The Sims now to be hones, though that's still one of my favourites ever. I hardly have any time to play games anymore though, thanks to The Sims Zone.</p>

							<p><strong>Do you have any great Sims fan-site stories?</strong><br>
							I can mainly tell headache-stories, like long server downtimes, paying high bills, the half-year downtime when TheSimsFusion died (and the site nearly had to start from scratch), data loss... The best stories are probably those that every webmaster like: getting appreciated by the community. I like that people find my programs useful, and that they like my site. The best thing that can happen is getting things done in the community. I remember I got a lot of (both positive and negative) response to my open letter regarding Deluxe once, and somehow it feels good to get such community-wide discussions started.</p>
							<p>What could also be classified as "nice" is the story about how I got into web-programming. I already did some simple programming things when joining the site, and started with C++ a couple of months later. However, Jevon (who used to do a lot of work in the background) did all the programming for The Sims Zone in the first couple of months. When we needed to have a new section for Sim Brother, Jevon was away and hard to reach. I took some of his code, and converted it to make the new Sim Brother section. The first days ran in the simple "extras", but it was soon transferred to its own, new, special, better and more advanced section at The Sims Zone. Without that, I'm quite sure Sim Brother wouldn't have been as much of a success as it has been. And for those who are wondering: Jevon did return a week later, and still did some programming (and managing the hosting), until I got enough experience in programming and converted the whole thing to PHP to save some server costs. Currently nearly all the programming is done by me, but the basis is still the same as when we started, and when it wasn't my code which the site relied on.</p>
							<p>One other nice story comes from TS2U. As I was playing table soccer with Will Wright and some others, I asked him if such a table would be a new objects in The Sims 2 - since I heard that the Maxoids hardly can stop playing it. About a month later it was a Christmas download for The Sims 1! It might've been coincidence, but it was just nice to see that.</p>
							
							
							<p><strong>What can visitors expect when they come to your site?</strong><br>
							Mainly news, but of course also download, articles, and of course Sim Brother. That last project is a mix of Big Brother and The Sims, and we've ran 3 series so far. That's one of the things you won't find on very many other sites, though I've seen several others trying to do the same. Some succeeded pretty well, others simply failed.</p>
							
							<p><strong>What are you most looking forward to about The Sims 2?</strong><br>
							There's simply too much... Of course I like the 3D environment, but also the aging, the level of detail, the new building options, the small details and the rest of the game. I'm very impressed with what I've seen of the game so far, and just can't decide what I like best. It's a shame it's been delayed until the second quarter, but I'm sure everybody rather has a great game that actually runs without crashing all the time, than an unplayable buggy one.</p>
							
							<p><strong>Now that you've seen it, what do you think of EA?</strong><br>
							It's great that EA's invited us to check out the game. It's the first time I heard a game company has done such a thing for their fans, and I'm glad I was one of the lucky people. The headquarters are huge, and the stay was simply too short. Nevertheless I had an awesome time with the other webmasters and the Maxoids. I still think EA sometimes still tries to cash-in on some successes a bit too much (including The Sims, but also many other games), but of course it is about money in the end and my opinion is now a lot more positive than a couple of years ago.</p>
							<p><strong>The Sims 2?</strong> Since TS2U I'm looking forward to it more than ever! The screenshots and movies looked nice, but since I've seen the game and know there's so much more that we didn't see before, I'm really enthousiastic about it and I can't wait to play the final version. TS2U also boosted the amount of visitors I received on my site every day, once I started posting all the articles.</p>

							
							<p><strong>What do you think of the Create-A-Sim tool?</strong><br>
							Finally it's easy to create new skins. I'm not that creative when it comes to designing myself, so I'm not sure if I'll be using it a lot. So far I've always relied on Maxis skins (mostly) and some downloaded ones, but I've never really tried making any myself. Perhaps that'll change with CaSIE.<p>

							<p><strong>How'd you like meeting Will Wright?</strong><br>
							He's a great and very nice guy. I'm already looking forward to his next project, even though I don't know much more than a few vague rumours about it. I'd love to meet him again some time and talk some more with him... Or perhaps play foosball. He is a legend, and it was great to meet him in person. After all, he is a celebrity :-)</p>

							<p><strong>Any parting thoughts for the Community?</strong><br>
							Don't be competitive if you run your own site. Run it as good as you can, and let others do the same. Although there's often a bit of ('healthy') competition to get the latest scoop, that shouldn't result in very competitive behaviour. Working together will get a lot more and better results! Also, there's often a lot of complaining (about anything) in my opinion on forums and boards. A bit less of that would make it a happier place for everybody.</p>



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
