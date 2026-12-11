<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>
<head>
	<title>SimAnimals: Coming soon for Wii&trade; and Nintendo DS&trade;!</title>
	<!--[if lt IE 7]>
	<script defer type="text/javascript" src="/jscript/pngfix.js"></script>
	<![endif]-->
	
	<script type="text/javascript" src="/jscript/animalsshowhide.js"></script>
	<link rel="stylesheet" href="/stylesheets/lightbox.css" type="text/css" media="screen" />	
	<script type="text/javascript" src="/jscript/boxover.js"></script>
	<script type="text/javascript" src="/jscript/prototype.js"></script>
	
	<script type="text/javascript" src="/jscript/scriptaculous.js?load=effects,builder"></script>
	<script src="/jscript/animalslightbox.js" type="text/javascript"></script>
	<SCRIPT LANGUAGE="JavaScript">
		whichButton="screens";
</script>
<SCRIPT language="Javascript"><!--
/////////////////// CHANGE THIS TO THE TOTAL OF IMAGES AND THUMBNAILs and the # of # field	
var gkMaxPics = 25;
///////////////////

var giCurPic = 25;

function scrollPic(xsDirection) {
	switch(xsDirection) {
		case "prev":
			giCurPic = 1 + (giCurPic % gkMaxPics);
			break;
		case "next":
			giCurPic = 1 + ((giCurPic + (gkMaxPics - 2)) % gkMaxPics);
			break;
	}
	
	showScreen(giCurPic);
}

function showScreen(xiWhich) {
	giCurPic = xiWhich; // this is in case the function is called from the thumbnail click
	document["screenpic"].src = "/images/simanimals/screenshot_" + eval(xiWhich) + ".jpg";
	 document.getElementById("screenpiclink").href = "/images/simanimals/screenshot_" + eval(xiWhich) + "_big.jpg";
}

function showFilm(xiWhich) {
	giCurPic = xiWhich; // this is in case the function is called from the thumbnail click
	document["screenpic"].src = "/images/simanimals/screenshot_" + eval(xiWhich) + "_big.jpg";
	document["screenpiclink"].href = "/images/simanimals/screenshot_" + eval(xiWhich) + "_big.jpg";
}

function popwin() {
	window.open("/images/about/creator/screenshots/screenshot_" + eval(giCurPic) + "_big.jpg"  , "screens","toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,width=1000,height=700")
}

function getNumPics() {
	return gkMaxPics;
}


// -->
		</SCRIPT>
		
		
			<style>
	body {
		margin: 0 0;
		padding: 0 0;
		background-image: url(/images/simanimals/pagebg.jpg);
		color: white;
		font-family: Arial, Helvetica, sans-serif;
		
	}
	#container {
		margin-top: 50px;
		
	}
	#topmodule {
		width: 830px;
		height: 394px;
		overflow: hidden;
		xborder: 1px dashed red;
	}
	#topmodulebg {
		background-image: url(/images/simanimals/bg_topcontent.png);
		background-repeat: no-repeat;
		filter:progid:DXImageTransform.Microsoft.AlphaImageLoader(enabled=true, sizingMethod=scale src='/images/simanimals/bg_topcontent.png');
		position: absolute;
		width: 830px;
		height: 394px;
		
	}
	#topmodulecontent {
		position: absolute;
		z-index: 3;
		xborder: 1px dashed red;
		margin-left: 400px;
		width: 430px;
		padding-top: 80px;
		font-size: 13px;
		font-weight: bold;
	}
	#botmodule {
		width: 740px;
		margin-left: 91px;
		margin-top: 10px;
		xborder: 1px dashed red;
	}
	#botmodulenavbg {
		position: absolute;
		width: 740px;
		height: 27px;
		background-image: url(/images/simanimals/bg_bottomnav.png);
		background-repeat: no-repeat;
		filter:progid:DXImageTransform.Microsoft.AlphaImageLoader(enabled=true, sizingMethod=scale src='/images/simanimals/bg_bottomnav.png');
	}
	#botmodulenav {
		position: absolute;
		z-index: 3;
		width: 740px;
		height: 27px;
		text-align: center;
	}
	ul, li {
		margin: 0;
		padding: 0;
	}
	#botmodulenav ul {
	 	margin: 0;
    	padding: 0;
    	list-style: none;
		padding-top: 5px;
		padding-left: 10px;
	}
	#botmodulenav li {
		float:left;
    	margin:0;
    	padding:0;
		padding-right: 10px;
		padding-left: 10px;
		border-right: 1px solid white;
	}
	#botmodulenav a {
		display:block;
		color: white;
		font-size: 13px;
		font-weight: bold;
		text-transform: uppercase;
		font-family: verdana;
		text-decoration: none;
	}
	#botmodulenav a:hover {
		text-decoration: underline;
	}
	#screensrendersbg {
		position: absolute;
		margin-top: 27px;
		width: 740px;
		height: 214px;
		background-image: url(/images/simanimals/bg_screens_renders.png);
		background-repeat: no-repeat;
		filter:progid:DXImageTransform.Microsoft.AlphaImageLoader(enabled=true, sizingMethod=scale src='/images/simanimals/bg_screens_renders.png');
	}
	#screenshots {
		position: absolute;
		z-index: 3;
		top: 502px;
		margin-left: 10px;
		xborder: 1px dashed red;
		width: 275px;
	}
	#animals {
		z-index: 3;
		position: absolute;
		top: 510px;
		margin-left: 290px;
		width: 440px;
		font-size: 12px;
		text-align: center;
	}
	#animals p {
		margin: 10px 0 0 0;
		padding: 0 0;
	}
	#screenshots p {
		margin-top: 10px;
		font-size: 12px;
	}
	
	#animalpics tr td {
		padding-right: 15px;
		padding-left: 15px;
		font-size: 12px;
		font-weight: bold;
		text-align: center;
	}
	.active {
		text-decoration: underline;
	}
	#about {
		margin-top: 27px;
		width: 740px;
		margin-left: 91px;
		background-position: bottom;
		background-repeat: no-repeat;
		background-color: #ED8367;
		background-image: url(/images/simanimals/bg_about.gif);
		padding-bottom: 30px;
		padding-top: 10px;
	}
	#about h1, #about p, #about ul {
		margin-left: 20px;
		margin-right: 20px;
	}
	#about h1 {
		font-size: 15px;
	}
	#about p, #about li {
		font-size: 12px;
	}
	#about li {
		margin-left: 30px;
	}
	.legalfooter {
		color: white;
		margin-bottom: 50px;
		font-size: 11px;
	}
	.legalfooter a, .legalfooter a:visited {
		color: white;
	}
	</style>
	<!--[if IE]>
	<style>
	#topmodulebg, #botmodulenavbg, #screensrendersbg {
		background-image: none;
	}
	</style>
	<![endif]-->
</head>

<body>
<div style='position:absolute; visibility:hidden;display: none;'><!-- SiteCatalyst code version: H.2.
		Copyright 1997-2005 Omniture, Inc. More info available at
		http://www.omniture.com -->
		<script language='JavaScript' src='/jscript/s_code.js'></script>
		<script language='JavaScript'><!--
		/* You may give each page an identifying name, server, and channel on
		the next lines. */
		var s_pageName='/simanimals/index.php';
		s.pageName='/simanimals/index.php';
		var s_pageURL='http://thesims2.ea.com/simanimals/index.php';
		s.pageURL='http://thesims2.ea.com/simanimals/index.php';
		s.server='';
		s.channel='SimAnimals';
		s.pageType='SimAnimals';
		s.prop1='Logged In - Registered';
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
		<!-- End SiteCatalyst code version: H.2. --></div>
	<table align="center" width="830" height="643" id="container" border="0" cellpadding="0" cellspacing="0">
	<tr>
	<td valign="top">
	<div id="topmodule">
		<div id="topmodulebg">&nbsp;</div>
		<div id="topmodulecontent">
		<p align="center">
		Coming soon for Wii&trade; and Nintendo DS&trade;!<br>
		<img style="margin-top: 20px;margin-bottom: 20px;" width="382" height="104" src="/images/simanimals/logo_en.png"><br>
		Take the wild world of animals into your hands,<br> and set your imagination free.
		</p>
		</div>
	</div>
	<div id="botmodule">
		<div id="botmodulenavbg">&nbsp;</div>
		<div id="botmodulenav">
			<ul>
				<li><a class="active" href="javascript:hidediv('about');showdiv('screensrenders');">Take a Stroll Through the forest</a></li>
				<li><a href="javascript:hidediv('about');showdiv('screensrenders');">Recent Animal Sightings</a></li>
				<li style="border-right: none;"><a href="javascript:hidediv('screensrenders');showdiv('about');">About The Game</a></li>
			</ul>
		</div>
		<div class="botmodulecontent" id="screensrenders" >
			<div id="screensrendersbg">&nbsp;</div>
			<p style="height: 260px;padding: 0;margin: 0;">&nbsp;</p>
			<div id="screenshots">
				<table border="0" cellpadding="0" cellspacing="0">
				<tr>
				<td><a href="#" onclick='scrollPic("prev");return false'><img border="0" style="margin-right: 8px;" src="/images/simanimals/backarrow.jpg"></a>
				</td>
				<td><a name="screenpiclink" id="screenpiclink" rel="lightbox" href="/images/simanimals/screenshot_25_big.jpg"><img border="0" name="screenpic" src="/images/simanimals/screenshot_25.jpg"></a>
				</td>
				<td><a href="#" onclick='scrollPic("next");return false'><img border="0" style="margin-left: 8px;" src="/images/simanimals/fwdarrow.jpg"></a>
				</td>
				</tr>
				</table>
				<p align="center"><b>Click on the paws to scroll. <br>Click the screenshot to see a BIG version.</b></p>
			</div>	
			<div id="animals">
				<table align="center" id="animalpics" border="0" cellpadding="0" cellspacing="0">
			<tr>
				<td colspan="2" valign="bottom"><div title="header=[CROW] body=[Is this mischievous critter bad news or just misunderstood?]" id="crow"><img src="/images/simanimals/crow.png" width="123" height="45"><br>CROW</div></td>
				<td rowspan="2" valign="bottom"><div title="header=[FOX] body=[Sneaky and extremely intelligent, she'll be a challenge for anyone looking to make her a friend.]" id="fox"><img src="/images/simanimals/fox.png" width="77" height="125"><br>FOX</div></td>
			</tr>
			<tr>

				<td valign="bottom"><div title="header=[ROBINS] body=[These lovely birds make the forest a nicer place.]" id="robins"><img src="/images/simanimals/robins.png" width="90" height="52"><br>ROBINS</div></td>
				<td valign="bottom"><div title="header=[SQUIRREL] body=[Life's hard for a tiny squirrel.  Plant enough oak trees to keep him well-fed!]" id="squirrel"><img src="/images/simanimals/squirrel.png" width="85" height="55"><br>SQUIRREL</div></td>
			</tr>
			</table>
				<p align="center"><b>Check back soon for more sightings!</b></p>
			</div>
		
		</div>
	</div>
	
	<div class="botmodulecontent" id="about" style="visibility: hidden;display: none;">
		<h1>About The Game</h1>
		<p>
		Venture into the wild world of animals like never before. Embrace all the adventure, fun, and mischief that await you in the vast forest. Feed a bear what he craves. Pick up a rabbit or hedgehog, and bring him to his friends. Discover what other creatures lurk in the wild. You have the power to reach out and touch, pick up and move everything in the forest from squirrels and foxes to trees and flowers. Make your wild animals happy and maintain a forest that lets them flourish as you venture further into the forest than you've ever been before! Engage wild animals, experience life in the forest, and let your creativity run wild in SimAnimals™.
		</p>
		<h1>Features</h1>
		<ul>
		<li>Engage with wild animals - Touch, move, and play with over 30 species of animals from the Northern Hemisphere including bears, squirrels, foxes, badgers, and owls! To journey deeper into the forest, you need to fulfill these animals' basic needs. Earn your animals' trust, and they'll play with you; be mean to them, and they will fear you.</li>
		<li>Explore the vast forest and make it your own - Embark on new adventures when you unlock forest areas including woodlands, swamps, or an eerie abandoned cabin. Move and pick up everything in your forest. Some plants grow better near water, and certain animals are healthier when close to particular food sources. The happier your animals and plants, the more places you'll have to explore and discover new objects and animals! </li>
		<li>Solve challenges - The animals need YOU in order to survive in the forest. Help them gain access to food, move into your forest, clean polluted areas, and much more.</li>
		<li>Survival of the fittest! - Find out who the troublemakers and the good guys are, and make sure they all get along … or not! </li>
		<li>Discover secrets in the wild - More lies in the forest than what meets the eye. Uncover one-of-a-kind objects and animals, some with special abilities, by completing tasks.</li>
		</ul>
		<h1>Wii&trade; Features</h1>
		<ul>
		<li>Experience the world with your friends - The forest, filled with exciting wildlife, is big enough for you and your pals. Play cooperatively with up to four players at the same time!</li>
		</ul>
		<h1>Nintendo DS&trade; Features</h1>
		<ul>
		<li>Touch everything in the world and more - Interact directly with the animals in their environment using your stylus, while your Nintendo DS microphone lets you become the wind. Blow into the mic to gather fruit from trees, spread blossoms, and to see what else happens! </li>
		</ul>
		
	</div>
	
		
		
		<br/>
		<p class="legalfooter" align="center">
		<a target="_blank" href="http://www.esrb.org/"><img border="0" style="float: left;margin-left: 100px;" src="/images/footers/esrb_rp.gif"></a>
						<a target="_new" class="Footer" href="http://www.ea.com/global/legal/legalnotice.jsp">©2008 Electronic Arts Inc. All rights reserved.</a><br/>
						<a target="_blank" class="Footer" href="http://www.ea.com/global/legal/legalnotice.jsp">Legal Notices</a> | <a target="_blank" class="Footer" href="http://www.ea.com/global/legal/tos.jsp">Terms of Service</a> | <a target="_blank" class="Footer" href="http://www.ea.com/global/legal/privacy.jsp">Privacy Policy</a> | <a target="_new" class="Footer" href="http://www.ea.com/global/popups/piracy.jsp">Piracy</a> | <a class="Footer" href="/help/sitemap.php">Sitemap</a>
		</p>
	</td>
	</tr>
	</table>

</body>
</html>
