<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>The Sims 3 Minigame - Unscramble Marcela</title>    
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<script src="/jscript/prototype.js" type="text/javascript"></script>
<script src="/jscript/scriptaculous.js" type="text/javascript"></script>
<link href="/stylesheets/main.css" rel="stylesheet" type="text/css">
	<style type="text/css">
		body {
		  font:       11px Verdana, Arial, Helvetica, sans serif;
		  margin:     20px;
		  background: #023250;
		}

		a, a:hover, a:visited, a:active { 
		  color: #E8A400;
		}
		
		img { border: 0; }
		
		#puzzle {
		  margin-left:10px;
		  width:400px;
		  height:400px;
		  border:2px solid #003062;
		}
		
		#puzzle img {
		  float:left;
		  margin:0px;
		  cursor:move;
		}
		
		span.congrats {
		  background-color: #E8A400;
		  color:white;
		  font-weight: bold;  
		}
	</style>
</head>

<body bgcolor="#023250">
		<div style="position:absolute; visibility:hidden;"><!-- SiteCatalyst code version: H.2.
		Copyright 1997-2005 Omniture, Inc. More info available at
		http://www.omniture.com -->
		<script language="JavaScript" src="/jscript/s_code.js"></script>
		<script language="JavaScript"><!--
		/* You may give each page an identifying name, server, and channel on
		the next lines. */
		var s_pageName="/games/ts3_marcela/index.php";
		s.pageName="/games/ts3_marcela/index.php";
		var s_pageURL="http://thesims2.ea.com/games/ts3_marcela/index.php";
		s.pageURL="http://thesims2.ea.com/games/ts3_marcela/index.php";
		s.server="";
		s.channel="Surprise";
		s.pageType="Fun";
		//-->
		/************* DO NOT ALTER ANYTHING BELOW THIS LINE ! **************/
		var s_code=s.t();if(s_code)document.write(s_code)//--></script>
		<script language="JavaScript"><!--
		if(navigator.appVersion.indexOf('MSIE')>=0)document.write(unescape('%3C')+'\!-'+'-')
		//--></script><!--/DO NOT REMOVE/-->
		<!-- End SiteCatalyst code version: H.2. --></div>	
<center>
<table border="0" cellspacing="0" cellpadding="0" background="/images/games/ts3_marcela/background.png" width="698" height="645">
	<tr>
		<td rowspan="3" width="20">&nbsp;</td>
        <td height="50" valign="bottom">
		 <h1 style="padding:10px;float:left;">The Sims 3 Mini Game - Unscramble Marcela</h1> 
		</td>
	</tr>
	<tr>
		<td height="50" align="left">
        &nbsp; &nbsp;How fast can you unscramble Marcela?  Beware! The pieces have a mind
        <br />&nbsp; &nbsp;of their own and don't stay put.  See how many moves it takes you.  Enjoy!
        </td>
   </tr>
   <tr>
   		<td>
                        
			<table  width="650" width="100%"  border="0" cellspacing="0" cellpadding="10">
					<tr>
						<td align="left" valign="top">
						
						<p>
					    <center>
						<span id="puzzleinfo">(No move made yet)</span>
						<p>
						<div id="puzzle">
						<img id="image_4" src="/images/games/ts3_marcela/marcela_1x4.jpg" alt="" /><img id="image_6" src="/images/games/ts3_marcela/marcela_2x1.jpg" alt="" /><img id="image_1" src="/images/games/ts3_marcela/marcela_1x1.jpg" alt="" /><img id="image_25" src="/images/games/ts3_marcela/marcela_5x5.jpg" alt="" /><img id="image_22" src="/images/games/ts3_marcela/marcela_5x2.jpg" alt="" /><img id="image_21" src="/images/games/ts3_marcela/marcela_5x1.jpg" alt="" /><img id="image_2" src="/images/games/ts3_marcela/marcela_1x2.jpg" alt="" /><img id="image_19" src="/images/games/ts3_marcela/marcela_4x4.jpg" alt="" /><img id="image_14" src="/images/games/ts3_marcela/marcela_3x4.jpg" alt="" /><img id="image_11" src="/images/games/ts3_marcela/marcela_3x1.jpg" alt="" /><img id="image_15" src="/images/games/ts3_marcela/marcela_3x5.jpg" alt="" /><img id="image_8" src="/images/games/ts3_marcela/marcela_2x3.jpg" alt="" /><img id="image_20" src="/images/games/ts3_marcela/marcela_4x5.jpg" alt="" /><img id="image_9" src="/images/games/ts3_marcela/marcela_2x4.jpg" alt="" /><img id="image_17" src="/images/games/ts3_marcela/marcela_4x2.jpg" alt="" /><img id="image_12" src="/images/games/ts3_marcela/marcela_3x2.jpg" alt="" /><img id="image_7" src="/images/games/ts3_marcela/marcela_2x2.jpg" alt="" /><img id="image_23" src="/images/games/ts3_marcela/marcela_5x3.jpg" alt="" /><img id="image_10" src="/images/games/ts3_marcela/marcela_2x5.jpg" alt="" /><img id="image_3" src="/images/games/ts3_marcela/marcela_1x3.jpg" alt="" /><img id="image_13" src="/images/games/ts3_marcela/marcela_3x3.jpg" alt="" /><img id="image_18" src="/images/games/ts3_marcela/marcela_4x3.jpg" alt="" /><img id="image_24" src="/images/games/ts3_marcela/marcela_5x4.jpg" alt="" /><img id="image_16" src="/images/games/ts3_marcela/marcela_4x1.jpg" alt="" /><img id="image_5" src="/images/games/ts3_marcela/marcela_1x5.jpg" alt="" />						</div>
						<p>
						<script type="text/javascript" language="javascript">
						 // <![CDATA[ 
							Sortable.create("puzzle", {tag:'img',overlap:'horizontal',constraint: false, onUpdate:function(){ p = $("puzzle");
								p.moves = p.moves || 0;
								p.moves++; 
								$('puzzleinfo').innerHTML = "You've made " + p.moves + " move" + (p.moves>1 ? "s" : "");
						
								if(Sortable.serialize("puzzle")==
									"puzzle[]=1&puzzle[]=2&puzzle[]=3&puzzle[]=4&puzzle[]=5&" + 
									"puzzle[]=6&puzzle[]=7&puzzle[]=8&puzzle[]=9&puzzle[]=10&" + 
									"puzzle[]=11&puzzle[]=12&puzzle[]=13&puzzle[]=14&puzzle[]=15&"+ 
									"puzzle[]=16&puzzle[]=17&puzzle[]=18&puzzle[]=19&puzzle[]=20&"+ 
									"puzzle[]=21&puzzle[]=22&puzzle[]=23&puzzle[]=24&puzzle[]=25") { 
										$('puzzleinfo').innerHTML = "You've solved the puzzle in <i>" + p.moves + "</i> moves!"; 			
										Element.Class.add('puzzleinfo','congrats'); 
									} 
								} 
							})
						 // ]]>
						 </script> 
						</center>
 						</td>
					</tr>
				</table>
		
		</td>
	</tr>
	</table>
</center>
 
 </body>
 </html>