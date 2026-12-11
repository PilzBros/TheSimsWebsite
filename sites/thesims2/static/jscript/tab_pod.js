function switchTabb (tab, state, section) {
	if (tab!=tabbSelect)
		document.images[tab].src = "/images/"+section+"/tab/"+tab+"_"+state+".gif";
}

function changeNav (tab, section){
	if (tab==tabbSelect) return;
	document.images[tabbSelect].src = "/images/"+section+"/tab/"+tabbSelect+"_off.gif";
	document.images[tab].src = "/images/"+section+"/tab/"+tab+"_on.gif";

	var divName;
	tabbSelect = tab;
	var dvar = "nav_"+tab;

	var divTags =  document.getElementsByTagName("div")  ;
	for (var i = 0; i < divTags.length ; i++)	{
		divName = divTags[i].id;
		
		if (divName.substring(0, 3)=="nav") {
			poppedLayer=document.getElementById(divName);
			poppedLayer.style.visibility = "hidden";
			}

	} 
	
	poppedLayer=document.getElementById(dvar);
	poppedLayer.style.visibility = "visible";
}


function scrollTab (section, dir){
	document.images[tabbSelect].src = "/images/"+section+"/tab/"+tabbSelect+"_off.gif";
	ctab=tabPos[tabbSelect];
	ntab=ctab+dir;
	if (ntab>ntabs) ntab=0;
	if (ntab<0) ntab=ntabs;
	//alert(ntab);

	tab = tabs[ntab];
	
	document.images[tab].src = "/images/"+section+"/tab/"+tab+"_on.gif";

	var divName;
	tabbSelect = tab;
	var dvar = "tabb_"+tab;

	var divTags =  document.getElementsByTagName("div")  ;
	for (var i = 0; i < divTags.length ; i++)	{
		divName = divTags[i].id;
		
		if (divName.substring(0, 7)=="tabb") {
			poppedLayer=document.getElementById(divName);
			poppedLayer.style.visibility = "hidden";
			}

	} 
	
	poppedLayer=document.getElementById(dvar);
	poppedLayer.style.visibility = "visible";
}