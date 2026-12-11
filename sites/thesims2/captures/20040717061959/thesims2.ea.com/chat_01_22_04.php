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
		whichButton="chat";
</script>
</head>
<body bgcolor="003062" onload="stickyButtonHandler('chat')">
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
			    <td align="center" valign="top" width="111"><img src="/images/chat_header_green.gif" width="150" height="100" vspace="0" hspace="0" border="0"></td>
			    <td width="10"><img src="/images/pixel.gif" width="10" border="0"></td>
			    <td width="428" valign="top">
			      <p>
<B>MaxisKitty</B> (Jan 22, 2004 5:59:14 PM)<BR>
Hello and Welcome to today's chat with Maxis General Manager, Luc Barthelet! Some of you may be familar with him from the Sims2 preview disk.<P>

<B>MaxisKitty</B> (Jan 22, 2004 5:59:18 PM)<BR>
(and psst...BBS players and you know who you are...no licking of the Luc)<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:00:58 PM)<BR>
Hi everyone! Let's go<P>

<B>reanimation</B> (Jan 22, 2004 6:01:18 PM)<BR>
will there be bigger resoltuions in the sims 2 ...like 1280x1024<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:01:18 PM)<BR>
Yes<P>

<B>niluo</B> (Jan 22, 2004 6:01:26 PM)<BR>
What is your favorite new thing about the Sims2?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:01:26 PM)<BR>
The video capture in the game<P>

<B>MaxisKitty</B> (Jan 22, 2004 6:01:44 PM)<BR>
*eyes widen* 496 players all asking questions...please ask the questions slowly<P>

<B>jayguy23</B> (Jan 22, 2004 6:02:03 PM)<BR>
Can sims swim in lakes, oceans or ponds?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:02:03 PM)<BR>
Who would do that after you see the pools in Sims2?<P>

<B>Karynn</B> (Jan 22, 2004 6:02:26 PM)<BR>
Can you look through your sim's eyes, like on the sims for console?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:02:26 PM)<BR>
Nope. but there is a camera man mode<P>

<B>tripplee_11</B> (Jan 22, 2004 6:02:36 PM)<BR>
Since death is suppose to be part of the game, will there still be graves filling the yards as they die? or will there be a cemetary??<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:02:36 PM)<BR>
You can make one.<P>

<B>CanineFace</B> (Jan 22, 2004 6:02:51 PM)<BR>
Okay.....When........does.......CASie......finally....<br>....come....out ? (A slow question.<P>

<B>MaxisLucky</B> (Jan 22, 2004 6:02:51 PM)<BR>
Please don't ask questions about the release dates for CaSIE or Sims2. That information will be 
released when Maxis has solid information about it.<P>

<B>Burninator_Trogdor</B> (Jan 22, 2004 6:02:58 PM)<BR>
About how slow would the Sims 2 run on a computer about 450MHz or slower? By the way...you rock Luc!<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:02:58 PM)<BR>
not too well. Time to upgrade<P>

<B>Csim</B> (Jan 22, 2004 6:03:42 PM)<BR>
will there be other types of death besides just fire and drowning?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:03:42 PM)<BR>
Yes. Old age<P>

<B>ashtay</B> (Jan 22, 2004 6:03:55 PM)<BR>
Will there be expansion packs to Sims 2 like "Sims"?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:03:55 PM)<BR>
Yes!<P>

<B>Bruce</B> (Jan 22, 2004 6:04:20 PM)<BR>
What are the exact length of each life stage? We know babies will become toddlers in 3 sim 
days, how long for toddlers, teens, adults, and seniors?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:04:20 PM)<BR>
We are still tuning that one<P>

<B>Katikins</B> (Jan 22, 2004 6:04:48 PM)<BR>
Will there be more outdoor plants and things to decorate gardens in Sims2?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:04:48 PM)<BR>
Oh YES<P>

<B>ChEeTaH</B> (Jan 22, 2004 6:05:13 PM)<BR>
Luc, how do you feel about all the attention you get from licking teenage girls and that 
specific fansite? Did you get teased a lot by Will already?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:05:13 PM)<BR>
Not by Will but pretty much by everybody else...<P>

<B>Jena</B> (Jan 22, 2004 6:05:25 PM)<BR>
Are the new camera features and angles, like the videos, the "big surprise"?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:05:25 PM)<BR>
Yes.<P>

<B>bookworm28</B> (Jan 22, 2004 6:05:45 PM)<BR>
Can old people die at different times?  Because it would be kind of annoying if all your grandparents died exactly at the same time.<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:05:45 PM)<BR>
I agree<P>

<B>Guest</B> (Jan 22, 2004 6:06:09 PM)<BR>
Can you elaborate for the public about the video capture feature Luc?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:06:09 PM)<BR>
You can "tab" at any time into cameraman mode.<P>

<B>Vilandra</B> (Jan 22, 2004 6:07:45 PM)<BR>
Can teen sims get braces or even worse zits?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:07:46 PM)<BR>
I am not sure that was the best part of being a teenager<P>

<B>Monsieur Helm</B> (Jan 22, 2004 6:08:47 PM)<BR>
what is cameraman mode?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:08:47 PM)<BR>
it is a mode in which you can move in the house as if you were playing a first person game<P>

<B>MaxisKitty</B> (Jan 22, 2004 6:09:08 PM)<BR>
If you continue to post your questions to the main chat section you will be booted<P>

<B>simsstop_barry</B> (Jan 22, 2004 6:09:45 PM)<BR>
In a chat transcript it looked like you said that you will be able to download objects etc within 
TS2 application. Does this mean no more searching sites for skins and objects?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:09:45 PM)<BR>
No. You will still be able to get objects from all websites also.<P>

<B>zockedi</B> (Jan 22, 2004 6:10:12 PM)<BR>
Please answer at least A FEW question that's aren't about Luc or camera mode! When sim teens run 
away-where do they go to-do you get to go there with them?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:10:12 PM)<BR>
We have community lots also in Sims2.<P>

<B>MaxisKitty</B> (Jan 22, 2004 6:10:50 PM)<BR>
We are currently experiencing some form of technical difficulty. Please refrain from asking questions for a moment.<P>

<B>Zave</B> (Jan 22, 2004 6:11:24 PM)<BR>
IMy question has to do with the marrying of NPC's. If your Sim were to marry the Repo Sim, would 
they be able to get all of the items that particular NPC took from them in TS2?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:11:24 PM)<BR>
The repo man works for the SimCity government...<P>

<B>Coco</B> (Jan 22, 2004 6:11:38 PM)<BR>
Question about SimCity 4 imports!  What size should the starting city be?  What is the smallest 
as far as squares are the sims houses? eg. 6x6 or 8x8 etc etc.  Is it safe to work on my city now?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:11:38 PM)<BR>
I believe it is 64x64<P>

<B>beehappy07</B> (Jan 22, 2004 6:11:53 PM)<BR>
I&#8217;ve seen in previous TS2 chats that you can buy groceries in community lots.  Will food 
still be in the refrigerator automatically, or will it all come from purchased groceries?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:11:53 PM)<BR>
Both<P>

<B>bigsimsfan1</B> (Jan 22, 2004 6:12:14 PM)<BR>
what is going to be the rating of this game<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:12:14 PM)<BR>
T rated<P>

<B>keymasterkel</B> (Jan 22, 2004 6:12:42 PM)<BR>
In CAS, can you create a "child" (i.e. customize a sim how you want it) and then add the parent 
AFTER that sim is created? Or must you always create parents first in CAS mode?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:12:42 PM)<BR>
If you want to use the DNA you need to create the parent first. if you do it the other way they are adopted.<P>

<B>redhawk</B> (Jan 22, 2004 6:13:24 PM)<BR>
If sims are sick, do they have to call their school to tell them that they won't come to school, 
or do they just stay home and lose grade points?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:13:24 PM)<BR>
The sims have day offs<P>

<B>MaSMeL</B> (Jan 22, 2004 6:13:48 PM)<BR>
in cameraman mode, can a sim still interact with objects or is it purely for cinematics?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:13:48 PM)<BR>
it is meant to be purely cinematic. but you can switch back and force using tab<P>

<B>Guest</B> (Jan 22, 2004 6:14:15 PM)<BR>
can u still buy clothes in the community lot?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:14:15 PM)<BR>
Yes<P>

<B>ozgod</B> (Jan 22, 2004 6:14:24 PM)<BR>
Will we be able to create custome 3D content for Sims 2 by using popular 3D programs (Carrara, Maya, Softimage, etc.)?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:14:24 PM)<BR>
Yes. Maya mostly<P>

<B>chargersis1</B> (Jan 22, 2004 6:14:34 PM)<BR>
how many girl friends can u have when ur a teenage in sims?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:14:34 PM)<BR>
27?<P>

<B>Joanna</B> (Jan 22, 2004 6:15:44 PM)<BR>
We've seen some pretty wild screenshots (obstacle courses, lab experimentations, etc.) does that 
mean that we will be able to follow our Sims to work? Or is that just some "at home" activities?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:15:44 PM)<BR>
Those are at home activities. Sometimes the sims do homework!<P>

<B>XuKano</B> (Jan 22, 2004 6:16:05 PM)<BR>
Is there a way to program the way you want the children to look like before they are born?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:16:05 PM)<BR>
Yes. If you make them in CAS<P>

<B>pepper</B> (Jan 22, 2004 6:17:04 PM)<BR>
hi luc.. i luv you xD .. what can you tell us about those military - cheerleading shots?? Thanx<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:17:04 PM)<BR>
Thanks. That's what happens when a marketing guy (Jerry) plays with the game...<P>

<B>Simsdarling</B> (Jan 22, 2004 6:17:16 PM)<BR>
If each sim has their own objects does that mean each sim will have their own money (instead of a big family pot)?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:17:16 PM)<BR>
nope.<P>

<B>Lil Lisa</B> (Jan 22, 2004 6:17:40 PM)<BR>
Will we be able to see sims at work and at school, etc.  Will sims be able to drive.  will moms 
have days off after having a child or do they have to be worried about getting their child getting taken away<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:17:40 PM)<BR>
They might have to use their day off<P>

<B>Puu</B> (Jan 22, 2004 6:17:54 PM)<BR>
Can you still write bios for your sims? And if so... can you write a bio for a sim after it's been moved into a house?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:17:54 PM)<BR>
yes<P>

<B>chaseabryant</B> (Jan 22, 2004 6:18:30 PM)<BR>
What is the smallest size that a lot can be in the neighborhood, for example now lots in TS1 the 
larger ones are like forty by forty squares.  Can you make teeny tiny ones like ten squares by seven or something like that?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:18:30 PM)<BR>
I beliebe they are all multiple of 16x16<P>

<B>CanineFace</B> (Jan 22, 2004 6:20:05 PM)<BR>
Is there any chance, you have ONE male sim having TWO female sims girlfriends and that these two 
female sims still dig eachother. Or are all Sims the jealous type and don't share boy/girlfriends (Phew... what a question)<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:20:05 PM)<BR>
The Sims are the jealous type. But the simulation is getting more complex, so there might be a 
combination of sims that let you do it. I'll have to investigate.<P>

<B>personella</B> (Jan 22, 2004 6:20:18 PM)<BR>
do the sims have to "play" to conceive in TS2, or can they just kiss alot like in the 
1st game and still get pregnant?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:20:18 PM)<BR>
They have to play.<P>

<B>nerahdius</B> (Jan 22, 2004 6:20:31 PM)<BR>
does design mode, when used, affect a whole room or just a selected object? the 
screenshots put out make it seem that you have a few choices that affect all the furniture and flooring and wallpaper in the room<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:20:31 PM)<BR>
Just the selected object<P>

<B>ScarsYouGave</B> (Jan 22, 2004 6:21:04 PM)<BR>
will everything that i've seen in the preview videos be there? does the game actually look like those movie clips?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:21:04 PM)<BR>
Most videos are made using the game. only the E3 video was not.<P>

<B>Schweighsr</B> (Jan 22, 2004 6:21:47 PM)<BR>
Will Sims have a personal inventory, similar to what was added in &#8220;Hot Date&#8221;?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:21:48 PM)<BR>
Yes, but we might not show it in the UI.<P>

<B>ScarsYouGave</B> (Jan 22, 2004 6:21:58 PM)<BR>
will they still spin to change their clothing?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:21:58 PM)<BR>
Absolutely.<P>

<B>simmy2sky</B> (Jan 22, 2004 6:22:20 PM)<BR>
MaxisLUC Please!! Do sims actually have number ages like 16,23,35 or just life stages?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:22:20 PM)<BR>
They have stages and you know how far they are in their stage.<P>

<B>Deward</B> (Jan 22, 2004 6:23:33 PM)<BR>
With the new camera mode being so flexible will we now be able to look upwards towars 
the sky and will there be things visable in the sky such as clouds and the sun?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:23:33 PM)<BR>
Yes you can look upwards. In fact some sims like to look at the clouds.<P>

<B>simsmaster88</B> (Jan 22, 2004 6:23:57 PM)<BR>
Will there be like a meter that tells you how far along in each stage each sim is?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:23:57 PM)<BR>
yes<P>

<B>Guest</B> (Jan 22, 2004 6:24:08 PM)<BR>
Will we get sim figure versions of you and the entire Sims 2 Team when you ship The Sims 2?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:24:09 PM)<BR>
too many people.<P>

<B>Jeeds</B> (Jan 22, 2004 6:24:53 PM)<BR>
are there decorating themes, like a 80-ties theme which decorates the entire house, so 
you don't have to manually set the wallpaper, carpet and things?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:24:53 PM)<BR>
the collections organize things by genre. if you stay within a collection you can easily remodel a house.<P>

<B>Jay</B> (Jan 22, 2004 6:25:30 PM)<BR>
Will pregnant Sims tire more easily or get hungry faster than normal Sims?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:25:30 PM)<BR>
they show the usual signs of pregnancy...<P>

<B>Miss Tris</B> (Jan 22, 2004 6:25:55 PM)<BR>
Are you afraid of large groups Luc?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:25:55 PM)<BR>
No, I like my chats to be with 500+ users<P>

<B>simmy_dude</B> (Jan 22, 2004 6:26:28 PM)<BR>
will the diamond above the heads still change color to match the mood?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:26:28 PM)<BR>
Yes it does.<P>

<B>Sugar_and_Spice740</B> (Jan 22, 2004 6:26:50 PM)<BR>
Will we be able to to edit what we video tape and can we make more than one album also 
would we able to add title to our albums....thanks for anwering all of our annoying questions Luc..lol<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:26:50 PM)<BR>
yes you can edit the videos.<P>

<B>Guest</B> (Jan 22, 2004 6:27:35 PM)<BR>
Can you turn the ageing meter off certain people?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:27:35 PM)<BR>
you can control it at the house level<P>

<B>zockedi</B> (Jan 22, 2004 6:28:01 PM)<BR>
Will the "interests" a Sim can have be very different from the sims. Why don't you 
want to answer the question about how sim 2 personalities will be more defined than the original sims? Your're answering all the old already answered questions.<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:28:01 PM)<BR>
yes, the personalities are much more detailed and different.<P>

<B>Godziller101</B> (Jan 22, 2004 6:28:39 PM)<BR>
Can u put special effects in the videos?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:28:39 PM)<BR>
yes after the fact<P>

<B>simsstop_barry</B> (Jan 22, 2004 6:29:09 PM)<BR>
will the videos be edited within ts2 or with a external program like casie?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:29:09 PM)<BR>
more like video premiere. or window movie maker (free)<P>

<B>simmy doodle</B> (Jan 22, 2004 6:29:33 PM)<BR>
Will you always get pregnet when you "play"??<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:29:33 PM)<BR>
I guess I would have hundreds of kids then.<P>

<B>simmy2sky</B> (Jan 22, 2004 6:31:08 PM)<BR>
What kind of computer do you play The Sims 2 on, LUC?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:31:08 PM)<BR>
I have 3 I use. a 2Ghz laptop with a Radeon 9000. I 2Ghz Desktop and a 3Ghz desktop with ATI 9800 boards<P>

<B>speedreader</B> (Jan 22, 2004 6:31:28 PM)<BR>
Tell us about weddings.  Will sims get engaged, then have a ceremony with guests?  
Predetermined guests, or will you invite the people you want?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:31:28 PM)<BR>
Yes you will be able to invite Sims to the wedding<P>

<B>JaZzY</B> (Jan 22, 2004 6:31:44 PM)<BR>
Can a teen sim get pregnant?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:31:44 PM)<BR>
nope.<P>

<B>Godziller101</B> (Jan 22, 2004 6:32:18 PM)<BR>
Can you make something like home movies, that your sims can watch on their tv? Using the cameraman mode, of course.<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:32:18 PM)<BR>
I like that idea. The TVs will play any AVI. so you can make movies for your sims<P>

<B>shareallicu</B> (Jan 22, 2004 6:32:42 PM)<BR>
I never realized how much time goes into making such a cool game!  Are you Tired of the sims 2 yet Luc?!<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:32:42 PM)<BR>
I wish it was easier too<P>

<B>stony</B> (Jan 22, 2004 6:33:11 PM)<BR>
Will teenage boys go through stages of...errrmm..."self discovery"?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:33:11 PM)<BR>
Don't know if we can do that and stay T rated.<P>

<B>simsmaster88</B> (Jan 22, 2004 6:33:22 PM)<BR>
How is performance on the 2 GHz laptop with a Radeon 9000 GPU? Poor, fair, good, EXCELLENT? :)<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:33:22 PM)<BR>
Good<P>

<B>zockedi</B> (Jan 22, 2004 6:33:41 PM)<BR>
Will a jealous sim who comes to a wedding beable to cause a scene and interrrupt the 
wedding? Can a sim get cold feet and change his mind after getting engaged?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:33:41 PM)<BR>
YES<P>

<B>XuKano</B> (Jan 22, 2004 6:34:25 PM)<BR>
Will the tvs play non sim related AVIs?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:34:25 PM)<BR>
YES if you move them to the right folder. I think shortcuts work too. like for the MP3 playback<P>

<B>BCD</B> (Jan 22, 2004 6:34:44 PM)<BR>
If a married man has an affair and gets another woman pregnant, will his wife know 
naturally? Can he tell her? Or will she just have to find out through gossip?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:34:44 PM)<BR>
She will know only if she sees the event or other sims gossip about it.<P>

<B>kittykatnat</B> (Jan 22, 2004 6:34:57 PM)<BR>
Will an Nvidia Geforce FX 5200 128MB give me excellent video?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:34:57 PM)<BR>
yes it should<P>

<B>nathan7056</B> (Jan 22, 2004 6:35:30 PM)<BR>
How many real secounds will be a sim minute?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:35:30 PM)<BR>
A sim day should be about 15 minutes<P>

<B>sadiesladie</B> (Jan 22, 2004 6:35:48 PM)<BR>
what video games can you play on the tvs<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:35:48 PM)<BR>
SSX 3<P>

<B>BlonD</B> (Jan 22, 2004 6:36:02 PM)<BR>
what about radio features<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:36:02 PM)<BR>
it plays MP#s. you can control the play list<P>

<B>collisa21</B> (Jan 22, 2004 6:36:35 PM)<BR>
do sims have birthdays?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:36:35 PM)<BR>
Yes.<P>

<B>XuKano</B> (Jan 22, 2004 6:37:32 PM)<BR>
Will the Grim Reaper be nicer?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:37:32 PM)<BR>
Yes.<P>

<B>eendys</B> (Jan 22, 2004 6:37:59 PM)<BR>
soo.............hows life with Bella?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:37:59 PM)<BR>
She disappeared. I have not seen her since last time. I am kind of worried.<P>

<B>simmy2sky</B> (Jan 22, 2004 6:38:15 PM)<BR>
What else can be done with the couch besides nap and sit, come on Luc tell US!!<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:38:15 PM)<BR>
make out?<P>

<B>DrummaBabe26</B> (Jan 22, 2004 6:39:30 PM)<BR>
Will there be any new pre-made families living in the neighborhood? and if so, who are they?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:39:30 PM)<BR>
Yes. Many. I won't tell before we ship because it is part of the fun.<P>

<B>Monsieur Helm</B> (Jan 22, 2004 6:39:42 PM)<BR>
Luc, i have your bella, the price a free game :-P<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:39:42 PM)<BR>
Funny!<P>

<B>slipknot9877332</B> (Jan 22, 2004 6:39:54 PM)<BR>
In the screenshot where the teen got arrested, wat did she do!?!?!?!?!? please answer im going crazy! :)<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:39:54 PM)<BR>
Maybe she run out.<P>

<B>eman484</B> (Jan 22, 2004 6:40:07 PM)<BR>
I saw a pic of a sim girl on the phone holding a plate. Does this mean you can do 
alot of activites while on the phone?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:40:07 PM)<BR>
could be that or a bug!<P>

<B>Schweighsr</B> (Jan 22, 2004 6:40:46 PM)<BR>
Will we ever see Disabled Sims?  [I mean Sims in wheelchairs, or one that need canes/crutches to walk]<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:40:46 PM)<BR>
Disabled Sims is a really interesting issue. It is really tough to do in the game 
because they do so many things standing up.<P>

<B>Willnem</B> (Jan 22, 2004 6:41:28 PM)<BR>
Luc, what if we are actually Sims and just dont know it?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:41:28 PM)<BR>
I know<P>

<B>giants</B> (Jan 22, 2004 6:41:41 PM)<BR>
are there animals in the game<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:41:41 PM)<BR>
yes. In the rug.<P>

<B>ShocC</B> (Jan 22, 2004 6:42:06 PM)<BR>
What other types of objects will we be able to buy in the community lots, other than 
groceries? Will it be alot like Unleashed (vegetables etc.), or more like Hot Date (clothes etc.)?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:42:06 PM)<BR>
Both<P>

<B>chaseabryant</B> (Jan 22, 2004 6:42:46 PM)<BR>
Reflections or cabinets on a refridgerator in a screenshot, can they show up like that in gameplay mode?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:42:46 PM)<BR>
Reflections from shiny surfaces and mirror reflections are in the game.<P>

<B>shareallicu</B> (Jan 22, 2004 6:43:36 PM)<BR>
How does the Family Tree work?   Does it Keep track of ALL sims in that family or does it eventually "cap-Off"??<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:43:36 PM)<BR>
It really tries to keep track of all related Sims.<P>

<B>collisa21</B> (Jan 22, 2004 6:44:11 PM)<BR>
can sims see themselves in mirrors<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:44:11 PM)<BR>
yes<P>

<B>Enjoji</B> (Jan 22, 2004 6:45:03 PM)<BR>
Will a Sim's accessories, like glasses or hats, come off when they go to sleep or 
take a shower, or will they stay on like Sims1? Please answer?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:45:03 PM)<BR>
the sims do not shower with their hat.<P>

<B>alwayslamer247</B> (Jan 22, 2004 6:45:11 PM)<BR>
PLEASE ANSWER ME??????? Will teenager sims be able to cook?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:45:11 PM)<BR>
I believe so.<P>

<B>Guest</B> (Jan 22, 2004 6:45:23 PM)<BR>
do pregnant sims stay pregnant if aging mode is off?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:45:23 PM)<BR>
no. they have their baby.<P>

<B>Kassie</B> (Jan 22, 2004 6:46:15 PM)<BR>
Do you think there might ever be a sims 3/<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:46:15 PM)<BR>
and 4 5  6...<P>

<B>iluvsims</B> (Jan 22, 2004 6:46:19 PM)<BR>
how long will this chat last<P>

<B>MaxisLucky</B> (Jan 22, 2004 6:46:19 PM)<BR>
We've got another 15 minutes for this chat - it ends at 4:00 pm PST<P>

<B>ScottyoSim</B> (Jan 22, 2004 6:46:48 PM)<BR>
What happens when you don't pay the bills?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:46:48 PM)<BR>
I expect some repo.<P>

<B>the sims fan</B> (Jan 22, 2004 6:47:16 PM)<BR>
LUC PLEASE ANSWER ME can fires spread into different rooms?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:47:16 PM)<BR>
I think so. I did not check. I usually have the fire alarm, because the firefighter is cute.<P>

<B>zockedi</B> (Jan 22, 2004 6:48:17 PM)<BR>
INTERESTING QUESTION ALERT! If you create identical twins and give them the same personalities,  
but give them totally different life experiences, will their personalities end up dramatically different?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:48:17 PM)<BR>
yes. they will have lifes and that will drive them to be different sims<P>

<B>SimsStash</B> (Jan 22, 2004 6:48:46 PM)<BR>
Will servo be back?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:48:46 PM)<BR>
hmm. sorry about that. there was a lightning storm at Maxis last summer and servo did not make it.<P>

<B>l3aby_spaz</B> (Jan 22, 2004 6:48:55 PM)<BR>
will teens be able to have their first kiss with a teen of the same gender?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:48:55 PM)<BR>
yes<P>

<B>PianoRockRckr</B> (Jan 22, 2004 6:49:23 PM)<BR>
PLEASE ANSWER ME!! will the male sims have bachelor parties? complete with adult entertainers?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:49:23 PM)<BR>
I guess you are a custom content creator?<P>

<B>Eonly</B> (Jan 22, 2004 6:49:49 PM)<BR>
I've seen pictures of police all women, will there be policeMEN?!<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:49:49 PM)<BR>
Maybe.<P>

<B>UrkoSIMy</B> (Jan 22, 2004 6:50:14 PM)<BR>
if i fight and win will the girls love me more than the looser<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:50:14 PM)<BR>
except for the one who don't like bullies.<P>

<B>UrkoSIMy</B> (Jan 22, 2004 6:50:40 PM)<BR>
will there be french kiss Luc  :)<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:50:41 PM)<BR>
most kisses are french.<P>

<B>twistedhero</B> (Jan 22, 2004 6:51:03 PM)<BR>
Hi luc, Can same sex couples mix their DNA in sims 2?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:51:03 PM)<BR>
nope. we have not figured out that one yet<P>

<B>caramelcutie411</B> (Jan 22, 2004 6:51:13 PM)<BR>
If two teenage sims are in love, and one of them ages to an adult - 
will the teenage one still be in love with the adult?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:51:13 PM)<BR>
not for long<P>

<B>SimsStash</B> (Jan 22, 2004 6:51:34 PM)<BR>
Is it ture you said Maxis is working on SimCity 5?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:51:34 PM)<BR>
that one got me into real trouble.<P>

<B>zockedi</B> (Jan 22, 2004 6:51:49 PM)<BR>
What if a teen never GETS kissed? Will they still grow up?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:51:49 PM)<BR>
yes. like in real life (sight)<P>

<B>TigerGal210</B> (Jan 22, 2004 6:52:13 PM)<BR>
What are some of the new kisses?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:52:13 PM)<BR>
family kiss<P>

<B>XuKano</B> (Jan 22, 2004 6:52:42 PM)<BR>
Can an elderly sim marry an adult Sim?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:52:42 PM)<BR>
yes<P>

<B>GameMasterEvert_B</B> (Jan 22, 2004 6:52:56 PM)<BR>
There was said to be a mode where u can catch moments as if on a video camera. 
Can you shoot these movies in camera mode like you can with album pictures?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:52:56 PM)<BR>
yes.<P>

<B>l3aby_spaz</B> (Jan 22, 2004 6:53:22 PM)<BR>
Hey Luc! Will sims only be able to "play" on the bed? Cuz it would be really 
kinky if they could "play" on the kitchen counter or in the shower ;-)<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:53:22 PM)<BR>
I believe the hot tub is a cool place too.<P>

<B>Super_Blonde</B> (Jan 22, 2004 6:53:46 PM)<BR>
I know that adult sims and teenage sims cannot have romantic relationships, 
but can a teen have a crush on an adult sim?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:53:46 PM)<BR>
crush yes. more no.<P>

<B>simmy2sky</B> (Jan 22, 2004 6:54:00 PM)<BR>
Luc, how PROUD ARE YOU OF THE GAME? Is it turning out to your liking?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:54:00 PM)<BR>
I am soooo proud!<P>

<B>Chicky29</B> (Jan 22, 2004 6:54:09 PM)<BR>
MY TURN PLEASE!!! Will time be saved at home while our Sims visit other places?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:54:09 PM)<BR>
yes<P>

<B>Tentothaage</B> (Jan 22, 2004 6:54:33 PM)<BR>
PLEASE ANSWER ME  Will their be gothic teens, punk rock teens, and all the 
other styles of teens you see in real life?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:54:33 PM)<BR>
yes. we have provided enough clothing for that, and enough personality variations.<P>

<B>charmedgurl</B> (Jan 22, 2004 6:54:49 PM)<BR>
can two sims go in the shower at once, if their in love?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:54:49 PM)<BR>
I keep asking for that feature myself<P>

<B>simsmaster88</B> (Jan 22, 2004 6:55:17 PM)<BR>
Will certain events automatically be recorded on video? Like how pictures 
were taken automatically when a sim got married...<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:55:17 PM)<BR>
we are leaving it ot user control.<P>

<B>Dabuzz</B> (Jan 22, 2004 6:55:32 PM)<BR>
*sigh*... once again.. can the aging process be turned on and off during the game?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:55:32 PM)<BR>
yes at the house level, I already answered that.<P>

<B>JLD1217</B> (Jan 22, 2004 6:55:46 PM)<BR>
will personalities be more in depth than in the sims 1?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:55:46 PM)<BR>
ABSOLUTELY<P>

<B>robinu</B> (Jan 22, 2004 6:56:30 PM)<BR>
Can I pull you into the shower with me Luc?  ;-)<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:56:30 PM)<BR>
Maybe in Sims 3<P>

<B>La001</B> (Jan 22, 2004 6:56:48 PM)<BR>
will pregnant women have to buy maternity clothes or will their clothes just stretch?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:56:48 PM)<BR>
They get pregancy clothes automatically<P>

<B>MaxisKitty</B> (Jan 22, 2004 6:57:50 PM)<BR>
Luc is going to chat for an extra ten minutes since we had some technically difficulties<P>

<B>Eonly</B> (Jan 22, 2004 6:57:51 PM)<BR>
When you have more than one family living together, will they know what room 
is there's and where to sleep, eat and make food in their own kitchen, and how does the last name thing work, can you type more than one last name, I always had to use the apartement dwellers.<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:57:51 PM)<BR>
Sims have ownership to objects.<P>

<B>angel_101</B> (Jan 22, 2004 6:58:12 PM)<BR>
are the pregnacy clothes stylish?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:58:12 PM)<BR>
as much as in real life...<P>

<B>melle</B> (Jan 22, 2004 6:58:45 PM)<BR>
can toddlers leave the house if they're not being watched?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:58:45 PM)<BR>
no<P>

<B>simlova</B> (Jan 22, 2004 6:58:51 PM)<BR>
Can two sims messing with the same dude get pregnant at the same TIME?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:58:52 PM)<BR>
yes<P>

<B>SkegeeAce</B> (Jan 22, 2004 6:59:16 PM)<BR>
LUCCCCC PRETTY PRETTY PLEASE?! When sims divorce do they split their stuff and fight over kids?!<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:59:16 PM)<BR>
only one leaves<P>

<B>Obie</B> (Jan 22, 2004 6:59:48 PM)<BR>
PLEASE ANSWER! can you make apartment buildings and stuff like that?<P>

<B>MaxisLuc</B> (Jan 22, 2004 6:59:48 PM)<BR>
the neighborhoods are more suburbia than downtown<P>

<B>DestinyPacific</B> (Jan 22, 2004 7:00:07 PM)<BR>
Are there 3somes???<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:00:07 PM)<BR>
What are you talking about?<P>

<B>simfreak</B> (Jan 22, 2004 7:00:16 PM)<BR>
can you build balconies<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:00:16 PM)<BR>
yes<P>

<B>simsmaster88</B> (Jan 22, 2004 7:01:15 PM)<BR>
Will Sims have their own last names? Like if Will Wright moves in with Luc 
Barthelet, will Mr. Wright be known now as Will Barthelet, or will he still be known as Will Wright?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:01:15 PM)<BR>
I forgot the asnwer to that, but I know the Sims have last names now.<P>

<B>Seji</B> (Jan 22, 2004 7:01:36 PM)<BR>
Please! Is Free Will still an option you can turn on and off?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:01:36 PM)<BR>
yes<P>

<B>TS2_lover</B> (Jan 22, 2004 7:01:47 PM)<BR>
PLEASE  LUC???please answer.:-(will sims have fovourite tv shows?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:01:47 PM)<BR>
They do. per channel.<P>

<B>kittygirl</B> (Jan 22, 2004 7:02:03 PM)<BR>
Will there be covered porches, decks, etc?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:02:03 PM)<BR>
we have plenty of decks.<P>

<B>Ezrianna</B> (Jan 22, 2004 7:02:23 PM)<BR>
If both parents die what will happen to the kids?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:02:23 PM)<BR>
They will go to the social worker.<P>

<B>Coryashire</B> (Jan 22, 2004 7:02:39 PM)<BR>
PLEASE CONSIDER: how do you add ponds like in the nighborhood flythru?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:02:39 PM)<BR>
you can add them in community lots<P>

<B>teddy321</B> (Jan 22, 2004 7:02:50 PM)<BR>
PLEASE LUC ANSWER ME, THANKS FOR STAYING THE EXTRA TEN MINUTES! :) 
When the sims have sleepovers, do they bring sleeping bags, if not where do they sleep?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:02:50 PM)<BR>
they can use the regular beds.<P>

<B>SiM2FrEaK</B> (Jan 22, 2004 7:03:05 PM)<BR>
Could a guy have 5+ girls pregnant at the same time?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:03:05 PM)<BR>
yes. nice goals in life you have.<P>

<B>slipknot9877332</B> (Jan 22, 2004 7:03:16 PM)<BR>
How many channels are on the TV?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:03:16 PM)<BR>
4-5<P>

<B>Willnem</B> (Jan 22, 2004 7:03:31 PM)<BR>
can you use the telescope to spy on neighbors?i heard you could unofficially<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:03:31 PM)<BR>
yes. but don't tell/<P>

<B>missim</B> (Jan 22, 2004 7:03:40 PM)<BR>
Bonjour luc! J'aime les sims ! Je crois que je aimerais les sims deux aussi!!!<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:03:40 PM)<BR>
merci<P>

<B>jsz</B> (Jan 22, 2004 7:03:56 PM)<BR>
will a sim be able to watch tv, eat popcorn, and talk on the phone at the same time?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:03:56 PM)<BR>
not really. maybe in Sims 3<P>

<B>Nicky</B> (Jan 22, 2004 7:04:08 PM)<BR>
Can the social worker still magically escape if you wall her up?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:04:08 PM)<BR>
yes<P>

<B>zockedi</B> (Jan 22, 2004 7:04:34 PM)<BR>
HOW MUCH do sims GOSSIP? How much does this alter the course of events?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:04:34 PM)<BR>
yes they gossip a lot. and it does impact the game. they talk about things they have seen.<P>

<B>Pansina</B> (Jan 22, 2004 7:05:03 PM)<BR>
have you started planning sims 3?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:05:03 PM)<BR>
we will start one minute after we launch Sims 32<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:05:11 PM)<BR>
oops I meant Sims 2<P>

<B>495969</B> (Jan 22, 2004 7:05:27 PM)<BR>
Are there new things for the pool?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:05:27 PM)<BR>
Underwater camera?<P>

<B>Simlover85</B> (Jan 22, 2004 7:05:51 PM)<BR>
PLEASE LUC!!!!!!!!! Will there be a misery clown?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:05:51 PM)<BR>
no. been there, done that<P>

<B>John</B> (Jan 22, 2004 7:06:13 PM)<BR>
In one of the videos a guy works out for only a short time and becomes in 
shape, is it like that in the game?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:06:13 PM)<BR>
yes, but it takes more time.<P>

<B>2simornot2sim</B> (Jan 22, 2004 7:07:05 PM)<BR>
can you swim nude?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:07:05 PM)<BR>
I do all the time.<P>

<B>Willnem</B> (Jan 22, 2004 7:07:28 PM)<BR>
Can sims paint personal experiences with the easel?..i noticed a painting in a 
dinning room,of the same dinning room in one of the screen shots<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:07:28 PM)<BR>
yes the easel has more options for the very creative sims.<P>

<B>Puu</B> (Jan 22, 2004 7:07:45 PM)<BR>
When's your birthday, Luc? :D<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:07:45 PM)<BR>
Week after next<P>

<B>mooberry</B> (Jan 22, 2004 7:08:25 PM)<BR>
Please!!!! *sobs everywhere*  can sims kill each other?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:08:25 PM)<BR>
not directly, but I bet someone will find a way.<P>

<B>tberg75</B> (Jan 22, 2004 7:08:48 PM)<BR>
are the sims still silly and go around applauding the new lights? anything 
big new and exciting about build mode that you like luc?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:08:48 PM)<BR>
The pools are REALLY cool.<P>

<B>Chicky29</B> (Jan 22, 2004 7:09:01 PM)<BR>
Guess this is my last chance!! Will time be saved at home,as it does in 
The Sims while our Sims visit other places in Sims2?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:09:01 PM)<BR>
YES<P>

<B>Simlover85</B> (Jan 22, 2004 7:09:10 PM)<BR>
LAST QUESTION PLEASE!!! Will there be rodents and bugs?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:09:10 PM)<BR>
YES<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:09:26 PM)<BR>
5 more minutes<P>

<B>DML2</B> (Jan 22, 2004 7:09:48 PM)<BR>
what if  we take a picture of somebody's who is naked but is censored? 
in the painting/portrait, will it be censored or not? yes or no<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:09:48 PM)<BR>
who said you can do that?<P>

<B>Karynn</B> (Jan 22, 2004 7:10:06 PM)<BR>
Can you have an in-game sim customizing thing, like the vanity table on the console? 
By the way, Happy almost Birthday!!<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:10:06 PM)<BR>
YES<P>

<B>simmy doodle</B> (Jan 22, 2004 7:10:25 PM)<BR>
Can little kids pee in the pool<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:10:25 PM)<BR>
nobody does that!<P>

<B>simsmaster88</B> (Jan 22, 2004 7:11:07 PM)<BR>
Are sims more superficial in judgment? I mean, Betty Newbie could do much better 
than Bob...Why doesn't she get with a more attractive sim, like Marty or Bernie?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:11:07 PM)<BR>
Sims are way smarter, but even smart sims make poor dating decisions.<P>

<B>Jerabi</B> (Jan 22, 2004 7:11:44 PM)<BR>
Does the sims still pee blue?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:11:45 PM)<BR>
Yes. It looks better in the pool<P>

<B>Calisa</B> (Jan 22, 2004 7:12:35 PM)<BR>
Tell us something about the Sims 2 that no one will expect. Just one little secret. 
Come oooon.<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:12:35 PM)<BR>
you can bring the camera as low as 10 inches from the floor.<P>

<B>sheardtso</B> (Jan 22, 2004 7:12:56 PM)<BR>
Last time..... How will the sims be paid Daily or Weely<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:12:56 PM)<BR>
Daily<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:13:05 PM)<BR>
last question<P>

<B>chaseabryant</B> (Jan 22, 2004 7:14:59 PM)<BR>
What is that kid growing in the screenshot?<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:14:59 PM)<BR>
Little palm trees...<P>

<B>MaxisLuc</B> (Jan 22, 2004 7:15:11 PM)<BR>
Goodbye everyone. See you next time.<P>

<B>MaxisKitty</B> (Jan 22, 2004 7:15:15 PM)<BR>
Ok everyone that wraps up our time for today. Now Luc has to get back to making the game! 
Thank you all for coming!<P>

<B>MaxisDano</B> (Jan 22, 2004 7:15:20 PM)<BR>
Bye all!<P>

<B>MaxisLucky</B> (Jan 22, 2004 7:15:35 PM)<BR>
Thanks everyone!  Bye!!!<P>

<B>MaxisKitty</B> (Jan 22, 2004 7:15:46 PM)<BR>
Until Next Time....and see you on the boards<P>
</p>

<p><< <a href="chat.php">Return</a></p>
			    <td width="101"><img src="/images/pixel.gif" width="50" border="0"></td>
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
   <td align="center"><a href="http://www.maxis.com" target="_new"><img src="/images/footers/maxislogo.gif" width="86" height="50" hspace="15" border="0" alt="Maxis"></a><a href="http://www.thesims.com" target="_new"><img src="/images/footers/SimsMD_weblogo.gif" width="80" height="50" hspace="5" vspace="5" border="0" alt="The Sims&trade; Mega Deluxe"></a><a href="http://simcity.ea.com" target="_new"><img src="/images/footers/sc4_logo.gif" width="120" height="50" hspace="5" vspace="5" border="0" alt="SimCity&trade; 4"></a><a href="http://www.thesimsonline.com" target="_new"><img src="/images/footers/tsologo.gif" width="67" height="50" hspace="5" vspace="5" border="0" alt="The Sims Online&trade;"></a><a href="http://urbzsims.com" target="_new"><img src="/images/footers/urbz_logo.gif" width="87" height="50" hspace="5" vspace="5" border="0" alt="TheUrbz&trade;"></a><a href="http://thesims.ea.com/bustinout/" target="_new"><img src="/images/footers/simsbustinout_logo.gif" width="80" height="50" hspace="5" vspace="5" border="0" alt="The Sims&trade; Bustin' Out"></a><a href="http://www.ea.com" target="_new"><img src="/images/footers/eagames_logo.gif" width="50" height="50" hspace="15" border="0" alt="EA"></a></td>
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
