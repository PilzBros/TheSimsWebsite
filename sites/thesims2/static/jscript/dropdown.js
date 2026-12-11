/***********************************************
* AnyLink Drop Down Menu- © Dynamic Drive (www.dynamicdrive.com)
* This notice MUST stay intact for legal use
* Visit http://www.dynamicdrive.com/ for full source code
***********************************************/

//Contents for menu 1
var menu1=new Array()



//Contents for menu 2
var menu2=new Array()


//Contents for menu 3, and so on
var menu3=new Array()
menu3[0]='<a href="/exchange/search.php?asset_type=sim&pid=Exchange_sims">Sims</a>'
menu3[1]='<a href="/exchange/search.php?asset_type=lot&pid=Exchange_lots">Lots</a>'
menu3[2]='<a href="/exchange/search.php?asset_type=pet&pid=Exchange_pets">Pets</a>'
menu3[3]='<a href="/exchange/search.php?asset_type=story&pid=Exchange_stories">Stories</a>'
menu3[4]='<a href="/exchange/search.php?asset_type=object&pid=Exchange_objects">Objects</a>'
	
var menu4=new Array()

var menu5=new Array()
menu5[0]='<a href="/getcoolstuff/index.php?pid=GetCoolStuff_Neighborhoods">Neighborhoods</a>'
menu5[1]='<a href="/games/index.php?pid=GetCoolStuff_Games">Games</a>'
menu5[2]='<a href="/getcoolstuff/music.php?pid=GetCoolStuff_music">Music</a>'
menu5[3]='<a href="/getcoolstuff/postcards.php?pid=GetCoolStuff_postcards">Postcards</a>'
menu5[4]='<a href="/getcoolstuff/index.php?pid=GetCoolStuff">More...</a>'

var menu6=new Array()
menu6[0]='<a href="/community/movies/index.php?pid=Community_movies">Machinima</a>'
menu6[1]='<a href="/community/lolsims/index.php?pid=Community_lolsims">LOLSims</a>'
menu6[2]='<a href="/community/bbs/index.php?pid=Community_bbs">Forum (BBS)</a>'
menu6[3]='<a href="/community/bbs_faq.php?pid=Community_bbsfaq">Forum FAQ</a>'
menu6[4]='<a href="/community/index.php?pid=Community">More...</a>'
	
var menu7=new Array()
menu7[0]='<a href="/mysimpage/index.php?pid=MySims">View</a>'	
menu7[1]='<a href="/mysimpage/account.php?pid=MySims_manage">Manage</a>'	

var menu8=new Array()
menu8[0]='<a href="/search/index.php">Sims</a>'	
menu8[1]='<a href="/search/index.php">Lots</a>'	
menu8[2]='<a href="/search/index.php">Objects</a>'	
menu8[3]='<a href="/search/index.php">Pets</a>'		

var menu9=new Array()
menu9[0]='<a href="/help/index.php?pid=Help_tutorials">Tutorials</a>'	
menu9[1]='<a href="/update/index.php">Patches</a>'	
menu9[2]='<a href="http://easims.custhelp.com">Tech Support</a>'	
menu9[3]='<a href="/help/index.php">More...</a>'

var menu10=new Array()
menu10[0]='<a href="http://www.thesims3.com">TheSims3.com</a>'
	


var menuwidth='120px' //default menu width
var menubgcolor='347CD1'  //menu bgcolor
var disappeardelay=250  //menu disappear speed onMouseout (in miliseconds)
var hidemenu_onclick="yes" //hide menu when user clicks within menu?

/////No further editting needed

var ie4=document.all
var ns6=document.getElementById&&!document.all

if (ie4||ns6)
document.write('<div id="dropmenudiv" style="visibility:hidden;width:'+menuwidth+';background-color:'+menubgcolor+'" onMouseover="clearhidemenu()" onMouseout="dynamichide(event)"></div>')

function getposOffset(what, offsettype){
var totaloffset=(offsettype=="left")? what.offsetLeft : what.offsetTop;
var parentEl=what.offsetParent;
while (parentEl!=null){
totaloffset=(offsettype=="left")? totaloffset+parentEl.offsetLeft : totaloffset+parentEl.offsetTop;
parentEl=parentEl.offsetParent;
}
return totaloffset;
}


function showhide(obj, e, visible, hidden, menuwidth){
if (ie4||ns6)
dropmenuobj.style.left=dropmenuobj.style.top="-500px"
if (menuwidth!=""){
dropmenuobj.widthobj=dropmenuobj.style
dropmenuobj.widthobj.width=menuwidth
}
if (e.type=="click" && obj.visibility==hidden || e.type=="mouseover")
obj.visibility=visible
else if (e.type=="click")
obj.visibility=hidden
}

function iecompattest(){
return (document.compatMode && document.compatMode!="BackCompat")? document.documentElement : document.body
}

function clearbrowseredge(obj, whichedge){
var edgeoffset=0
if (whichedge=="rightedge"){
var windowedge=ie4 && !window.opera? iecompattest().scrollLeft+iecompattest().clientWidth-15 : window.pageXOffset+window.innerWidth-15
dropmenuobj.contentmeasure=dropmenuobj.offsetWidth
if (windowedge-dropmenuobj.x < dropmenuobj.contentmeasure)
edgeoffset=dropmenuobj.contentmeasure-obj.offsetWidth
}
else{
var topedge=ie4 && !window.opera? iecompattest().scrollTop : window.pageYOffset
var windowedge=ie4 && !window.opera? iecompattest().scrollTop+iecompattest().clientHeight-15 : window.pageYOffset+window.innerHeight-18
dropmenuobj.contentmeasure=dropmenuobj.offsetHeight
if (windowedge-dropmenuobj.y < dropmenuobj.contentmeasure){ //move up?
edgeoffset=dropmenuobj.contentmeasure+obj.offsetHeight
if ((dropmenuobj.y-topedge)<dropmenuobj.contentmeasure) //up no good either?
edgeoffset=dropmenuobj.y+obj.offsetHeight-topedge
}
}
return edgeoffset
}

function populatemenu(what){
if (ie4||ns6)
dropmenuobj.innerHTML=what.join("")
}


function dropdownmenu(obj, e, menucontents, menuwidth){
if (window.event) event.cancelBubble=true
else if (e.stopPropagation) e.stopPropagation()
clearhidemenu()
dropmenuobj=document.getElementById? document.getElementById("dropmenudiv") : dropmenudiv
populatemenu(menucontents)

if (ie4||ns6){
showhide(dropmenuobj.style, e, "visible", "hidden", menuwidth)
dropmenuobj.x=getposOffset(obj, "left")
dropmenuobj.y=getposOffset(obj, "top")
dropmenuobj.style.left=dropmenuobj.x-clearbrowseredge(obj, "rightedge")+"px"
dropmenuobj.style.top=dropmenuobj.y-clearbrowseredge(obj, "bottomedge")+obj.offsetHeight+"px"
}

return clickreturnvalue()
}

function clickreturnvalue(){
if (ie4||ns6) return false
else return true
}

function contains_ns6(a, b) {
while (b.parentNode)
if ((b = b.parentNode) == a)
return true;
return false;
}

function dynamichide(e){
if (ie4&&!dropmenuobj.contains(e.toElement))
delayhidemenu()
else if (ns6&&e.currentTarget!= e.relatedTarget&& !contains_ns6(e.currentTarget, e.relatedTarget))
delayhidemenu()
}

function hidemenu(e){
if (typeof dropmenuobj!="undefined"){
if (ie4||ns6)
dropmenuobj.style.visibility="hidden"
}
}

function delayhidemenu(){
if (ie4||ns6)
delayhide=setTimeout("hidemenu()",disappeardelay)
}

function clearhidemenu(){
if (typeof delayhide!="undefined")
clearTimeout(delayhide)
}

if (hidemenu_onclick=="yes")
document.onclick=hidemenu
