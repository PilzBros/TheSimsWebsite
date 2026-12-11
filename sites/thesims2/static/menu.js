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
	
		image1 = new Image();
		image1.src = "/images/button_community_blue.gif";
		
		image2 = new Image();
		image2.src = "/images/button_community_yellow.gif";
		
		//image3 = new Image();
		//image3.src = "/images/button_community_green.gif";
		
		image4 = new Image();
		image4.src = "/images/button_fansites_blue.gif";
		
		image5 = new Image();
		image5.src = "/images/button_fansites_yellow.gif";
		
		//image6 = new Image();
		//image6.src = "/images/button_fansites_green.gif";
		
		image7 = new Image();
		image7.src = "/images/button_chat_blue.gif";
		
		image8 = new Image();
		image8.src = "/images/button_chat_yellow.gif";
		
		//image9 = new Image();
		//image9.src = "/images/button_chat_green.gif";
		
		//image10 = new Image();
		//image10.src = "/images/button_webcam_blue.gif";
		
		//image11 = new Image();
		//image11.src = "/images/button_webcam_yellow.gif";
		
		//image12 = new Image();
		//image12.src = "/images/button_webcam_green.gif";
		
		image13 = new Image();
		image13.src = "/images/arrow_game_blue.gif";
		
		image14 = new Image();
		image14.src = "/images/arrow_game.gif";
		
		//image15 = new Image();
		//image15.src = "/images/arrow_game_green.gif";
		
