class SMSMessenger extends  MobileMessenger {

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
        if (typeof (cordova) != "undefined") {
            sms.send(phone, message, this.config, this.successcallback, this.errorcallback);
        }
    }
}
