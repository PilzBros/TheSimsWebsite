
<!-- START OF SmartSource Data Collector TAG -->
<!-- Copyright 2002 NetIQ Corporation -->
<!-- V6.0a -->
<!-- $DateTime: 2003/03/30 13:47:08 $ -->
<!-- $Revision: 1.7 $ -->

// SET VARIABLES / OBJECTS

var gImages=new Array;
var DCS=new Object();
var WT=new Object();
var DCSext=new Object();

var gDomain="webtrends.blocmedia.net";
//var gDomain="bloc1.positive-dedicated.net";
var gDcsId="dcsg81q1gvg48ta6p2x7em2q8_2q2b";
var gIndex=0;

// SET DOMAIN
if (gDcsId==""){
	var gTagPath=gDomain;
}
else{
	var gTagPath=gDomain+"/"+gDcsId;
}

// SET DCS OBJECT PROPERTIES
function dcsVar(){
	var dCurrent=new Date();
	WT.tz=dCurrent.getTimezoneOffset()/60*-1;
	WT.bh=dCurrent.getHours();
	WT.ul=navigator.appName=="Netscape"?navigator.language:navigator.userLanguage;
	if (typeof(screen)=="object"){
		WT.cd=screen.colorDepth;
		WT.sr=screen.width+"x"+screen.height;
	}
	if (typeof(navigator.javaEnabled())=="boolean"){
		WT.jo=navigator.javaEnabled()?"Yes":"No";
	}
	WT.ti=document.title;
	WT.js="Yes";
	if (typeof(gVersion)!="undefined"){
		WT.jv=gVersion;
	}
	//WT.sp="@@SPLITVALUE@@";
	//DCS.dcsuri=window.location.pathname;
	DCS.dcsqry=window.location.search;
	if (window.metagenrefferer) {
		DCS.dcsref=unescape(window.metagenrefferer);
	}
	else if ((window.document.referrer!="")&&(window.document.referrer!="-")){
		if (!(navigator.appName=="Microsoft Internet Explorer"&&parseInt(navigator.appVersion)<4)){
			DCS.dcsref=window.document.referrer;
		}
	}
	DCS.dcssip=window.location.hostname;
	DCS.dcsdat=dCurrent.getTime();
}

// GET DATA NAME/VALUE PAIR
function A(N,V){
	return "&"+N+"="+escape(V);
}

// CREATE WEBTRENDS IMAGE
function dcsCreateImage(dcsSrc){
	if (document.images){
		gImages[gIndex]=new Image;
		gImages[gIndex].src=dcsSrc;
		gIndex++;
	}
	else{
		document.write('<IMG BORDER="0" NAME="DCSIMG" WIDTH="1" HEIGHT="1" SRC="'+dcsSrc+'">');
	}
}

// EXTRACT META DATA AND SET TO DCS OBJECT PROPERTIES
function dcsMeta(){
	var myDocumentElements;
	if (document.all){
		myDocumentElements=document.all.tags("meta");
	}
	else if (document.documentElement){
		myDocumentElements=document.getElementsByTagName("meta");
	}
	if (typeof(myDocumentElements)!="undefined"){
		for (var i=1;i<=myDocumentElements.length;i++){
			myMeta=myDocumentElements.item(i-1);
			if (myMeta.name){
				if (myMeta.name.indexOf('WT.')==0){
					WT[myMeta.name.substring(3)]=myMeta.content;
				}
				else if (myMeta.name.indexOf('DCSext.')==0){
					DCSext[myMeta.name.substring(7)]=myMeta.content;
				}
				else if (myMeta.name.indexOf('DCS.')==0){
					DCS[myMeta.name.substring(4)]=myMeta.content;
				}
			}
		}
	}
}

// COMPILE WEBTRENDS IMAGE SRC
function dcsTag(TagImage, flashVer){
	var P="http"+(window.location.protocol.indexOf('https:')==0?'s':'')+"://"+TagImage+"/dcs.gif?";
	for (N in DCS){
		if (DCS[N]) {
			P+=A(N,DCS[N]);
		}
	}
	for (N in WT){
		if (WT[N]) {
			P+=A("WT."+N,WT[N]);
		}
	}
	for (N in DCSext){
		if (DCSext[N]) {
			P+=A(N,DCSext[N]);
		}
	}
	if (P.length>2048&&navigator.userAgent.indexOf('MSIE')>=0){
		P=P.substring(0,2040)+"&WT.tu=1";
	}
	P+="&flashversion="+flashVer;
	dcsCreateImage(P);
}

function wtTrackerFlash(pathComp, contGroup, contScene, lang, country, flashVer){
	dcsVar(); // SET PROPERTIES
	dcsMeta(); // EXTRACT META DATA AND SET OBJECT PROPERTIES

	DCS.dcsuri = pathComp;
	WT.cg_n = contGroup;
	WT.cg_s = contScene;
	WT.sony_lang = lang;
	WT.sony_country = country;

	// COMPILE URL
	dcsTag(gTagPath, flashVer); 
}
