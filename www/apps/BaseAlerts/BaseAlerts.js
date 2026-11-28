"use strict"

class AvalaibleNetworks {

    constructor(name = "", mac = "", type = 1) {


        this._name = name;
        this._mac = mac;
        this._type = type;
    }

    setName(name) {

        this._name = name;
    }

    getName() {

        return this._name;
    }

    setMac(mac) {

        this._mac = mac;
    }

    getMac() {

        return this._mac;
    }

    setType(type) {

        this._type = type;
    }

    getType() {

        return this._type;
    }

}
AvalaibleNetworks.prototype.BLUETOOTH = 1;
AvalaibleNetworks.prototype.WIFI = 2;
class DeadManButton {

    getAvalaibleNetworks() {

    }
    setSuccessCallback(success) {

    }
    getSuccessCallback() {

    }
    setErrorCallback(error) {

    }
    getErrorCallback() {

    }
    connect(networkname) {

    }
    connectByMac(networkmac) {

    }

    listenAlert() {


    }
    disconnect() {


    }
}


class DeadManButtonImpl extends DeadManButton {

    constructor() {
        super();
        this._successcallback = null;
        this._errorcallback = null;
        this._connect = false;
    }

    getAvalaibleNetworks() {
        let successevt;
        let errorevt;
        successevt = this._successcallback;
        errorevt = this._errorcallback;
        bluetoothSerial.discoverUnpaired(function (success) {


            let retval;
            retval = new Array();
            for (var i = 0; i < success.length; i++) {


                retval[i] = new AvalaibleNetworks(success[i].name, success[i].address, AvalaibleNetworks.BLUETOOTH);
            }

            if (typeof (successevt) == "function") {

                successevt(retval, "SCAN");
            }




        }, function (error) {

            if (typeof (errorevt) == "function") {

                errorevt(error, "SCAN");
            }


        });
    }
    setSuccessCallback(successcallback) {

        this._successcallback = successcallback;
    }
    getSuccessCallback() {

        return this._successcallback;
    }
    setErrorCallback(errorcallback) {

        this._errorcallback = errorcallback;
    }
    getErrorCallback() {

        return this._errorcallback;
    }

    connect(networkname) {


        let currentobj;
        let successevt;
        let errorevt;
        currentobj = this;
        successevt = this._successcallback;
        errorevt = this._errorcallback;
        this.disconnect();
        bluetoothSerial.discoverUnpaired(function (success) {


            let mac;
            let i;
            mac = "";
            i = 0;
            while (i < success.length && mac.trim() == "") {


                if (success[i].name == networkname.trim()) {

                    mac = success[i].address.trim();
                }
                i++;
            }

            if (mac != "") {

                currentobj.connectByMac(mac);
            } else {

                if (typeof (errorevt) == "function") {

                    errorevt("Network name  not found", "CONNECT");
                }


            }



        }, function (error) {

            if (typeof (errorevt) == "function") {

                errorevt(error, "SCAN");
            }


        });
    }
    connectByMac(networkmac) {

        let currentobj;
        let successevt;
        let errorevt;
        currentobj = this;
        successevt = this._successcallback;
        errorevt = this._errorcallback;
        this.disconnect();
        bluetoothSerial.connect(networkmac, function (success) {

            if (typeof (successevt) == "function") {

                currentobj._connect = true;
                successevt("OK", "CONNECT");
            }


        }, function (error) {

            if (typeof (errorevt) == "function") {

                errorevt(error, "CONNECT");
            }
        });
    }

    listenAlert() {

        let successevt;
        let errorevt;
        successevt = this._successcallback;
        errorevt = this._errorcallback;
        if (this._connect == true) {


            bluetoothSerial.subscribe("\n", function (success) {

                if (success.trim().toUpperCase() == "ALERT") {

                    bluetoothSerial.write("OK\n");
                    if (typeof (successevt) == "function") {

                        successevt("OK", "LISTENALERT");
                    }



                }

            }, function (error) {

                if (typeof (errorevt) == "function") {

                    errorevt(error, "LISTENALERT");
                }

            });
        } else {

            if (typeof (errorevt) == "function") {

                errorevt("It is not connect to network", "CONNECT");
            }

        }

    }
    disconnect() {
        if (this._connect == true) {

            bluetoothSerial.disconnect();
            this._connect = false;
        }



    }

}

class DeadManButtonFactory {

    static getInstance(connection) {

        let retval;
        retval = null;
        if (typeof (connection) == "string") {

            if (connection.trim().toUpperCase() == "BLUETOOTH") {

                retval = new DeadManButtonImpl();
            }
        }

        return retval;
    }

}


class AlertCounter extends JSTimerInterface {

    constructor() {

        super();
    }

    timerevent(timer, args) {


        timer.stop();
        BaseAlerts._getInstance()._alertscan.stop();
        Notification.getInstance().cancelAlert(-2);
        Notification.getInstance().cancelAlert(-1)
        BaseAlerts._getInstance()._activealert(2);
    }

}


class AlertScan extends JSTimerInterface {

    constructor() {

        super();
        this._basealerts = BaseAlerts._getInstance();
        this._resturl = "";
        this._minute = -1;
        this._alertcounter = new JSTimer(new AlertCounter(), 30000, [-2]);
        this._idalert = 0;
        this._resturl = this._basealerts.getRESTURL();
        if (this._resturl.charAt(this._resturl.length - 1) != "/") {

            this._resturl = this._resturl + "/";
        }


    }

    timerevent(timer, args) {

        let ajaxobj;
        let datetime;
        let datetimealert;
        timer.stop();
        datetime = new Date();
        if (this._minute != datetime.getMinutes()) {
            this._minute = datetime.getMinutes();
            datetimealert = datetime.getFullYear() + "-";
            if (datetime.getMonth() + 1 >= 10) {

                datetimealert = datetimealert + (datetime.getMonth() + 1) + "-";
            } else {

                datetimealert = datetimealert + "0" + (datetime.getMonth() + 1) + "-";
            }


            if (datetime.getDate() >= 10) {

                datetimealert = datetimealert + datetime.getDate() + " ";
            } else {

                datetimealert = datetimealert + "0" + datetime.getDate() + " ";
            }

            if (datetime.getHours() >= 10) {

                datetimealert = datetimealert + datetime.getHours() + ":";
            } else {
                datetimealert = datetimealert + "0" + datetime.getHours() + ":";
            }

            if (datetime.getMinutes() >= 10) {

                datetimealert = datetimealert + datetime.getMinutes() + ":00";
            } else {
                datetimealert = datetimealert + "0" + datetime.getMinutes() + ":00";
            }


            ajaxobj = new XMLHttpRequest();
            ajaxobj._obj = this;
            ajaxobj.open("GET", this._resturl + "Phonealerts/CreationdatePhonealert/" + datetimealert, true);
            ajaxobj.onreadystatechange = function () {

                let json;
                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 200) {

                        try {
                            json = JSON.parse(ajaxobj.responseText);
                            if (json != null) {

                                this._obj._idalert = json.id;
                                Notification.getInstance().createStickyConfirm(-2, this._obj._basealerts.language['involuntaryalert'], json.message, this._obj._basealerts.language['yes'], this._obj._basealerts.language['no'], this._obj._alertdialogbutton);
                                this._obj._alertcounter.start();
                            }
                        } catch (e) {

                        }
                    }

                    timer.start();
                }

            }

            ajaxobj.setRequestHeader("Authorization", "Bearer: " + this._basealerts.getAppsContext().getUserConfig().getValue("user").token);
            ajaxobj.send(null);
        } else {

            timer.start();
        }

    }

    _alertdialogbutton(notification, state) {

        let basealerts;
        let ajaxobj;
        if (notification.id == -2 && state.event == "yes") {

            basealerts = BaseAlerts._getInstance();
            basealerts._alertscan._jstimerinterface._alertcounter.stop();

            ajaxobj = new XMLHttpRequest();
            ajaxobj.open("GET", basealerts.getRESTURL() + "Phonealerts/Phonealert/" + basealerts._alertscan._jstimerinterface._idalert, true);
            ajaxobj.onreadystatechange = function () {
                let json;
                let datetime;
                let datetimealert;
                if (ajaxobj.readyState == 4) {
                    if (ajaxobj.status == 200) {

                        try {

                            json = JSON.parse(ajaxobj.responseText);
                            if (json != null) {

                                datetime = new Date();
                                datetimealert = datetime.getFullYear() + "-";
                                if (datetime.getMonth() + 1 >= 10) {

                                    datetimealert = datetimealert + (datetime.getMonth() + 1) + "-";
                                } else {

                                    datetimealert = datetimealert + "0" + (datetime.getMonth() + 1) + "-";
                                }


                                if (datetime.getDate() >= 10) {

                                    datetimealert = datetimealert + datetime.getDate() + " ";
                                } else {

                                    datetimealert = datetimealert + "0" + datetime.getDate() + " ";
                                }

                                if (datetime.getHours() >= 10) {

                                    datetimealert = datetimealert + datetime.getHours() + ":";
                                } else {
                                    datetimealert = datetimealert + "0" + datetime.getHours() + ":";
                                }

                                if (datetime.getMinutes() >= 10) {

                                    datetimealert = datetimealert + datetime.getMinutes() + ":00";
                                } else {
                                    datetimealert = datetimealert + "0" + datetime.getMinutes() + ":00";
                                }

                                json.responsedate = datetimealert;
                                ajaxobj = new XMLHttpRequest();
                                ajaxobj.open("PUT", basealerts.getRESTURL() + "Phonealerts/Phonealert/" + basealerts._alertscan._jstimerinterface._idalert, true);
                                ajaxobj.onreadystatechange = function () {

                                    if (ajaxobj.readyState == 4) {
                                        if (ajaxobj.status == 200) {

                                            Notification.getInstance().cancelAlert(-2);

                                        } else {
                                            basealerts._alertscan._jstimerinterface._alertcounter.start();
                                        }
                                    }


                                }

                                ajaxobj.setRequestHeader("Authorization", "Bearer: " + basealerts.getAppsContext().getUserConfig().getValue("user").token);
                                ajaxobj.setRequestHeader("Content-type", "text/json")
                                ajaxobj.send(JSON.stringify(json));

                            }


                        } catch (e) {

                        }
                    } else {

                        basealerts._alertscan._jstimerinterface._alertcounter.start();
                    }

                }


            }
            ajaxobj.setRequestHeader("Authorization", "Bearer: " + basealerts.getAppsContext().getUserConfig().getValue("user").token);
            ajaxobj.send(null);

        } else if (notification.id == -2 && state.event == "no") {

            Notification.getInstance().cancelAlert(-2);
            Notification.getInstance().cancelAlert(-1)

        }

    }
}
class BaseAlerts extends IntegratorApp {

    constructor() {

        super();
        this.appname = "";
        this.language = new Array();
        this._alertstate = 0;
        this._tutorphone = ""
        this._locationinfo = null
        this._counter = 0;
        this._counteralertstutor = 0;
        this._counteralertswifi = 0;
        this._chlrouternames = new Array();
        this._enclosuresreminders = new Array();
        this._addmode = true;
        this._counter = 0;
        this._alertbutton = null;
        this._alertscan = null;
        BaseAlerts.prototype.obj = this;
    }

    init() {

        this.startimage = new Image();
        this.startimage.src = this.getURLResource("resources/images/startalert.jpg");
        this.stopimage = new Image();
        this.stopimage.src = this.getURLResource("resources/images/stopalert.jpg");
        this._alertbutton = DeadManButtonFactory.getInstance("BLUETOOTH");
        this._alertbutton = new DeadManButtonImpl();
        this._alertbutton.setSuccessCallback(this._alertbuttonsuccess);
        this._alertbutton.setErrorCallback(this._alertbuttonerror);
        if (this.getAppsContext().getUserConfig().getValue('user').role.id == 2 && typeof (cordova) != "undefined") {

            this._connectbuttontonetwork();
            this._alertscan = new JSTimer(new AlertScan(this), 100, []);
            this._alertscan.start();
            window.addEventListener("batterystatus", this._baterystatus, false);
        }
    }

    start() {

        if (this.getAppsContext().getUserConfig().getValue('user').role.id == 1 || this.getAppsContext().getUserConfig().getValue('user').role.id == 3) {

            this._showmainpage();
        } else if (this.getAppsContext().getUserConfig().getValue('user').role.id == 2) {

            if (typeof (cordova) != "undefined") {

                this._activealert(1);
            } else {

                alert(this.language["cannotexecuteapplicationinweb"]);
            }

        }

    }

    stop() {

        if (this.getAppsContext().getUserConfig().getValue('user').role.id == 2 && typeof (cordova) != undefined) {
            this._deactivealert();
        }



    }

    destroy() {

    }

    translate(language) {

        this.language = language;
        this._showalertbuttons(false, false)

    }

    getStartImage() {


        return this.startimage;
    }

    getStopImage() {


        return this.stopimage;
    }

    getConfigPanel() {


        return this.panel;
    }

    _showalertbuttons(start, update) {

        if (this.getAppsContext().getUserConfig().getValue('user').role.id == 2) {

            if (start == false) {


                if (update == false) {
                    Notification.getInstance().createStickyConfirm(-1, this.language['alertitle'], this.language['alertmessage'], this.language['activate'], "", this._alertdialogbutton);
                } else {

                    Notification.getInstance().updateStickyConfirm(-1, this.language['alertitle'], this.language['alertmessage'], this.language['activate'], "");
                }


            } else {

                if (update == false) {

                    Notification.getInstance().createStickyConfirm(-1, this.language['alertitle'], this.language['alertmessage'], "", this.language['desactivate'], this._alertdialogbutton);
                } else {

                    Notification.getInstance().updateStickyConfirm(-1, this.language['alertitle'], this.language['alertmessage'], "", this.language['desactivate']);
                }
            }

        }

    }

    _alertdialogbutton(notification, state) {

        if (notification.id == -1) {
            BaseAlerts._getInstance()._startstopapp()
        }
    }

    _activealert(alertstate) {



        if (BaseAlerts._getInstance()._alertstate == 0) {


            BaseAlerts._getInstance()._alertstate = alertstate;
            BaseAlerts._getInstance()._showalertbuttons(true, true);
            BaseAlerts._getInstance()._locationinfo = null;
            BaseAlerts._getInstance()._counter = null;
            BaseAlerts._getInstance()._getlocationinfo();
        }



    }

    _deactivealert() {

        BaseAlerts._getInstance()._alertstate = 0;
        BaseAlerts._getInstance()._showalertbuttons(false, true);
    }

    _startstopapp() {

        let link;
        link = document.querySelector("a[title='" + this.language['appname'] + "']");
        if (link != null) {
            link.click();
        }
    }

    _getlocationinfo() {

        let resversegeolocation;
        resversegeolocation = new ReverseGeodecode("V5uLhZvcGcZtjeZiypxYtEDCXkKeAGAz", function (success) {
            BaseAlerts._getInstance()._locationinfo = success;
            BaseAlerts._getInstance()._counteralertstutor = 0;
            BaseAlerts._getInstance()._counteralertswifi = 0;
            setTimeout(BaseAlerts._getInstance()._ttsAlert, 100);
            //setTimeout(BaseAlerts._getInstance()._tutorAlert, 100);
            setTimeout(BaseAlerts._getInstance()._wifiAlert, 100);
        }, function (error) {

            if (BaseAlerts._getInstance()._counter < 3) {

                BaseAlerts._getInstance()._counter++;
                setTimeout(BaseAlerts._getInstance()._getlocationinfo, 500)
            }


        });
        resversegeolocation.getCurrentPosition();
    }

    _ttsAlert() {

        TTSJS.getInstance().speak(BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').publichealtinfo);
        if (BaseAlerts._getInstance()._alertstate != 0) {


            setTimeout(BaseAlerts._getInstance()._ttsAlert, 10000);
        }

    }

    _tutorAlert() {

        let config;
        let menssage;
        let messenger;
        if (BaseAlerts._getInstance()._alertstate != 0) {
            config = {
                replaceLineBreaks: true,
                android: {
                    intent: ''
                }
            };
            if (BaseAlerts._getInstance()._alertstate == 1) {

                menssage = BaseAlerts._getInstance().language['voluntaryalert'] + "\n";
            } else if (BaseAlerts._getInstance()._alertstate == 2) {
                menssage = BaseAlerts._getInstance().language['involuntaryalert'] + "\n";
            }

            menssage = menssage + BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').name + " " + BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').lastname + "\n";
            menssage = menssage + BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').publichealtinfo + "\n";
            menssage = menssage + BaseAlerts._getInstance()._locationinfo.toString();
            messenger = MobileMessengerFactory.getInstance("SMS", config, function (succes) {

                if (BaseAlerts._getInstance()._alertstate != 0 && BaseAlerts._getInstance()._counteralertstutor < 3) {

                    setTimeout(BaseAlerts._getInstance()._tutorAlert, 600000);
                    BaseAlerts._getInstance()._counteralertstutor++;
                }


            }, function (error) {
                if (BaseAlerts._getInstance()._alertstate != 0) {
                    setTimeout(BaseAlerts._getInstance()._tutorAlert, 100);
                }
            })

            messenger.send(BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').tutorphone, menssage);
        }
    }

    _wifiAlert() {
        if (BaseAlerts._getInstance()._alertstate != 0) {
            let ssidbssid = new Array()

            if (typeof (cordova) != "undefined" && BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 2) {

                WifiWizard2.scan().then(function (e) {

                    for (let i = 0; i < e.length; i++) {

                        if (e[i].SSID.toUpperCase().substr(0, 4) == "CHL-") {

                            ssidbssid = new Array();
                            ssidbssid["SSID"] = e[i].SSID;
                            ssidbssid["BSSID"] = e[i].BSSID;
                            BaseAlerts._getInstance()._chlrouternames.push(ssidbssid);
                        }

                    }


                    if (BaseAlerts._getInstance()._chlrouternames.length >= 1) {

                        BaseAlerts._getInstance()._counter = 0;
                        BaseAlerts._getInstance()._checkwifinetworkonserver();
                    } else {

                        if (BaseAlerts._getInstance()._alertstate != 0 && BaseAlerts._getInstance()._counteralertswifi < 3) {
                            setTimeout(BaseAlerts._getInstance()._wifiAlert, 600000);
                        }
                    }



                }, function (e) {
                    if (BaseAlerts._getInstance()._alertstate != 0) {
                        setTimeout(BaseAlerts._getInstance()._wifiAlert, 60000);
                    }
                });
            }
        }


    }

    _checkwifinetworkonserver() {

        let ajaxobj;
        let routers;
        if (this._counter < this._chlrouternames.length) {
            ajaxobj = new XMLHttpRequest();
            ajaxobj.open("GET", this.getRESTURL() + "EnclosureRouters/EnclosureRouterInfo/" + this._chlrouternames[this._counter].BSSID.toUpperCase(), true);
            ajaxobj.onreadystatechange = function () {

                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 200) {

                        try {

                            BaseAlerts._getInstance()._chlrouternames[BaseAlerts._getInstance()._counter] = JSON.parse(ajaxobj.responseText);
                        } catch (e) {
                            BaseAlerts._getInstance()._chlrouternames[BaseAlerts._getInstance()._counter] = null;
                        }

                        BaseAlerts._getInstance()._counter++;
                        BaseAlerts._getInstance()._checkwifinetworkonserver();
                    } else {

                        BaseAlerts._getInstance()._chlrouternames[BaseAlerts._getInstance()._counter] = null;
                        BaseAlerts._getInstance()._counter++;
                        BaseAlerts._getInstance()._checkwifinetworkonserver();
                    }

                }

            }
            ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token)
            ajaxobj.send(null);
        } else {

            routers = new Array();
            for (let i = 0; i < this._chlrouternames.length; i++) {

                if (this._chlrouternames[i] != null) {

                    routers.push(this._chlrouternames[i]);
                }




            }
            this._chlrouternames = routers;
            if (this._chlrouternames.length >= 1) {

                this._counter = 0;
                this._sendAllEnclosuresReminders();
            } else {

                if (BaseAlerts._getInstance()._alertstate != 0 && BaseAlerts._getInstance()._counteralertswifi < 3) {
                    setTimeout(BaseAlerts._getInstance()._wifiAlert, 600000);
                }
            }



        }

    }

    _sendAllEnclosuresReminders() {
        let ajaxobj;
        let senddatas;
        let menssage;
        menssage = BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').name + " " + BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').lastname + "\n";
        menssage = menssage + BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').publichealtinfo + "\n";
        menssage = menssage + BaseAlerts._getInstance()._locationinfo.toString().split("\n").join("<br>");
        for (let i = 0; i < this._chlrouternames.length; i++) {
            ajaxobj = new XMLHttpRequest();
            ajaxobj.open("POST", this.getRESTURL() + "EnclosureReminders/EnclosureReminder", false)
            ajaxobj.onreadystatechange = function () {

                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 201) {


                    }
                }


            }
            senddatas = new Object();
            senddatas.id = 0;
            senddatas.reminder = menssage;
            senddatas.enclosure = this._chlrouternames[i].enclosure;
            senddatas.deviceusermobile = BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue('user').id;
            ajaxobj.setRequestHeader("Content-type", "text/json");
            ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
            ajaxobj.send(JSON.stringify(senddatas));
        }


        this._chlrouternames = new Array();
        if (BaseAlerts._getInstance()._alertstate != 0 && BaseAlerts._getInstance()._counteralertswifi < 3) {
            setTimeout(BaseAlerts._getInstance()._scanWifinetworks, 600000);
        }
        BaseAlerts._getInstance()._counteralertswifi++;
    }

    _showmainpage() {


        let pagelanguage;
        pagelanguage = new Array();
        pagelanguage[0] = BaseAlerts._getInstance().language['deviceusers'];
        pagelanguage[1] = BaseAlerts._getInstance().language['alerts'];
        pagelanguage[2] = BaseAlerts._getInstance().language['addalert'];
        pagelanguage[3] = BaseAlerts._getInstance().language['editalert'];
        pagelanguage[4] = BaseAlerts._getInstance().language['deletealert'];
        pagelanguage[5] = BaseAlerts._getInstance().language['message'];
        pagelanguage[6] = BaseAlerts._getInstance().language['creationdate'];
        pagelanguage[7] = BaseAlerts._getInstance().language['save'];
        pagelanguage[8] = BaseAlerts._getInstance().language['cancel'];
        BaseAlerts._getInstance().setAppTitle(BaseAlerts._getInstance().language.appname);
        BaseAlerts._getInstance().writePageFromFile("resources/pages/mainalerts.html", false, ...pagelanguage);
        try {
            BaseAlerts._getInstance()._loadForm();
            BaseAlerts._getInstance().setVisible(true);
        } catch (e) {

            alert(BaseAlerts._getInstance().language['errorloadingdata']);
        }



    }

    _loadForm() {

        BaseAlerts._getInstance()._loadUserList();
        BaseAlerts._getInstance()._loadAlertList();
        document.getElementById("slcdeviceuser").onchange = BaseAlerts._getInstance()._loadAlertList;
        document.getElementById("btnaddalert").onclick = BaseAlerts._getInstance()._addalert;
        document.getElementById("btneditalert").onclick = BaseAlerts._getInstance()._editalert;
        document.getElementById("btndeletealert").onclick = BaseAlerts._getInstance()._deletealert;
        document.getElementById("btnsave").onclick = BaseAlerts._getInstance()._save;
        document.getElementById("btncancel").onclick = BaseAlerts._getInstance()._showmainpage;
    }

    _loadUserList() {

        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;
        list = document.getElementById('slcdeviceuser');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "DeviceUsers/DeviceUser", false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {


            json = JSON.parse(ajaxobj.responseText);
            for (let i = 0; i < json.length; i++) {


                tag = document.createElement('option');
                tag.setAttribute('value', json[i].id);
                tag2 = document.createTextNode(json[i].name + " " + json[i].lastname);
                tag.appendChild(tag2);
                list.appendChild(tag);
            }

        } else {

            throw new Error(BaseUsers._getInstance().language['errorloadingdata'])

        }

    }

    _loadAlertList() {


        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;
        list = document.getElementById('slcalert');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "Phonealerts/DeviceuserPhonealert/" + document.getElementById('slcdeviceuser').value, false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {


            json = JSON.parse(ajaxobj.responseText);
            for (let i = 0; i < json.length; i++) {

                tag = document.createElement('option');
                tag.setAttribute('value', json[i].id);
                tag2 = document.createTextNode(json[i].id + " - " + json[i].creationdate);
                tag.appendChild(tag2);
                list.appendChild(tag);
            }

            if (list.value.trim() != "") {


                document.getElementById("btneditalert").disabled = false;
                document.getElementById("btndeletealert").disabled = false;
            } else {

                document.getElementById("btneditalert").disabled = true;
                document.getElementById("btndeletealert").disabled = true;
            }

        } else {

            throw new Error(BaseUsers._getInstance().language['errorloadingdata']);
        }



    }

    _alertbuttonsuccess(success, step) {


        if (step == "CONNECT") {

            BaseAlerts._getInstance()._alertbutton.listenAlert();
            Notification.getInstance().createAlert(-2, BaseAlerts._getInstance().language['bluetoothconected'], BaseAlerts._getInstance().language['bluetoothconected']);
        } else if (step == "LISTENALERT") {


            BaseAlerts._getInstance()._startstopapp();
        }


    }

    _alertbuttonerror(error) {


        setTimeout(BaseAlerts._getInstance()._connectbuttontonetwork, 200);
    }

    _connectbuttontonetwork() {


        BaseAlerts._getInstance()._alertbutton.connect("steagall");
    }

    _addalert() {



        BaseAlerts._getInstance()._addmode = true;
        document.getElementById("txtmessage").value = "";
        document.getElementById("txtdate").value = "";
        document.getElementById("txttime").value = "";
        document.getElementById("lyralertlist").className = "d-none";
        document.getElementById("lyralertdata").className = "";
    }

    _editalert() {

        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "Phonealerts/Phonealert/" + document.getElementById('slcalert').value, false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {


            json = JSON.parse(ajaxobj.responseText);
            document.getElementById("txtmessage").value = json.message;
            document.getElementById("txtdate").value = json.creationdate.split(" ")[0];
            document.getElementById("txttime").value = json.creationdate.split(" ")[1];
            BaseAlerts._getInstance()._addmode = false;
            document.getElementById("lyralertlist").className = "d-none";
            document.getElementById("lyralertdata").className = "";
        } else {

            alert(BaseAlerts._getInstance().language['errorloadingdata']);
        }



    }

    _deletealert() {


        let ajaxobj


        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("DELETE", BaseUsers._getInstance().getRESTURL() + "Phonealerts/Phonealert/" + document.getElementById('slcalert').value, false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {

            BaseAlerts._getInstance()._showmainpage()


        } else {

            alert(BaseAlerts._getInstance().language['errorloadingdata']);
        }




    }

    _save() {

        let ajaxobj;
        let json;
        let json2;
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "/Deviceusermobiles/DeviceuserDeviceusermobile/" + document.getElementById('slcdeviceuser').value, false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.setRequestHeader("Content-type", "text/json");
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {

            json = JSON.parse(ajaxobj.responseText);
            json2 = new Object();
            if (BaseAlerts._getInstance()._addmode == true) {

                json2.id = 0;
            } else {

                json2.id = parseInt(document.getElementById("slcalert").value, 10);
            }

            json2.message = document.getElementById("txtmessage").value;
            json2.creationdate = document.getElementById("txtdate").value + " " + document.getElementById("txttime").value.substring(0, 5) + ":00";
            json2.responsedate = null;
            json2.userphone = json.id
            json2 = JSON.stringify(json2);
            ajaxobj = new XMLHttpRequest();
            if (BaseAlerts._getInstance()._addmode == true) {

                ajaxobj.open("POST", BaseUsers._getInstance().getRESTURL() + "Phonealerts/Phonealert", false);
            } else {

                ajaxobj.open("PUT", BaseUsers._getInstance().getRESTURL() + "Phonealerts/Phonealert/" + document.getElementById('slcalert').value, false);
            }

            ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
            ajaxobj.setRequestHeader("Content-type", "text/json");
            ajaxobj.send(json2);
            if (ajaxobj.status == 200 || ajaxobj.status == 201) {

                BaseAlerts._getInstance()._showmainpage();
            } else {

                alert(BaseAlerts._getInstance().language['errorloadingdata']);
            }



        } else {

            alert(BaseAlerts._getInstance().language['errorloadingdata']);
        }



    }

    _baterystatus(status) {

        let ajaxobj;
        let json;

        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseAlerts._getInstance().getRESTURL() + "Deviceusermobiles/DeviceuserDeviceusermobile/" + BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue("user").id, true);
        ajaxobj.onreadystatechange = function () {

            if (ajaxobj.readyState == 4) {
                if (ajaxobj.status == 200) {

                    json = JSON.parse(ajaxobj.responseText);
                    json.baterystatus = status.level;

                    ajaxobj = new XMLHttpRequest();
                    ajaxobj.open("PUT", BaseAlerts._getInstance().getRESTURL() + "Deviceusermobiles/Deviceusermobile/" + json.id, true);
                    ajaxobj.onreadystatechange = function () {

                        if (ajaxobj.readyState == 4) {
                            if (ajaxobj.status == 200) {

                            


                            }
                        }

                    }
                    ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue("user").token)
                    ajaxobj.send(JSON.stringify(json));

                }
            }

        }
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseAlerts._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);



    }

    static _getInstance() {


        return BaseAlerts.prototype.obj;
    }

}