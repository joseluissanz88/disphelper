var _startstop;
var _interval;

function intervalevent() {
    
    if (_startstop==true) {
        
        postMessage("");
        setTimeout(intervalevent,_interval);
    }
    
}


onmessage = function (e) {

    let data;
    data = JSON.parse(e.data);
    if (data[0] == "START") {
        
        _interval=data[1];
        _startstop = true;
        setTimeout(intervalevent,_interval);

    }
    else {
        
        _startstop=false;
    }


};