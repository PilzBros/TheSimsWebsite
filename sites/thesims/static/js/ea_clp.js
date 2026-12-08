// EA Central Landing Page
// V 1.0
// Heavenspot 2011
// Sebastian Villa

var selectedCountry = null;
var pathImages = "images/";
var pathFlags = pathImages + "flags/";
var pathLogos = pathImages + "logos/";
var pathWText = pathImages + "welcome/"; 
var cookieName = "ea_clp";
var properties = new Array();
	
	properties.push({
		country: "us", 
		sims3: "http://www.thesims3.com",
		sims3console: "http://www.thesims3console.com", 
		medieval: "http://www.thesimsmedieval.com", 
		store: "http://store.thesims3.com"
		});
	
	properties.push({
		country: "uk", 
		sims3: "http://gb.thesims3.com",
		sims3console: "http://www.thesims3console.co.uk", 
		medieval: "http://www.thesimsmedieval.co.uk", 
		store: "http://gb.store.thesims3.com"
		});
		
	properties.push({
		country: "au", 
		sims3: "http://au.thesims3.com",
		sims3console: "http://www.thesims3console.com.au", 
		medieval: "", 
		store: "http://au.store.thesims3.com"
		});
		
	properties.push({
		country: "nz", 
		sims3: "http://nz.thesims3.com",
		sims3console: "http://www.thesims3console.co.nz", 
		medieval: "", 
		store: "http://nz.store.thesims3.com"
		});
		
	properties.push({
		country: "br", 
		sims3: "http://br.thesims3.com",
		sims3console: "http://www.thesims3console.com.br", 
		medieval: "", 
		store: "http://br.store.thesims3.com"
		});
	
	properties.push({
		country: "mx", 
		sims3: "",
		sims3console: "http://www.thesims3console.mx", 
		medieval: "", 
		store: ""
		});
	
	properties.push({
		country: "gr", 
		sims3: "http://el.thesims3.com",
		sims3console: "http://www.thesims3console.gr", 
		medieval: "", 
		store: "http://el.store.thesims3.com"
		});
		
	properties.push({
		country: "cz", 
		sims3: "http://cz.thesims3.com",
		sims3console: "http://www.thesims3console.cz", 
		medieval: "", 
		store: "http://cz.store.thesims3.com"
		});
		
	properties.push({
		country: "dk", 
		sims3: "http://dk.thesims3.com",
		sims3console: "http://www.thesims3console.dk", 
		medieval: "", 
		store: "http://dk.store.thesims3.com"
		});
		
	properties.push({
		country: "it", 
		sims3: "http://it.thesims3.com",
		sims3console: "http://www.thesims3console.it", 
		medieval: "http://www.thesimsmedieval.it", 
		store: "http://it.store.thesims3.com"
		});
		
	properties.push({
		country: "no", 
		sims3: "http://no.thesims3.com",
		sims3console: "http://www.thesims3console.no", 
		medieval: "", 
		store: "http://no.store.thesims3.com"
		});

	properties.push({
		country: "nl", 
		sims3: "http://nl.thesims3.com",
		sims3console: "http://www.thesims3console.nl", 
		medieval: "http://www.thesimsmedieval.nl", 
		store: "http://nl.store.thesims3.com"
		});
		
	properties.push({
		country: "be-du", 
		sims3: "http://be.thesims3.com",
		sims3console: "http://www.thesims3console.nl", 
		medieval: "http://www.thesimsmedieval.nl", 
		store: "http://be.store.thesims3.com"
		});
		
	properties.push({
		country: "be-fr", 
		sims3: "http://fr.thesims3.com",
		sims3console: "http://www.thesims3console.fr", 
		medieval: "http://www.thesimsmedieval.fr", 
		store: "http://fr.store.thesims3.com"
		});
	
	properties.push({
		country: "pl", 
		sims3: "http://pl.thesims3.com",
		sims3console: "http://www.thesims3console.pl", 
		medieval: "http://www.thesimsmedieval.pl", 
		store: "http://pl.store.thesims3.com"
		});
		
	properties.push({
		country: "pt", 
		sims3: "http://pt.thesims3.com",
		sims3console: "http://www.thesims3console.com.pt", 
		medieval: "", 
		store: "http://pt.store.thesims3.com"
		});
		
	properties.push({
		country: "ru", 
		sims3: "http://ru.thesims3.com",
		sims3console: "http://www.thesims3console.ru", 
		medieval: "http://www.thesimsmedieval.ru", 
		store: "http://ru.store.thesims3.com"
		});
		
	properties.push({
		country: "es", 
		sims3: "http://www.lossims3.com",
		sims3console: "http://www.lossims3consolas.com", 
		medieval: "http://www.lossimsmedieval.com", 
		store: "http://es.store.thesims3.com"
		});
		
	properties.push({
		country: "hu", 
		sims3: "http://hu.thesims3.com",
		sims3console: "http://www.thesims3console.hu", 
		medieval: "", 
		store: "http://hu.store.thesims3.com"
		});
		
	properties.push({
		country: "de", 
		sims3: "http://de.thesims3.com",
		sims3console: "http://www.thesims3console.de", 
		medieval: "http://www.thesimsmedieval.de", 
		store: "http://de.store.thesims3.com"
		});
		
	properties.push({
		country: "fi", 
		sims3: "http://fi.thesims3.com",
		sims3console: "http://www.thesims3console.fi", 
		medieval: "", 
		store: "http://fi.store.thesims3.com"
		});
	
	properties.push({
		country: "fr", 
		sims3: "http://fr.thesims3.com",
		sims3console: "http://www.thesims3console.fr", 
		medieval: "http://www.thesimsmedieval.fr", 
		store: "http://fr.store.thesims3.com"
		});
		
	properties.push({
		country: "at", 
		sims3: "http://at.thesims3.com", 
		sims3console: "", 
		medieval: "", 
		store: "http://at.store.thesims3.com"
		});
		
	properties.push({
		country: "ch", 
		sims3: "http://ch.thesims3.com", 
		sims3console: "", 
		medieval: "",
		store: "http://ch.store.thesims3.com"
		});
	
	properties.push({
		country: "se", 
		sims3: "http://se.thesims3.com",
		sims3console: "http://www.thesims3console.se", 
		medieval: "http://www.thesimsmedieval.se", 
		store: "http://se.store.thesims3.com"
		});
		
	properties.push({
		country: "jp", 
		sims3: "http://www.eajapan.co.jp/sims",
		sims3console: "", 
		medieval: "", 
		store: ""
		});
		
	properties.push({
		country: "cn", 
		sims3: "http://www.ea.com.cn/sims",
		sims3console: "", 
		medieval: "", 
		store: ""
		});
		
	properties.push({
		country: "tw", 
		sims3: "http://www.ea.com.tw/Products/Products_Info.aspx?ID=825",
		sims3console: "", 
		medieval: "", 
		store: ""
		});
		
	properties.push({
		country: "kr", 
		sims3: "http://www.ea.co.kr/sims",
		sims3console: "", 
		medieval: "", 
		store: ""
		});
		
	properties.push({
		country: "th", 
		sims3: "http://www.thesims3.com",
		sims3console: "", 
		medieval: "", 
		store: "http://store.thesims3.com"
		});

		
function flagOver(el){
	
	$(el).attr("src", pathFlags + "rollover/" + el.id + ".png");
	$("#welcomeWord").attr("src", pathWText + el.id + ".jpg");
	
	}

	
function flagOut(el){
	
	$(el).attr("src", pathFlags + el.id + ".png");
	$("#welcomeWord").attr("src", pathWText + selectedCountry.attr("id") + ".jpg");
	
	}

	
function flagClick(cid){
	
	var availableProperties = "";
	
	if(selectedCountry != null){
		
		$(selectedCountry).css("background-image", "none");
		
		}
	
	selectedCountry = $("#" + properties[cid].country);
	
	$(selectedCountry).css("background-image", "url(" + pathFlags + "rollover.png)");
	$("#welcomeWord").attr("src", pathWText + properties[cid].country + ".jpg");
	
	$('#simsLogo').hide();
	$("#simsLogo").attr("src", pathLogos + "sims/" + properties[cid].country + ".png");
	$('#simsLogo').fadeIn("slow");
	
	if(properties[cid].sims3 != ""){
		
		availableProperties += '<a href="' + properties[cid].sims3 + '" title="' + properties[cid].sims3.replace("http://", "") + '"><img src="' + pathLogos + 'sims3/' + properties[cid].country + '.png" alt="The Sims 3 logo" /></a>';
				
		}
		
	if(properties[cid].medieval != ""){
		
		availableProperties += '<a href="' + properties[cid].medieval + '" title="' + properties[cid].medieval.replace("http://", "") + '"><img src="' + pathLogos + 'medieval/' + properties[cid].country + '.png" alt="The Sims Medieval logo" /></a>';	
		
		}
		
	if(properties[cid].sims3console != ""){
		
		availableProperties += '<a href="' + properties[cid].sims3console + '" title="' + properties[cid].sims3console.replace("http://", "") + '"><img src="' + pathLogos + 'console/' + properties[cid].country + '.png" alt="The Sims 3 Console logo" /></a>';
		
		}
		
	if(properties[cid].store != ""){
		
		availableProperties += '<a href="' + properties[cid].store + '" title="' + properties[cid].store.replace("http://", "") + '"><img src="' + pathLogos + 'store/' + properties[cid].country + '.png" alt="The Sims 3 Console logo" /></a>';
		
		}
		
	setCookie(cookieName, cid, 365);
	
	$('#gameLogosHolder').hide();
	$("#gameLogosHolder").html(availableProperties);
	$('#gameLogosHolder').fadeIn("slow");
	
	}

		
function buildPage(){
	
	var preload = "";
	
	for(var i = 0; i < properties.length; i++){
		
		var flag = '<img width="50" height="50" id="' + properties[i].country + '" ';
			flag += 'onmouseover="flagOver(this)" ';
			flag += 'onmouseout="flagOut(this)" ';
			flag += 'onclick="flagClick(' + i + ')" ';
			flag += 'src="' + pathFlags + properties[i].country + '.png" ';
			flag += 'alt="' + properties[i].country.toUpperCase() + '" ';
			flag += 'title="' + properties[i].country.toUpperCase() + '" border="0" />';
		
		var flagLi = document.createElement("li");
			flagLi.id = "li_" + properties[i].country;
			flagLi.innerHTML = flag;
		
		preload += '<img src="' + pathFlags + "rollover/" + properties[i].country + '.png" />';
		preload += '<img src="' + pathWText + properties[i].country + '.jpg" />';
		preload += '<img src="' + pathLogos + "sims/" + properties[i].country + '.png" />';
		
		if(properties[i].sims3 != ""){
		
			preload += '<img src="' + pathLogos + 'sims3/' + properties[i].country + '.png" />';
					
			}
			
		if(properties[i].medieval != ""){
			
			preload += '<img src="' + pathLogos + 'medieval/' + properties[i].country + '.png" />';	
			
			}
		
		$("#navlist").append(flagLi);
		
		}
		
	$("#preload").html(preload);
	$("div.container").pngFix();	
	
	var cookie = getCookie(cookieName);
	
	if(cookie == ""){
		
		flagClick(0);
		
		}
		else{
			
			flagClick(parseInt(cookie));
			
			}
			
	$("#simsLogo").css('display', 'block');
	$("#welcomeWord").css('display', 'block');
	
	}
	
	
function setCookie(c_name, value, expiredays){
	
	var exdate = new Date();
	exdate.setDate(exdate.getDate() + expiredays);
	document.cookie = c_name + "=" + escape(value) + ((expiredays == null) ? "" : ";expires="+exdate.toUTCString());
	
	}
	
	
function getCookie(c_name){
	
	if(document.cookie.length > 0){
		
		var c_start = document.cookie.indexOf(c_name + "=");
		
		if (c_start != -1){
    		
			c_start = c_start + c_name.length + 1;
    		var c_end = document.cookie.indexOf(";", c_start);
    		
			if (c_end == -1){
				
				c_end=document.cookie.length;
    			
				}
				
			return unescape(document.cookie.substring(c_start, c_end));
    		
			}
  		}

	return "";
	
	}


$(document).ready(buildPage);