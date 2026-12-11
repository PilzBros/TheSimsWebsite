// Popup Scripts
	
function hidediv() {
	for (i = 0; i < arguments.length; i++) {
	
		var e = arguments[i];  
		
		if (e) {
		
			if (document.getElementById) { // DOM3 = IE5, NS6
				document.getElementById(e).style.visibility = 'hidden';
			}
			else {
					if (document.layers) { // Netscape 4
					document.e.visibility = 'hidden';
					}
					else { // IE 4
					document.all.e.style.visibility = 'hidden';
					}
			}
		}
		
	}
}

function showdiv() {
	for (i = 0; i < arguments.length; i++) {
	
		var e = arguments[i];  
		
		if (e) {
		
			if (document.getElementById) { // DOM3 = IE5, NS6
				document.getElementById(e).style.visibility = 'visible';

			}
			else {
					if (document.layers) { // Netscape 4
					document.e.visibility = 'visible';

					}
					else { // IE 4
					document.all.e.style.visibility = 'visible';

					}
			}
		}
		
	}
}
