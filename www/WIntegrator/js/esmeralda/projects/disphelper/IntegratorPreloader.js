"use strict"
class IntegratorPreloader extends Preloader {//class

    _noop() {
        let worker;
        let resturl;

        resturl = WIntegratorLogic.prototype.mainconfig.resturl;
        if (resturl.charAt(resturl.length - 1) != "/") {

            resturl = resturl + "/";

        }

        worker = new Worker('WIntegrator/js/esmeralda/projects/disphelper/NoopWoker.js');
        worker.onmessage = function (e) {


            let resturl;
            let user;

            if (e.data != undefined && e.data != null && e.data.trim() != "") {

                user = WIntegratorLogic.prototype.userconfig.getValue("user");
                user.token = e.data.trim();
                WIntegratorLogic.prototype.userconfig.setValue("user", user);
                WIntegratorLogic.prototype.userconfig.store();
            } else {
                alert(WIntegratorLogic.prototype.language.sessionexpired);
                WIntegratorLogic.closesession();

            }
        }

        worker.postMessage(JSON.stringify(new Array(WIntegratorLogic.prototype.userconfig.getValue("user").token, resturl)))

    }

    _currentuser() {


        let worker;
        let resturl;

        resturl = WIntegratorLogic.prototype.mainconfig.resturl;
        if (resturl.charAt(resturl.length - 1) != "/") {

            resturl = resturl + "/";

        }

        if (WIntegratorLogic.prototype.userconfig.getValue("user").role.id == 2 && typeof (cordova) != "undefined") {
            worker = new Worker('WIntegrator/js/esmeralda/projects/disphelper/CurrentUserWoker.js');
            worker.onmessage = function (e) {

                let json;
                let user;

                user = WIntegratorLogic.prototype.userconfig.getValue("user");


                if (e.data != undefined && e.data != null && typeof (e.data) == "object") {



                    json = e.data;
                    if (user.publichealtinfo.trim().toUpperCase() != json.publichealtinfo.trim().toUpperCase() && user.role.id == 2) {

                        user.publichealtinfo = json.publichealtinfo;
                        WIntegratorLogic.prototype.userconfig.setValue("user", user);
                        WIntegratorLogic.prototype.userconfig.store();
                        Notification.getInstance().createStickyAlert(0, WIntegratorLogic.prototype.language.medicalert, user.publichealtinfo);





                    }

                }
                worker.postMessage(JSON.stringify(new Array(WIntegratorLogic.prototype.userconfig.getValue("user").token, resturl)));

            }
            worker.postMessage(JSON.stringify(new Array(WIntegratorLogic.prototype.userconfig.getValue("user").token, resturl)))

        }
    }
    initintegrator(bang) {//initintegrator


        this._noop()
        this._currentuser();




    }//initintegrator

}//class
