// changes the section in the left navbar, also turns off selected button
function setLeftNav(xsNewSection) { 
	//window.alert ( 'customizeon.src' );
	//MM_swapImage('Image1', '', '../images/local/abouton.gif', 1);
	//MM_swapImage('Image1', '', temp ,1);

/*	 if(parent.navbar != null) {
		 vsSelectedItem = parent.navbar.selectedItem;
		 if(xsNewSection != vsSelectedItem) {
			onInLeftNav(xsNewSection);
			offInLeftNav(vsSelectedItem);
			parent.navbar.selectedItem = xsNewSection;
		}
	}
*/
}

// used by both the top nav and the left nav
function rollMenuItem(imgName) {
	if(imgName != selectedItem)
		roll(imgName);
}

function offMenuItem(imgName) {
	if(imgName != selectedItem)
    	off(imgName);
}

function roll(imgName) {
   if (document.images)   
   		document.images[imgName].src = eval(imgName + "roll.src");
}

function off(imgName) {
	if (document.images)
			document.images[imgName].src = eval(imgName + "off.src");
}             

function on(imgName) {
	if (document.images)
			document.images[imgName].src = eval(imgName + "on.src");
}             

// changes the on and selected image and the selected variable
function navClick(imgName) {
	 if(imgName != selectedItem) {
		on(imgName);
		off(selectedItem);
		selectedItem = imgName;
	}
}

/////////////////////////////////////////////////////////////////////////////
//The following functions can only be called from the top or content frames, 
// not the left nav.
// turns off in the left nav bar
function offInLeftNav(imgName) {
	if (document.images) {
			//top.navbar.document.images[imgName].src = parent.navbar.eval(imgName + "off.src");
			parent.navbar.document.images[imgName].src = parent.navbar.eval(imgName + "off.src");
	}
	
}             

function onInLeftNav(imgName) {
	if (document.images)
			//top.navbar.document.images[imgName].src = parent.navbar.eval(imgName + "on.src");
			parent.navbar.document.images[imgName].src = parent.navbar.eval(imgName + "on.src");
}             

//////////////////////////////////////////////////////////////////////////////
// Meant to be called from the top level of a main section (i.e. - home/index.html, etc.
// Assumes all subsections are in own folder in main section and that the main page is 
// names index.html

// goes to a subsection of a main section. Changes left nav, and goes one level down
function goSubsection(xsMainSection, xsSubsection) {
	 vsSelectedItem = parent.navbar.selectedItem;
	 if(xsMainSection != vsSelectedItem) {
		onInLeftNav(xsMainSection);
		offInLeftNav(vsSelectedItem);
		parent.navbar.selectedItem = xsMainSection;
	}
	parent.content.location = "../" + xsMainSection + "/" + xsSubsection + "/index.html";
}



///////////////////////////////////////////////////////////////////////////////
//Macromedia generated functions for rollovers (new rollover engine)
<!--
function MM_showHideLayers() { //v3.0
  var i,p,v,obj,args=MM_showHideLayers.arguments;
  for (i=0; i<(args.length-2); i+=3) if ((obj=MM_findObj(args[i]))!=null) { v=args[i+2];
    if (obj.style) { obj=obj.style; v=(v=='show')?'visible':(v='hide')?'hidden':v; }
    obj.visibility=v; }
}

function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}
//-->

