"use strict"

class BaseEnclosureRouter extends IntegratorApp {

    constructor() {

        super();
        this.appname = "";
        this.language = new Array();
        this.addmode = true;
        this.idrouter = 0
        BaseEnclosureRouter.prototype.obj = this;
    }

    init() {

        this.startimage = new Image();
        this.startimage.src = this.getURLResource("resources/images/startbaseenclosurerouter.jpg");
        this.stopimage = new Image();
        this.stopimage.src = this.getURLResource("resources/images/stopbaseenclosurerouter.jpg");
        this.panel = null;
    }

    start() {


        this._showmainpage();
    }

    stop() {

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

    _showmainpage() {

        let ajaxobj;
        let list;
        let pagelanguage;
        pagelanguage = new Array();
        pagelanguage[0] = BaseEnclosureRouter._getInstance().language['enclosure'];
        pagelanguage[1] = BaseEnclosureRouter._getInstance().language['router'];
        pagelanguage[2] = BaseEnclosureRouter._getInstance().language['addrouter'];
        pagelanguage[3] = BaseEnclosureRouter._getInstance().language['editrouter'];
        pagelanguage[4] = BaseEnclosureRouter._getInstance().language['deleterouter'];
        pagelanguage[5] = BaseEnclosureRouter._getInstance().language['ssid'];
        pagelanguage[6] = BaseEnclosureRouter._getInstance().language['wlanmac'];
        pagelanguage[7] = BaseEnclosureRouter._getInstance().language['save'];
        pagelanguage[8] = BaseEnclosureRouter._getInstance().language['cancel'];
        BaseEnclosureRouter._getInstance().setAppTitle(BaseEnclosureRouter._getInstance().language.appname);
        BaseEnclosureRouter._getInstance().writePageFromFile("resources/pages/mainrouters.html", false, ...pagelanguage);
        try {
            BaseEnclosureRouter._getInstance()._loadForm(true);
            BaseEnclosureRouter._getInstance().setVisible(true);
        } catch (e) {

            alert(BaseEnclosureRouter._getInstance().language['errorloadingdata']);
        }




    }

    _loadForm(loadenclosures = false) {

        try {
            if (loadenclosures == true) {
                BaseEnclosureRouter._getInstance()._loadEnclosures();
            }
            BaseEnclosureRouter._getInstance()._loadRouters();
            document.getElementById('btnaddarouter').onclick = BaseEnclosureRouter._getInstance()._addRouter;
            document.getElementById('btneditrouter').onclick = BaseEnclosureRouter._getInstance()._editRouter;
            document.getElementById('btndeleterouter').onclick = BaseEnclosureRouter._getInstance()._deleteRouter;


            if (document.getElementById('slcenclosure').value == undefined || document.getElementById('slcenclosure').value == null || document.getElementById('slcenclosure').value.trim() == "") {
                document.getElementById('btnaddarouter').disabled = true
                document.getElementById('btneditrouter').disabled = true
                document.getElementById('btndeleterouter').disabled = true;


            } else if (document.getElementById('slcenclosure').value == undefined || document.getElementById('slcenclosure').value == null || document.getElementById('slcenclosure').value.trim() == "" || document.getElementById('slcrouter').value == undefined || document.getElementById('slcrouter').value == null || document.getElementById('slcrouter').value.trim() == "") {

                document.getElementById('btneditrouter').disabled = true
                document.getElementById('btndeleterouter').disabled = true;


            }



            if (BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").role.id != 1) {


                document.getElementById('lyrenclosure').className = "d-none";

            }

            document.getElementById('slcenclosure').onchange = BaseEnclosureRouter._getInstance()._loadForm;
            document.getElementById('btnsave').onclick = BaseEnclosureRouter._getInstance()._save;
            document.getElementById('btncancel').onclick = BaseEnclosureRouter._getInstance()._showmainpage;
        } catch (e) {
            alert(BaseEnclosureRouter._getInstance().language['errorloadingdata']);
    }


    }

    _loadEnclosures()
    {


        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;
        list = document.getElementById('slcenclosure');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        if (BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 1) {


            ajaxobj.open("GET", BaseEnclosureRouter._getInstance().getRESTURL() + "Enclosures/Enclosure", false);
            ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").token)
            ajaxobj.send(null);
            if (ajaxobj.status == 200) {

                json = JSON.parse(ajaxobj.responseText);
                for (let i = 0; i < json.length; i++) {

                    tag = document.createElement('option');
                    tag.setAttribute('value', json[i].id);
                    tag2 = document.createTextNode(json[i].name);
                    tag.appendChild(tag2);
                    list.appendChild(tag);
                }


            } else {

                throw new Error(BaseEnclosureRouter._getInstance().language['errorloadingdata'])

            }

        } else {


            ajaxobj.open("GET", BaseEnclosureRouter._getInstance().getRESTURL() + "Users/User/" + BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").id, false);
            ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").token);
            ajaxobj.send(null);
            if (ajaxobj.status == 200) {

                json = JSON.parse(ajaxobj.responseText);
                if (json != null) {



                    tag = document.createElement('option');
                    tag.setAttribute('value', json.id);
                    tag2 = document.createTextNode(json.name);
                    tag.appendChild(tag2);
                    list.appendChild(tag);
                }



            }
        }
    }

    _loadRouters() {


        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;
        list = document.getElementById('slcrouter');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        if (document.getElementById('slcenclosure').value != undefined && document.getElementById('slcenclosure').value != null && document.getElementById('slcenclosure').value.trim() != "") {
            if (BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 1) {
                ajaxobj.open("GET", BaseEnclosureRouter._getInstance().getRESTURL() + "EnclosureRouters/EnclosureRouterByEnclousure/" + document.getElementById('slcenclosure').value, false);
            } else {

                ajaxobj.open("GET", BaseEnclosureRouter._getInstance().getRESTURL() + "EnclosureRouters/EnclosureRouter", false);


            }
            ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").token)
            ajaxobj.send(null);
            if (ajaxobj.status == 200) {

                json = JSON.parse(ajaxobj.responseText);
                for (let i = 0; i < json.length; i++) {


                    tag = document.createElement('option');
                    tag.setAttribute('value', json[i].id);
                    tag2 = document.createTextNode(json[i].ssid + " - " + json[i].wlan0mac);
                    tag.appendChild(tag2);
                    list.appendChild(tag);
                }


            } else {

                throw new Error(BaseEnclosureRouter._getInstance().language['errorloadingdata'])

            }

        }
    }

    _loadRouterFromenclosures() {


        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;
        list = document.getElementById('slcrouter');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        if (document.getElementById('slcenclosure').value != undefined && document.getElementById('slcenclosure').value != null && document.getElementById('slcenclosure').value.trim() != "") {
            if (BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 1) {
                ajaxobj.open("GET", BaseEnclosureRouter._getInstance().getRESTURL() + "EnclosureRouters/EnclosureRouterByEnclousure/" + document.getElementById('slcenclosure').value, false);
            } else {

                ajaxobj.open("GET", BaseEnclosureRouter._getInstance().getRESTURL() + "EnclosureRouters/EnclosureRouter", false);


            }
            ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").token)
            ajaxobj.send(null);
            if (ajaxobj.status == 200) {

                json = JSON.parse(ajaxobj.responseText);
                for (let i = 0; i < json.length; i++) {


                    tag = document.createElement('option');
                    tag.setAttribute('value', json[i].id);
                    tag2 = document.createTextNode(json[i].ssid + " - " + json[i].wlan0mac);
                    tag.appendChild(tag2);
                    list.appendChild(tag);
                }


            } else {

                alert(BaseEnclosureRouter._getInstance().language['errorloadingdata'])
                BaseEnclosureRouter._getInstance().setVisible(false);
            }

        }





    }

    _addRouter() {

        BaseEnclosureRouter._getInstance()._clearform();
        document.getElementById('slcenclosure').disabled = true;
        document.getElementById('lyrrouter').className = "d-none";
        document.getElementById('lyrrouterdata').className = "";
        document.getElementById('btnaddarouter').disabled = true;
        document.getElementById('btneditrouter').disabled = true;
        document.getElementById('btndeleterouter').disabled = true;
        BaseEnclosureRouter._getInstance().addmode = true;
        BaseEnclosureRouter._getInstance().idrouter = 0;

    }

    _editRouter() {

        let ajaxobj;
        let json;
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open('GET', BaseEnclosureRouter._getInstance().getRESTURL() + "EnclosureRouters/EnclosureRouter/" + document.getElementById('slcrouter').value, false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {

            try {

                json = JSON.parse(ajaxobj.responseText);
                BaseEnclosureRouter._getInstance()._addRouter();
                document.getElementById('lyrrouter').className = "d-none";
                document.getElementById('txtssid').value = json.ssid;
                document.getElementById('txtwlan0mac').value = json.wlan0mac;
                BaseEnclosureRouter._getInstance().addmode = false;
                try {
                    BaseEnclosureRouter._getInstance().idrouter = parseInt(document.getElementById('slcrouter').value, 10);
                } catch (e2) {
                    BaseEnclosureRouter._getInstance().idrouter = 0;
                }

            } catch (e) {


                alert(BaseEnclosureRouter._getInstance().language['errorloadingdata'])
                BaseEnclosureRouter._getInstance().setVisible(false);


            }

        } else {

            alert(BaseEnclosureRouter._getInstance().language['errorloadingdata'])
            BaseEnclosureRouter._getInstance().setVisible(false);


        }
    }

    _deleteRouter() {

        let ajaxobj;

        ajaxobj = new XMLHttpRequest();
        ajaxobj.open('DELETE', BaseEnclosureRouter._getInstance().getRESTURL() + "EnclosureRouters/EnclosureRouter/" + document.getElementById('slcrouter').value, false)
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {

            alert(BaseEnclosureRouter._getInstance().language['routerdeleted']);
            BaseEnclosureRouter._getInstance()._showmainpage();



        } else {


            alert(BaseEnclosureRouter._getInstance().language['errordeleterouter']);


        }

    }

    _clearform() {

        document.getElementById('txtssid').value = "";
        document.getElementById('txtwlan0mac').value = "";


    }

    _isValidMacAddress(macAdd)
    {

        let RegExPattern;
        let retval = false;

        retval = false;
        RegExPattern = /^[0-9a-fA-F:]+$/;

        if ((macAdd.match(RegExPattern)) && macAdd.length == 17)
        {
            retval = true;
        }

        return retval;


    }

    _isValidSSID(ssid) {

        let retval;
        retval = false;


        if (ssid != undefined && ssid != null && ssid.trim() != "" && ssid.trim().length >= 5 && ssid.trim().toUpperCase().substr(0, 4) == "CHL-") {

            retval = true;

        }

        return retval;


    }

    _save() {


        let ajaxobj;
        let json;





        if (BaseEnclosureRouter._getInstance()._isValidSSID(document.getElementById('txtssid').value) == false) {

            alert(BaseEnclosureRouter._getInstance().language['ssidnovalid']);

        } else if (BaseEnclosureRouter._getInstance()._isValidMacAddress(document.getElementById('txtwlan0mac').value) == false) {

            alert(BaseEnclosureRouter._getInstance().language['macnovalid']);


        } else {

            json = new Object();
            json.id = BaseEnclosureRouter._getInstance().idrouter;
            json.ssid = document.getElementById('txtssid').value.trim();
            json.wlan0mac = document.getElementById('txtwlan0mac').value.trim();

            try {
                json.enclosure = parseInt(document.getElementById('slcenclosure').value.trim(), 10);
            } catch (e) {
                json.enclosure = 0;


            }
            json = JSON.stringify(json);
            ajaxobj = new XMLHttpRequest();
            if (BaseEnclosureRouter._getInstance().addmode == true) {
                ajaxobj.open('POST', BaseEnclosureRouter._getInstance().getRESTURL() + "EnclosureRouters/EnclosureRouter", false);

            } else {

                ajaxobj.open('PUT', BaseEnclosureRouter._getInstance().getRESTURL() + "EnclosureRouters/EnclosureRouter/" + document.getElementById('slcrouter').value, false);



            }
            ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseEnclosureRouter._getInstance().getAppsContext().getUserConfig().getValue("user").token)
            ajaxobj.send(json);
            if (ajaxobj.status == 201 || ajaxobj.status == 200) {

                if (BaseEnclosureRouter._getInstance().addmode == true) {

                    alert(BaseEnclosureRouter._getInstance().language['routeradded']);
                } else {

                    alert(BaseEnclosureRouter._getInstance().language['routerupdated']);

                }
                BaseEnclosureRouter._getInstance()._showmainpage();

            } else {

                if (BaseEnclosureRouter._getInstance().addmode == true) {

                    alert(BaseEnclosureRouter._getInstance().language['erroraddrouter']);
                } else {

                    alert(BaseEnclosureRouter._getInstance().language['errorupdaterouter']);

                }



            }

        }

    }

    static _getInstance() {


        return BaseEnclosureRouter.prototype.obj;
    }

}