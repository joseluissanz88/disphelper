function checkES6support() {

    "use strict";
    var retval;
    retval=false;    
    if (typeof Symbol != "undefined") {
        
        
        try {
       
            eval("class Foo {}");
            eval("var bar = (x) => x+1");
            eval("function testrest(...x){};testrest(...new Array(1,2,3));")
            retval=true;
        } catch (e) {

            
        }
    
        
      }
    
      return retval;


}
if (checkES6support()) {

document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/bussines/AJAXObj.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/bussines/CheckFeatures.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/bussines/WIntegratorLogic.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/exceptions/NoValidValueException.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/exceptions/PreLoaderException.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/exceptions/LoadinglanguageException.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/exceptions/ConfigFileNovalidException.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/exceptions/OperationNotWorkException.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/exceptions/AppNoValidException.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/exceptions/LoadAppException.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/apps/Preloader.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/apps/AppsContext.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/apps/IntegratorConfigPanel.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/bussines/IntegratorAppsContext.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/bussines/Cookies.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/bussines/Language.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/bussines/ProcessConfigFile.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/bussines/UserConfig.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/WIntegrator/apps/IntegratorApp.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/Notification.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/TTSJS.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/DialCaller.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/MobileMessenger.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/WhatsAppMessenger.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/SMSMessenger.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/MobileMessengerFactory.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/ReverseGeodecode.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/GeoDecodeDTO.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/JSTimer.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/JSTimerInterface.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/js/esmeralda/projects/disphelper/JSTimerWorker.js\">\n");
document.write("</script>\n");
document.write("<link rel=\"stylesheet\" type=\"text/css\" href=\"WIntegrator/vendor/bootstrap/css/bootstrap.min.css\">\n");
document.write("<script src=\"WIntegrator/vendor/jquery/jquery-3.4.0.min.js\">\n");
document.write("</script>\n");
document.write("<script src=\"WIntegrator/vendor/bootstrap/js/bootstrap.js\">\n");
document.write("</script>\n");
document.write("<link rel=\"stylesheet\" type=\"text/css\" href=\"WIntegrator/vendor/DataTables/datatables.css\">\n");
document.write("<script src=\"WIntegrator/vendor/DataTables/datatables.js\">\n");
document.write("</script>\n");






}
else{

    window.onload = initpage;

    function initpage() {
        var tagbody
        tagbody = document.getElementsByTagName("body");
        if (tagbody != undefined && tagbody != null && tagbody.length >= 1) {
    
    
    
            tagbody[0].innerHTML = "Browser is not valid"
    
    
    
    
        }
        else {
    
            alert("Browser is not valid");
    
    
        }
    
    }


}
