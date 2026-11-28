"use strict"

class BaseReminders extends IntegratorApp {

    constructor() {

        super();
        this.appname = "";
        this._chlrouternames = new Array();
        this._enclosuresreminders = new Array();
        this._counter = 0;
        this._editmode = false;
        this._editreminder = 0;
        this.language = new Array();
        this._updatetableworker = null;
        BaseReminders.prototype.obj = this;

    }

    init() {
        this.startimage = new Image();
        this.startimage.src = this.getURLResource("resources/images/startbasereminder.jpg");
        this.stopimage = new Image();
        this.stopimage.src = this.getURLResource("resources/images/stopbasereminder.jpg");
        this.panel = null;
        this._scanWifinetworks();

    }

    start() {

        this._showmainpage();
        this.setVisible(true);
    }

    stop() {

        if (this._updatetableworker != null) {
            this._updatetableworker.terminate();
        }
    }

    destroy() {

    }

    translate(language) {


        this.language = language;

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

    _scanWifinetworks() {

        let ssidbssid = new Array()

        if (typeof (cordova) != "undefined" && BaseReminders._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 2) {

            WifiWizard2.scan().then(function (e) {

                for (let i = 0; i < e.length; i++) {

                    if (e[i].SSID.toUpperCase().substr(0, 4) == "CHL-") {

                        ssidbssid = new Array();
                        ssidbssid["SSID"] = e[i].SSID;
                        ssidbssid["BSSID"] = e[i].BSSID;
                        BaseReminders._getInstance()._chlrouternames.push(ssidbssid);
                    }

                }


                if (BaseReminders._getInstance()._chlrouternames.length >= 1) {

                    BaseReminders._getInstance()._counter = 0;
                    BaseReminders._getInstance()._checkwifinetworkonserver();

                } else {

                    setTimeout(BaseReminders._getInstance()._scanWifinetworks, 60000);
                }


            }, function (e) {

                setTimeout(BaseReminders._getInstance()._scanWifinetworks, 60000);
            })






        }

    }

    _checkwifinetworkonserver() {

        let ajaxobj;
        let ajaxobj2;
        let routers;

        if (this._counter < this._chlrouternames.length) {
            ajaxobj = new XMLHttpRequest();
            ajaxobj.open("GET", this.getRESTURL() + "EnclosureRouters/EnclosureRouterInfo/" + this._chlrouternames[this._counter].BSSID.toUpperCase(), true);
            ajaxobj.onreadystatechange = function () {

                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 200) {

                        try {

                            BaseReminders._getInstance()._chlrouternames[BaseReminders._getInstance()._counter] = JSON.parse(ajaxobj.responseText);

                        } catch (e) {
                            BaseReminders._getInstance()._chlrouternames[BaseReminders._getInstance()._counter] = null;

                        }

                        BaseReminders._getInstance()._counter++;
                        BaseReminders._getInstance()._checkwifinetworkonserver();


                    } else {

                        BaseReminders._getInstance()._chlrouternames[BaseReminders._getInstance()._counter] = null;
                        BaseReminders._getInstance()._counter++;
                        BaseReminders._getInstance()._checkwifinetworkonserver();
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


                setTimeout(BaseReminders._getInstance()._scanWifinetworks, 60000);

            }



        }

    }

    _sendAllEnclosuresReminders() {
        let ajaxobj;
        let routers;
        let senddatas;
        if (this._counter < this._chlrouternames.length) {

            ajaxobj = new XMLHttpRequest();
            ajaxobj.open("GET", this.getRESTURL() + "Phonereminders/EnclosurePhoneReminder/" + this._chlrouternames[this._counter].enclosure, true);
            ajaxobj.onreadystatechange = function () {
                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 200) {

                        try {



                            BaseReminders._getInstance()._chlrouternames[BaseReminders._getInstance()._counter] = JSON.parse(ajaxobj.responseText);

                        } catch (e) {
                            BaseReminders._getInstance()._chlrouternames[BaseReminders._getInstance()._counter] = null;

                        }

                        BaseReminders._getInstance()._counter++;
                        BaseReminders._getInstance()._sendAllEnclosuresReminders();


                    } else {

                        BaseReminders._getInstance()._chlrouternames[BaseReminders._getInstance()._counter] = null;
                        BaseReminders._getInstance()._counter++;
                        BaseReminders._getInstance()._sendAllEnclosuresReminders();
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

            for (let i = 0; i < this._chlrouternames.length; i++) {
                for (let z = 0; z < this._chlrouternames[i].length; z++) {
                    Notification.getInstance().createAlert(this._chlrouternames[i][z].id, BaseReminders._getInstance().language['reminder'], this._chlrouternames[i][z].reminder);
                    //TTSJS.getInstance().setLanguage(BaseReminders._getInstance().getAppsContext().getUserConfig('user').language);
                    //TTSJS.getInstance().speak(this._chlrouternames[i][z].reminder);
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
                    senddatas.reminder = this._chlrouternames[i][z].reminder;
                    senddatas.enclosure = this._chlrouternames[i][z].enclosure;
                    senddatas.deviceusermobile = this._chlrouternames[i][z].userphone;
                    ajaxobj.setRequestHeader("Content-type", "text/json");
                    ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
                    ajaxobj.send(JSON.stringify(senddatas));


                    ajaxobj = new XMLHttpRequest();
                    ajaxobj.open("DELETE", this.getRESTURL() + "Phonereminders/Phonereminder/" + this._chlrouternames[i][z].id + "/0", false)
                    ajaxobj.onreadystatechange = function () {

                    }

                    ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
                    ajaxobj.send(null);


                }
            }





            this._chlrouternames = new Array();
            setTimeout(BaseReminders._getInstance()._scanWifinetworks, 60000);

        }



    }

    _showmainpage() {
        var pagelanguage;
        var resturl;
        let htmltext;

        pagelanguage = new Array();
        BaseReminders._getInstance().setAppTitle(BaseReminders._getInstance().language.appname);

        if (BaseReminders._getInstance().getAppsContext().getUserConfig().getValue('user').role.id == 1 || BaseReminders._getInstance().getAppsContext().getUserConfig().getValue('user').role.id == 2 || BaseReminders._getInstance().getAppsContext().getUserConfig().getValue('user').role.id == 3) {



            pagelanguage[0] = this.language['addreminder'];
            pagelanguage[1] = this.language['scanqr'];
            pagelanguage[2] = this.language['reload'];
            pagelanguage[3] = this.language['reminder'];
            pagelanguage[4] = this.language['enclosurename'];
            pagelanguage[5] = this.language['username']
            pagelanguage[6] = this.language['userlastname']
            pagelanguage[7] = this.language['status']





            htmltext = BaseReminders._getInstance().parsePageFromFile("resources/pages/phonereminders.html", false, ...pagelanguage);
            htmltext = new DOMParser().parseFromString(htmltext, "text/html");
            if (typeof (cordova) != "undefined") {

                htmltext.getElementById("qrscan").className = "";

            }

            htmltext.getElementById("reload").setAttribute('onclick', 'BaseAlerts._getInstance()._reloadPhoneReminders()');
            BaseReminders._getInstance().writePage((new XMLSerializer()).serializeToString(htmltext));
            BaseReminders._getInstance()._reloadPhoneReminders();


        } else {

            BaseReminders._getInstance().writePageFromFile("resources/pages/mainenclosure.html", false, ...pagelanguage);

            resturl = this.getRESTURL();

            this._updatetableworker = new Worker(this.getURLResource("UptadeEnclosureTableWoker.js"));
            this._updatetableworker.onmessage = function (e) {

                let outreminders = null;
                let contentpage = "";
                outreminders = document.getElementById("usersreminders");
                if (outreminders != null) {
                    outreminders.innerHTML = "";
                    contentpage = "";
                    for (let i = 0; i < e.data.length; i++) {

                        if (BaseReminders._getInstance().getAppsContext().getUserConfig().getValue('user').role.id == 4) {

                            contentpage = contentpage;
                            "<div id=\"reminder" + e.data[i].id + "\">\n";
                            contentpage = contentpage + "<div>" + e.data[i].deviceusername + " " + e.data[i].deviceuserlastname + "</div>\n";
                            if (e.data[i].deviceuserimage != undefined && e.data[i].deviceuserimage != null && e.data[i].deviceuserimage.trim() != "") {
                                contentpage = contentpage + "<div><img src=\"" + e.data[i].deviceuserimage.trim() + "\" alt=\"" + e.data[i].deviceusername + " " + e.data[i].deviceuserlastname + "\" class=\"img-fluid\"></div>\n";

                            }
                            contentpage = contentpage + "<div>" + e.data[i].reminder + "<div>\n";
                            contentpage = contentpage + "<div><a href=\"javascript:BaseReminders._getInstance()._deleteenclosurereminder(" + e.data[i].id + ")\">" + BaseReminders._getInstance().language['deletereminder'] + "</a><div>\n";
                            contentpage = contentpage + "<div>";

                        }



                    }

                    outreminders.innerHTML = contentpage;
                }

                this.postMessage(JSON.stringify(new Array(WIntegratorLogic.prototype.userconfig.getValue("user").token, resturl, WIntegratorLogic.prototype.userconfig.getValue("user").role)))


            }

            this._updatetableworker.postMessage(JSON.stringify(new Array(WIntegratorLogic.prototype.userconfig.getValue("user").token, resturl, WIntegratorLogic.prototype.userconfig.getValue("user").role)))
        }


    }

    _deleteenclosurereminder(idreminder) {

        let ajaxurl;
        let ajaxobj;

        ajaxobj = BaseReminders._getInstance().getAjax();
        ajaxurl = BaseReminders._getInstance().getRESTURL();

        ajaxurl = ajaxurl + "EnclosureReminders/EnclosureReminder/" + idreminder;
        ajaxobj.open("DELETE", ajaxurl, true);
        ajaxobj.onreadystatechange = function () {



        }

        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
        ajaxobj.send(null);

    }

    _reloadPhoneReminders() {
        let ajaxobj = null;
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseReminders._getInstance().getRESTURL() + "Phonereminders/Phonereminder", true)
        ajaxobj.onreadystatechange = function () {

            if (ajaxobj.readyState == 4) {
                if (ajaxobj.status == 200) {
                    $('#tableuserreminders').dataTable({
                        "destroy": true,
                        "searching": false,
                        "data": JSON.parse(ajaxobj.responseText),
                        "columns": [
                            {"data": "reminder"},
                            {"data": "enclosurename"},
                            {"data": "userphonename"},
                            {"data": "userphonelastname"},
                            {"data": "status",
                                render: function (data, type, row) {
                                    let retval;
                                    if (data == "3") {

                                        retval = BaseReminders._getInstance().language.completed

                                    } else {

                                        retval = BaseReminders._getInstance().language.actived;

                                    }
                                    return retval;
                                }

                            },

                            {"data": "id",
                                render: function (data, type, row) {
                                    let retval
                                    retval = "<a href=\"javascript:BaseReminders._getInstance()._showeditphonereminder(" + data + ");\">|" + BaseReminders._getInstance().language['edit'] + "|</a><a href=\"javascript:BaseReminders._getInstance()._deletephonereminder(" + data + ",0)\">|" + BaseReminders._getInstance().language['complete'] + "|</a>";
                                    if (BaseReminders._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 1 || BaseReminders._getInstance().getAppsContext().getUserConfig().getValue("user").role.id === 3) {

                                        retval = retval + "<a href=\javascript:BaseReminders._getInstance()._deletephonereminder(" + data + ",1)\">|" + BaseReminders._getInstance().language['deletereminder'] + "|</a>"

                                    }
                                    return retval;
                                }

                            }



                        ]
                    });
                }
            }

        }

        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
        ajaxobj.send(null);

    }

    _deletephonereminder(idreminder, solidelete = 0) {

        let ajaxurl;
        let ajaxobj;

        ajaxobj = BaseReminders._getInstance().getAjax();
        ajaxurl = BaseReminders._getInstance().getRESTURL();

        ajaxurl = ajaxurl + "Phonereminders/Phonereminder/" + idreminder + "/" + solidelete;
        ajaxobj.open("DELETE", ajaxurl, true);
        ajaxobj.onreadystatechange = function () {

            if (ajaxobj.readyState == 4) {

                if (ajaxobj.status == 200) {


                    BaseReminders._getInstance()._reloadPhoneReminders();



                }
            }

        }

        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
        ajaxobj.send(null);

    }

    _showaddPhoneReminders() {

        let pagelanguage = new Array();
        pagelanguage[0] = this.language.reminder;
        pagelanguage[1] = this.language.enclosure;
        pagelanguage[2] = this.language.deviceuser;
        pagelanguage[3] = this.language.add;
        pagelanguage[4] = this.language.close;

        this._editmode = false;
        this._editreminder = 0;
        BaseReminders._getInstance().writePageFromFile("resources/pages/phoneremindersaddedit.html", false, ...pagelanguage);
        BaseReminders._getInstance()._loadEnclosure();
        BaseReminders._getInstance()._loadDeviceUsers();
    }

    _showeditphonereminder(idreminder) {

        let ajaxobj;
        let enclosures;

        this._showaddPhoneReminders();
        this._editmode = true;
        this._editreminder = idreminder;

        enclosures = document.getElementById("slcenclosure");
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", this.getRESTURL() + "Phonereminders/Phonereminder/" + idreminder, true);
        ajaxobj.onreadystatechange = function () {

            let json;

            if (ajaxobj.readyState == 4) {
                if (ajaxobj.status == 200) {


                    json = JSON.parse(ajaxobj.responseText);
                    document.getElementById('txtreminder').value = json.reminder;
                    document.getElementById('slcenclosure').value = json.enclosure;
                    document.getElementById('slcphone').value = json.userphone;



                }
            }
        }

        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
        ajaxobj.send(null);


    }

    _loadEnclosure() {

        let ajaxobj;
        let enclosures;

        enclosures = document.getElementById("slcenclosure");
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", this.getRESTURL() + "Enclosures/Enclosure", true);
        ajaxobj.onreadystatechange = function () {
            let json;
            let tag;
            let text;

            if (ajaxobj.readyState == 4) {
                if (ajaxobj.status == 200) {

                    json = JSON.parse(ajaxobj.responseText);
                    tag = document.createElement("option");
                    tag.setAttribute('value', 0);
                    text = document.createTextNode("");
                    tag.appendChild(text);
                    enclosures.appendChild(tag);
                    for (let i = 0; i < json.length; i++) {

                        tag = document.createElement("option");
                        tag.setAttribute('value', json[i].id);
                        text = document.createTextNode(json[i].name + " - " + json[i].type.type);
                        tag.appendChild(text);
                        enclosures.appendChild(tag);
                    }

                }
            }
        }

        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
        ajaxobj.send(null);

    }

    _loadDeviceUsers() {

        let ajaxobj;
        let phones;

        phones = document.getElementById("slcphone");
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", this.getRESTURL() + "Deviceusermobiles/Deviceusermobile", true);
        ajaxobj.onreadystatechange = function () {
            let json;
            let tag;
            let text;

            if (ajaxobj.readyState == 4) {
                if (ajaxobj.status == 200) {
                    json = JSON.parse(ajaxobj.responseText);
                    for (let i = 0; i < json.length; i++) {

                        tag = document.createElement("option");
                        tag.setAttribute('value', json[i].id);
                        text = document.createTextNode(json[i].mobilename);
                        tag.appendChild(text);
                        phones.appendChild(tag);
                    }

                }
            }
        }

        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
        ajaxobj.send(null);

    }

    _addeditreminder() {

        let ajaxobj;
        let json;
        json = new Object();
        json.reminder = document.getElementById("txtreminder").value;
        json.userphone = document.getElementById("slcphone").value;
        json.enclosure = document.getElementById("slcenclosure").value;
        json = JSON.stringify(json);
        ajaxobj = new XMLHttpRequest();
        if (BaseReminders._getInstance()._editmode == true) {

            ajaxobj.open("PUT", this.getRESTURL() + 'Phonereminders/Phonereminder/' + this._editreminder, true);


        } else {

            ajaxobj.open("POST", this.getRESTURL() + 'Phonereminders/Phonereminder', true);


        }
        ajaxobj.onreadystatechange = function () {


            if (ajaxobj.readyState == 4) {

                if (ajaxobj.status == 200) {

                    alert(BaseReminders._getInstance().language.reminderupdated);
                    BaseReminders._getInstance()._showmainpage();
                } else if (ajaxobj.status == 201) {

                    alert(BaseReminders._getInstance().language.reminderadded);
                    BaseReminders._getInstance()._showmainpage();

                } else {

                    alert(BaseReminders._getInstance().language.error)

                }

            }
        }

        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token);
        ajaxobj.setRequestHeader("Content-type", "text/json");
        ajaxobj.send(json);

    }

    _showqrscan() {

        cordova.plugins.barcodeScanner.scan(
                function (result) {

                    let idenclosure;

                    idenclosure = 0;
                    try {

                        idenclosure = parseInt(result.text, 10);
                        if (isNaN(idenclosure) == true) {

                            idenclosure = 0;

                        }
                    } catch (e) {

                        idenclosure = 0;

                    }


                    alert(idenclosure);
                    BaseReminders._getInstance()._sendEnclosureReminders(idenclosure);
                },
                function (error) {

                },
                {
                    preferFrontCamera: true, // iOS and Android
                    showFlipCameraButton: true, // iOS and Android
                    showTorchButton: true, // iOS and Android
                    torchOn: true, // Android, launch with the torch switched on (if available)
                    saveHistory: true, // Android, save scan history (default false)
                    prompt: "Place a barcode inside the scan area", // Android
                    resultDisplayDuration: 500, // Android, display scanned text for X ms. 0 suppresses it entirely, default 1500
                    formats: "QR_CODE,PDF_417", // default: all but PDF_417 and RSS_EXPANDED
                    orientation: "landscape", // Android only (portrait|landscape), default unset so it rotates with the device
                    disableAnimations: true, // iOS
                    disableSuccessBeep: false // iOS and Android
                }
        );

        BaseReminders._getInstance()._sendEnclosureReminders(idenclosure);
    }

    _sendEnclosureReminders(idenclosure) {

        let ajaxobj;
        let enclosurereminders;
        let senddatas;

        ajaxobj = new XMLHttpRequest();
        enclosurereminders = null;

        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", this.getRESTURL() + "Phonereminders/EnclosurePhoneReminder/" + idenclosure, true);
        ajaxobj.onreadystatechange = function () {
            if (ajaxobj.readyState == 4) {

                if (ajaxobj.status == 200) {

                    try {


                        enclosurereminders = JSON.parse(ajaxobj.responseText);
                        if (enclosurereminders != null) {

                            for (let i = 0; i < enclosurereminders.length; i++) {


                                Notification.getInstance().createAlert(enclosurereminders[i].id, BaseReminders._getInstance().language['reminder'], enclosurereminders[i].reminder);
                                //TTSJS.getInstance().setLanguage(BaseReminders._getInstance().getAppsContext().getUserConfig('user').language);
                                //TTSJS.getInstance().speak(enclosurereminders[i].reminder);
                                ajaxobj = new XMLHttpRequest();
                                ajaxobj.open("POST", BaseReminders._getInstance().getRESTURL() + "EnclosureReminders/EnclosureReminder", false)
                                ajaxobj.onreadystatechange = function () {

                                    if (ajaxobj.readyState == 4) {

                                        if (ajaxobj.status == 201) {


                                        }
                                    }


                                }
                                senddatas = new Object();
                                senddatas.id = 0;
                                senddatas.reminder = enclosurereminders[i].reminder;
                                senddatas.enclosure = enclosurereminders[i].enclosure;
                                senddatas.deviceusermobile = enclosurereminders[i].userphone;
                                ajaxobj.setRequestHeader("Content-type", "text/json");
                                ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseReminders._getInstance().getAppsContext().getUserConfig().getValue("user").token);
                                ajaxobj.send(JSON.stringify(senddatas));


                                ajaxobj = new XMLHttpRequest();
                                ajaxobj.open("DELETE", BaseReminders._getInstance().getRESTURL() + "Phonereminders/Phonereminder/" + enclosurereminders[i].id + "/0", false)
                                ajaxobj.onreadystatechange = function () {

                                }

                                ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseReminders._getInstance().getAppsContext().getUserConfig().getValue("user").token);
                                ajaxobj.send(null);


                            }
                            BaseReminders._getInstance()._reloadPhoneReminders();

                        }

                    } catch (e) {

                        alert(BaseReminders._getInstance().language.error)
                    }



                }

            }

        }
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);






    }

    static _getInstance() {


        return BaseReminders.prototype.obj;


    }

}