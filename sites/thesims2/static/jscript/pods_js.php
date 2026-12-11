
/* globals: colors for page */
var page_background = "#747FC4"; /*background color for page*/
var private_light = "#CCC"; /*private bottom for rounded corners*/
var private_dark = "#AAA"; /*private top for rounded corners*/
var pod_light = "#9EA6E2"; /*pod bottom for rounded corners*/
var pod_dark = "#3A4A95"; /*pod top for rounded corners*/

/* ajax globals */
var queueLength = 4000; //action wait period in milliseconds, show-hide is half
var request;
var podStatus;
var queryString;   //will hold the POSTed data
var queuedState = 0; //nothing queued

/* window onload determined here instead of in the html body */
window.onload = function(){
		    //1st color: background color, 2nd color: pod color
	    Nifty("div.h3-title", "top");
	    Nifty("div.pod-body", "bottom");
		setQueryString("podForm");
}	


/* Initialize a request object that is already constructed.
 Parameters:
   reqType: The HTTP request type, such as GET or POST.
   url: The URL of the server program.
   isAsynch: Whether to send the request asynchronously or not. */
function initReq(reqType,url,isAsynch){
    /* Specify the function that will handle the HTTP response */
    request.onreadystatechange=handleResponse;
    request.open(reqType,url,isAsynch);
    /* Set the Content-Type header for a POST request */
    request.setRequestHeader("Content-Type",
            "application/x-www-form-urlencoded; charset=UTF-8");
    request.send(queryString);
}

/* Wrapper function for constructing a request object.
 Parameters:
  reqType: The HTTP request type, such as GET or POST.
  url: The URL of the server program.
  asynch: Whether to send the request asynchronously or not. */
function httpRequest(reqType,url,asynch){
    //Mozilla-based browsers
    if(window.XMLHttpRequest){
        request = new XMLHttpRequest(  );
    } else if (window.ActiveXObject){
        request=new ActiveXObject("Msxml2.XMLHTTP");
        if (! request){
            request=new ActiveXObject("Microsoft.XMLHTTP");
        }
    }
    //the request could still be null if neither ActiveXObject
    //initialization succeeded
    if(request){
        initReq(reqType,url,asynch);
    } else {
        alert("Your browser does not permit the use of all "+
              "of this application's features!");
    }
}


//checks for existence of function, used to determine if it's the simplified theme
function isFunction(funcName) {
	return funcName instanceof Function;
}


//generate query string automatically
function setQueryString(formID){
    queryString="";
    var frm = document.getElementById(formID);
    var numberElements =  frm.elements.length;
    for(var i = 0; i < numberElements; i++) {
        if(i < numberElements-1) {
            queryString += frm.elements[i].name+"="+
                           encodeURIComponent(frm.elements[i].value)+"&";
        } else {
            queryString += frm.elements[i].name+"="+
                           encodeURIComponent(frm.elements[i].value);
        }

    }
}


//event handler for XMLHttpRequest
function handleResponse(){
	try {
	    if(request.readyState == 4){
	        if(request.status == 200){
	        	//alert(queryString);
	        	$('serialized_sort').innerHTML = "Sim Page Updated" + " @ " + Date();
	        	
	        	/* clear the form */
	        	setQueryString("podForm");

    			queuedState = 0;
	          	//alert(request.responseText); //debugging of php
	        } else {
	            alert("A problem occurred with communicating between "+
	                  "the XMLHttpRequest object and the server program.");
	        }
	    }
	}
	catch (err) {
        alert(err.name);
        alert("It does not appear that the server "+
              "is available for this application. Please"+
              " try again very soon. \\nError: "+err.message);
    }
}



/*
   Adds an html hidden input field (dynamically created) to the given HTML form element.
   @param formElement the given HTML form element
   @param fieldName the name of the hidden input field
   @param fieldValue the (string) value of the hidden input field
*/
function addHiddenInputField(formElement, fieldName, fieldValue) {
   var inputElement = document.createElement("input");
   inputElement.setAttributeNode(createHtmlAttribute("type", "hidden"));
   inputElement.setAttributeNode(createHtmlAttribute("name", fieldName));
   inputElement.setAttributeNode(createHtmlAttribute("value", fieldValue));
   formElement.appendChild(inputElement);
   return;
}
/*
   Creates an html attribute.
   @param name the name of the attribute.
   @param value the (string) value of the attribute.
   @return the newly created html attribute
*/
function createHtmlAttribute(name, value) {
   var attribute = document.createAttribute(name);
   attribute.nodeValue = value;
   return attribute;
}


//toggle public - private status
function togglePrivate(id) {
	/* determine toggle based on h3 class */
	var pod = document.getElementById(id);
	var head = pod.getElementsByTagName("h3").item(0);
	if (head.className.indexOf("private") != -1) {
		toggle = 0;
	} else {
		toggle = 1;
	}
	
	/* toggle h3 class */
	toggleHeadClass(id);
	
	/* append hide to query string */
	queryString += "&hide[" + id + "]=" + toggle;
   
    if (queuedState == 0) {
    	/* do ajax action but wait 10 seconds*/
    	setTimeout('httpRequest("POST", "/mysimpage/change_pod_attributes.php", true)', (queueLength/2)); 	
    	queuedState = 1;
    } 
    return false;
}


//pod ordering
function orderPod() {
	//10 seconds before taking action
	if (queuedState == 0) {
		setTimeout('httpRequest("POST", "/mysimpage/change_pod_attributes.php", true)', queueLength);
		queuedState = 1;
	}
    return false;
}

//color comparison
function compareColor(xCol1, xCol2){
	if((xCol1.indexOf("#") != -1 && xCol2.indexOf("#") != -1) || 
	(xCol1.indexOf("rgb") != -1 && xCol2.indexOf("rgb") != -1)){
		return xCol1.toLowerCase() == xCol2.toLowerCase()
 	} else {
      	xCol1 = arguments[0];
      	xCol2 = arguments[1];
      	if(xCol1.indexOf("#") != -1)xCol1 = toRGBcolor(xCol1);
      	if(xCol2.indexOf("#") != -1)xCol2 = toRGBcolor(xCol2);
      	return xCol1.toLowerCase() == xCol2.toLowerCase()
    }
}


//to rgb color based from hex	
function toRGBcolor(color){
	varR = parseInt(color.substring(1,3), 16);
    varG = parseInt(color.substring(3,5), 16);
    varB = parseInt(color.substring(5,7), 16);
    return "rgb(" + varR + ", " + varG + ", " +  varB + ")";
}


//toggle pod status from private to public
function toggleHeadClass(id) {
	var pod = document.getElementById(id);
	var head = pod.getElementsByTagName("h3").item(0);
	podStatus = document.getElementById("show-hide-"+id);

		var rtop = document.getElementsBySelector('div#content1 div#' + id + ' b.rtop')[0];
	var rbottom = document.getElementsBySelector('div#content1 div#' + id + ' b.rbottom')[0];
		
	
	if (head.className.indexOf("private") != -1) {
					pod.className = "pod-public";
			head.className = "en";
			podStatus.innerHTML = "";
			for(var i = 0; i < head.childNodes.length; i++) {
				var image = head.childNodes[i]; 
				if (image.src.indexOf("heading.php") > 0) {
					image.src = image.src.replace("selector=h3.private_uni", "selector=h3.uni");
					image.src = image.src.replace("selector=h3.private_en", "selector=h3.en");
				}
			}
			} else {
					pod.className = "pod-private";
			head.className = "private_en";
			podStatus.innerHTML = "(hidden)";
			for(var i = 0; i < head.childNodes.length; i++) {
				var image = head.childNodes[i]; 
				if (image.src.indexOf("heading.php") > 0) {
					image.src = image.src.replace("selector=h3.uni", "selector=h3.private_uni");
					image.src = image.src.replace("selector=h3.en", "selector=h3.private_en");
				}
			}
			}
	return false;
}


//show any defined properties of the element
function showProperties(a) {
	var w = '';
	for (x in a) {
		if (a.x != undefined) {
			w += x + " = " + a.x + "\n";	
		}
	}
	alert(w);
}


//showing objects in comma separated list
function show(a) {
	str = '';
	for (i = 0; i != a.length; i++) {
		str = str + a[i].toString() + '\n';
	}
	alert(str);
}