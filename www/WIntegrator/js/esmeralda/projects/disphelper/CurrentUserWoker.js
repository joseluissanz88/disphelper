var resturl;
var currenttoken;
function currentuser() {
    
        let ajaxobj;
        ajaxobj=new XMLHttpRequest();
        ajaxobj.open("GET",resturl + "Users/currentUser",true);
        ajaxobj.onreadystatechange=function() {
            let currentuser="";
            
            if (ajaxobj.readyState==4) {
                if (ajaxobj.status==200) {
                    
                    try {
                        currentuser=JSON.parse(ajaxobj.responseText);
                        
                    }
                    catch(e) {
                        //currentuser="";
                        
                    }
                }
                else {
                    //currentuser="";
                    
                    
                }
                postMessage(currentuser);

            }
            
            
        }
        ajaxobj.setRequestHeader("Authorization","Bearer: " + currenttoken)
        ajaxobj.send();
        


    
    
}


onmessage = function (e) {

    let data;
    data=JSON.parse(e.data);
    
    currenttoken=data[0]
    resturl=data[1]
    
    setTimeout(currentuser,500);
};