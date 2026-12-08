// changes the section in the left navbar, also turns off selected button
function setLeftNav(xsNewSection) {
	 vsSelectedItem = parent.navbar.selectedItem;
	 if(xsNewSection != vsSelectedItem) {
		onInLeftNav(xsNewSection);
		offInLeftNav(vsSelectedItem);
		parent.navbar.selectedItem = xsNewSection;
	}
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
