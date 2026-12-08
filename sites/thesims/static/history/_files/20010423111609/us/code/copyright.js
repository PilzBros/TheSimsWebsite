//
function showCopyright(xiNum) {
       vsThePath = "";
       
       for(i=0;i<xiNum;i++) {
       		vsThePath = vsThePath + "../";
       }

       //vsTheURL = vsThePath + "home/copyright.html";
//       window.open(vsTheURL,"TheSims","toolbar=no,location=no,status=no,menubar=no,scrollbars=no,width=300,height=150,resizable=no");
       vsTheURL = "http://www.ea.com/global/legal/legalnotice.jsp";
       //window.open(vsTheURL,"EALegal","toolbar=yes,location=yes,status=yes,menubar=yes,scrollbars=yes,width=740,height=450,resizable=yes");
       window.open(vsTheURL,"EALegal");
}
