var currenttoken;
var resturl;

function noop() {
    
        let ajaxobj;
        let counter=1;
        ajaxobj=new XMLHttpRequest();
        ajaxobj.open("GET",resturl + "Users/noop",true);
        ajaxobj.onreadystatechange=function() {
            
            if (ajaxobj.readyState==4) {
                if (ajaxobj.status==200) {
             
                    try {
                        currenttoken=JSON.parse(ajaxobj.responseText);
                        counter=1;           
                    }
                    catch(e) {                   
                        counter++;
                        if (counter>3) {
                            
                            currenttoken="";
                            
                        }
                    }
                }
                
                else if (ajaxobj.status==401 && counter<=3) {
                    
                    counter++;
                    
                }
                
                else {
                    currenttoken="";
                   
                }
                postMessage(currenttoken);
                if (currenttoken!="") {
                    
                    setTimeout(noop,60000);
                    
                    
                }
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
    
    setTimeout(noop,500);
};