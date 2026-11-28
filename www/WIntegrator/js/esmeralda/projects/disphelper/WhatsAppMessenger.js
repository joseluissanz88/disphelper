class WhatsAppMessenger extends  MobileMessenger {

    constructor(config = array(), successcallback = null, errorcallback = null) {

        super();
        this.config = config;
        this.successcallback = successcallback;
        this.errorcallback = errorcallback;


    }

    setConfig(config) {

        this.config = config;

    }

    getConfig() {

        return this.config;

    }

    setSuccesscallback(successcallback) {

        this.successcallback = successcallback

    }
    getSuccesscallback() {

        return this.successcallback;

    }
    setErrorcallback(errorcallback) {

        this.errorcallback = errorcallback

    }
    getErrorcallback() {

        return this.errorcallback;

    }
    send(phone, message) {

        let successresponse;
        let errorresponse;
        let ajaxobj;
        let json;

        if (typeof (cordova) != "undefined") {
            successresponse = this.successcallback;
            errorresponse = this.errorcallback;
            json = new Object();
            json.phone = phone;
            json.body = message;
            json = JSON.stringify(json);
            ajaxobj = new XMLHttpRequest();
            ajaxobj.open('POST', 'https://api.chat-api.com/instance' + this.config['instance'] + '/message?token=' + this.config['token'], true);
            ajaxobj.onreadystatechange = function () {

                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 200) {

                        if (typeof (successresponse) == "function") {
                            successresponse(ajaxobj.responseText);
                        }

                    } else {


                        if (typeof (errorresponse) == "function") {
                            errorresponse(ajaxobj.responseText);
                        }


                    }
                }


            }
            ajaxobj.setRequestHeader("Content-type", "application/json"),
                    ajaxobj.send(json);

        }
    }

}
