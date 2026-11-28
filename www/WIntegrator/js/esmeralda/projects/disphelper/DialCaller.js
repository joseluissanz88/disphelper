class DialCaller {

    constructor(phonecall = "", successcallback = null, errorcallback = null) {

        this.phonecall = phonecall;
        this.successcallback = successcallback;
        this.errorcallback = errorcallback;
    }

    setPhonecall(phonecall) {

        this.phonecall = phonecall;

    }

    getPhonecall() {

        return this.phonecall;

    }

    setSuccesscallback(successcallback) {

        this.successcallback = successcallback;

    }

    getSuccesscallback() {

        return this.successcallback;

    }

    setErrorcallback(errorcallback) {

        this.errorcallback = errorcallback;

    }

    getErrorcallback() {

        return this.errorcallback;

    }

    callPhone() {

        let  phone;
        let successresponse;
        let errorresponse;

        if (typeof (cordova) != "undefined") {
            phone = window.plugins.CallNumber;
            successresponse = this.successcallback;
            errorresponse = this.errorresponse;


            phone.callNumber(function (succes) {

                CallTrap.onCall(function (success) {



                    if (success.state == CallTrap.STATE.OFFHOOK) {

                        if (typeof (successcallback) == "function") {
                            succesresponse("OK");
                        }
                    }


                },
                        function (err) {
                            if (typeof (successcallback) == "function") {

                                errorresponse(err)
                            }
                        });

            }, function (err) {

                if (typeof (successcallback) == "function") {

                    errorresponse(err)
                }


            }, this.phonecall, true);

        }
    }

}
