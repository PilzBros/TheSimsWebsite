<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>The Sims 2 Pets</title>    
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<script src="/jscript/prototype.js" type="text/javascript"></script>
<script src="/jscript/scriptaculous.js" type="text/javascript"></script>
<link href="/stylesheets/main.css" rel="stylesheet" type="text/css">
	<style type="text/css">
		body {
		  font:       11px Verdana, Arial, Helvetica, sans serif;
		  margin:     20px;
		  background: #717ec2;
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

<body>
		<div style="position:absolute; visibility:hidden;"><!-- SiteCatalyst code version: H.2.
		Copyright 1997-2005 Omniture, Inc. More info available at
		http://www.omniture.com -->
		<script language="JavaScript" src="/jscript/s_code.js"></script>
		<script language="JavaScript"><!--
		/* You may give each page an identifying name, server, and channel on
		the next lines. */
		var s_pageName="/pets/pets_surprise.php";
		s.pageName="/pets/pets_surprise.php";
		var s_pageURL="http://thesims2.ea.com/pets/pets_surprise.php";
		s.pageURL="http://thesims2.ea.com/pets/pets_surprise.php";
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
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td width="685" background="/images/pets/surprise_header.jpg" border=0 alt="" height="74" width="685">
		<h1 style="padding:10px;float:left;">The Sims 2 Pets</h1> 
		</td>
	</tr>
	<tr>
		<td width="685" background="/images/pets/surprise_background.jpg">
			<table width="100%"  border="0" cellspacing="0" cellpadding="10">
					<tr>
						<td align="left">
						Unscramble the screenshot.  But be careful, the pieces have a mind of their own and don't stay put.  See how many moves it takes you.  Enjoy!
						<p>
					    <center>
						<span id="puzzleinfo">(no move made yet)</span>
						<p>
						<div id="puzzle">
						<img id="image_25" src="/images/pets/dogs_poster_print-5x5.jpg" alt="" /><img id="image_6" src="/images/pets/dogs_poster_print-2x1.jpg" alt="" /><img id="image_3" src="/images/pets/dogs_poster_print-1x3.jpg" alt="" /><img id="image_2" src="/images/pets/dogs_poster_print-1x2.jpg" alt="" /><img id="image_9" src="/images/pets/dogs_poster_print-2x4.jpg" alt="" /><img id="image_23" src="/images/pets/dogs_poster_print-5x3.jpg" alt="" /><img id="image_21" src="/images/pets/dogs_poster_print-5x1.jpg" alt="" /><img id="image_1" src="/images/pets/dogs_poster_print-1x1.jpg" alt="" /><img id="image_5" src="/images/pets/dogs_poster_print-1x5.jpg" alt="" /><img id="image_15" src="/images/pets/dogs_poster_print-3x5.jpg" alt="" /><img id="image_11" src="/images/pets/dogs_poster_print-3x1.jpg" alt="" /><img id="image_13" src="/images/pets/dogs_poster_print-3x3.jpg" alt="" /><img id="image_10" src="/images/pets/dogs_poster_print-2x5.jpg" alt="" /><img id="image_14" src="/images/pets/dogs_poster_print-3x4.jpg" alt="" /><img id="image_8" src="/images/pets/dogs_poster_print-2x3.jpg" alt="" /><img id="image_17" src="/images/pets/dogs_poster_print-4x2.jpg" alt="" /><img id="image_4" src="/images/pets/dogs_poster_print-1x4.jpg" alt="" /><img id="image_12" src="/images/pets/dogs_poster_print-3x2.jpg" alt="" /><img id="image_7" src="/images/pets/dogs_poster_print-2x2.jpg" alt="" /><img id="image_19" src="/images/pets/dogs_poster_print-4x4.jpg" alt="" /><img id="image_22" src="/images/pets/dogs_poster_print-5x2.jpg" alt="" /><img id="image_18" src="/images/pets/dogs_poster_print-4x3.jpg" alt="" /><img id="image_20" src="/images/pets/dogs_poster_print-4x5.jpg" alt="" /><img id="image_24" src="/images/pets/dogs_poster_print-5x4.jpg" alt="" /><img id="image_16" src="/images/pets/dogs_poster_print-4x1.jpg" alt="" />						</div>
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
	<tr>
		<td><img src="/images/pets/surprise_footer.jpg" border=0 alt="" height="32" width="685"></td>
	</tr>
</table>
 
 </body>
 </html>