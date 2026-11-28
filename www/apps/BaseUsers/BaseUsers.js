"use strict"



class BaseUsers extends  IntegratorApp {

    constructor() {

        super();
        this.appname = "";
        this.language = new Array();
        this._userid = 0;
        this._mode_ = "add";
        BaseUsers.prototype.obj = this;
    }

    init() {
        this.imageniniciar = new Image();
        this.imageniniciar.src = this.getURLResource("resources/images/startbaseusers.jpg");
        this.imagenparar = new Image();
        this.imagenparar.src = this.getURLResource("resources/images/stopbaseusers.jpg");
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


        return this.imageniniciar;
    }

    getStopImage() {


        return this.imagenparar;
    }

    getConfigPanel() {


        return this.panel;
    }
    setVisible(visible) {

        super.setVisible(visible);
        if (visible == false) {


            WIntegratorLogic.hiddenapp();
        }

    }
    _showmainpage() {

        let ajaxobj;
        let list;
        let pagelanguage;

        pagelanguage = new Array();
        pagelanguage[0] = BaseUsers._getInstance().language['accounts'];
        pagelanguage[1] = BaseUsers._getInstance().language['addaccount'];
        pagelanguage[2] = BaseUsers._getInstance().language['editaccount'];
        pagelanguage[3] = BaseUsers._getInstance().language['deleteaccount'];
        pagelanguage[4] = BaseUsers._getInstance().language['email'];
        pagelanguage[5] = BaseUsers._getInstance().language['password'];
        pagelanguage[6] = BaseUsers._getInstance().language['roles'];
        pagelanguage[7] = BaseUsers._getInstance().language['name'];
        pagelanguage[8] = BaseUsers._getInstance().language['lastname'];
        pagelanguage[9] = BaseUsers._getInstance().language['publichealtinfo'];
        pagelanguage[10] = BaseUsers._getInstance().language['image'];
        pagelanguage[11] = BaseUsers._getInstance().language['tutors'];
        pagelanguage[12] = BaseUsers._getInstance().language['phone'];
        pagelanguage[13] = BaseUsers._getInstance().language['descriptionphone'];
        pagelanguage[14] = BaseUsers._getInstance().language['address'];
        pagelanguage[15] = BaseUsers._getInstance().language['country'];
        pagelanguage[16] = BaseUsers._getInstance().language['city'];
        pagelanguage[17] = BaseUsers._getInstance().language['state'];
        pagelanguage[18] = BaseUsers._getInstance().language['postcode'];
        pagelanguage[19] = BaseUsers._getInstance().language['enclosuretype'];
        pagelanguage[20] = BaseUsers._getInstance().language['save'];
        pagelanguage[21] = BaseUsers._getInstance().language['cancel'];
        BaseUsers._getInstance().setAppTitle(BaseUsers._getInstance().language.appname);
        BaseUsers._getInstance().writePageFromFile("resources/pages/mainusers.html", false, ...pagelanguage);

        try {
            BaseUsers._getInstance()._loadForm();
            BaseUsers._getInstance().setVisible(true);





        } catch (e) {

            alert(BaseUsers._getInstance().language['errorloadingdata']);

        }



    }

    _clearForm() {

        document.getElementById('txtemail').value = "";
        document.getElementById('txtpassword').value = "";
        document.getElementById('txtname').value = "";
        document.getElementById('txtlastname').value = "";
        document.getElementById('txtpublichealtinfo').value = "";
        document.getElementById('imgusuario').src = "";
        document.getElementById('txtphone').value = "";
        document.getElementById('txtdescriptionphone').value = "";
        document.getElementById('txtaddress').value = "";
        document.getElementById('txtcountry').value = "";
        document.getElementById('txtcity').value = "";
        document.getElementById('txtstate').value = "";
        document.getElementById('txtpostalcode').value = "";
    }

    _loadForm() {


        BaseUsers._getInstance()._loadUserList();
        BaseUsers._getInstance()._loadRoleList();
        if (BaseUsers._getInstance().getAppsContext().getUserConfig().getValue('user').role.id == 1) {
            BaseUsers._getInstance()._loadTutorList();
            BaseUsers._getInstance()._loadEnclosureTypeList();
            document.getElementById('lyrrole').className = "";
        } else {

            document.getElementById('lyrrole').className = "d-none";

        }

        if (document.getElementById('slcuser').value == "") {

            document.getElementById('btneditaccount').disabled = true;
            document.getElementById('btndeleteaccount').disabled = true;

        }

        document.getElementById('btnaddaccount').onclick = BaseUsers._getInstance()._addAccount;
        document.getElementById('btneditaccount').onclick = BaseUsers._getInstance()._editAccount;
        document.getElementById('btndeleteaccount').onclick = BaseUsers._getInstance()._deleteAccount;
        document.getElementById('txtimage').onchange = BaseMyAccount._getInstance()._loadimage;
        document.getElementById('slcrole').onchange = BaseUsers._getInstance()._showGUI;
        document.getElementById('btnsave').onclick = BaseUsers._getInstance()._save;
        document.getElementById('btncancel').onclick = BaseUsers._getInstance()._showmainpage;

    }

    _loadUserList() {

        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;

        list = document.getElementById('slcuser');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "Users/User", false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {

            json = JSON.parse(ajaxobj.responseText);


            for (let i = 0; i < json.length; i++) {
                if (json[i].id != BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").id) {

                    tag = document.createElement('option');
                    tag.setAttribute('value', json[i].id);
                    tag2 = document.createTextNode(json[i].name + " " + json[i].lastname);
                    tag.appendChild(tag2);
                    list.appendChild(tag);
                }
            }

        } else {

            throw new Error(BaseUsers._getInstance().language['errorloadingdata'])

        }

    }

    _loadRoleList() {

        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;

        list = document.getElementById('slcrole');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "Users/Role", false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {

            json = JSON.parse(ajaxobj.responseText);

            for (let i = 0; i < json.length; i++) {
                tag = document.createElement('option');
                tag.setAttribute('value', json[i].id);
                tag2 = document.createTextNode(json[i].role);
                tag.appendChild(tag2);
                list.appendChild(tag);
            }

        } else {

            throw new Error(BaseUsers._getInstance().language['errorloadingdata'])

        }

    }

    _loadTutorList() {

        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;

        list = document.getElementById('slctutor');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "Tutors/Tutor", false);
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

    _loadEnclosureTypeList() {



        let ajaxobj;
        let list;
        let json;
        let tag;
        let tag2;

        list = document.getElementById('slcenclosuretype');
        list.innerHTML = "";
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "Enclosures/Enclosuretype", false);
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);
        if (ajaxobj.status == 200) {

            json = JSON.parse(ajaxobj.responseText);

            for (let i = 0; i < json.length; i++) {
                tag = document.createElement('option');
                tag.setAttribute('value', json[i].id);
                tag2 = document.createTextNode(json[i].type);
                tag.appendChild(tag2);
                list.appendChild(tag);
            }

        } else {

            throw new Error(BaseUsers._getInstance().language['errorloadingdata'])

        }




    }

    _addAccount() {


        BaseUsers._getInstance()._mode = "add";
        document.getElementById('slcuser').disabled = true;
        document.getElementById('btnaddaccount').disabled = true;
        document.getElementById('btneditaccount').disabled = true;
        document.getElementById('btndeleteaccount').disabled = true;
        BaseUsers._getInstance()._showGUI();
        document.getElementById('lyruser').className = "d-none";
        BaseUsers._getInstance()._userid = 0;

    }

    _showGUI() {


        if (BaseUsers._getInstance().getAppsContext().getUserConfig().getValue('user').role.id == 1) {

            if (document.getElementById('slcrole').value == 1) {

                BaseUsers._getInstance()._showdadminGUI()

            } else if (document.getElementById('slcrole').value == 2) {

                BaseUsers._getInstance()._showdeviceuserGUI()
            } else if (document.getElementById('slcrole').value == 3) {

                BaseUsers._getInstance()._showTutorGUI()


            } else if (document.getElementById('slcrole').value == 4) {

                BaseUsers._getInstance()._showEnclosure()


            }


        } else {

            BaseUsers._getInstance()._showdeviceuserGUI()

        }



    }

    _showdadminGUI() {

        document.getElementById('lyrlastname').className = "";
        document.getElementById('lyrpublichealtinfoimage').className = "d-none";
        document.getElementById('lyrrole').className = "";
        document.getElementById('lyrtutor').className = "d-none";
        document.getElementById('lyraddressphones').className = "d-none";
        document.getElementById('lyraddress').className = "d-none";
        document.getElementById('lyrenclouretype').className = "d-none";
        document.getElementById('lyraccount').className = "";


    }

    _showdeviceuserGUI() {

        document.getElementById('lyrlastname').className = "";
        document.getElementById('lyrpublichealtinfoimage').className = "";


        if (BaseUsers._getInstance().getAppsContext().getUserConfig().getValue('user').role.id == 1) {

            document.getElementById('lyrtutor').className = "";

        } else {

            document.getElementById('lyrtutor').className = "d-none";

        }


        document.getElementById('lyraddressphones').className = "";
        document.getElementById('lyraddress').className = "d-none"
        document.getElementById('lyrenclouretype').className = "d-none";
        document.getElementById('lyraccount').className = "";



    }

    _showTutorGUI() {
        document.getElementById('lyrlastname').className = "";
        document.getElementById('lyrpublichealtinfoimage').className = "d-none";
        document.getElementById('lyrtutor').className = "d-none";
        document.getElementById('lyraddressphones').className = "";
        document.getElementById('lyraddress').className = ""
        document.getElementById('lyrenclouretype').className = "d-none";
        document.getElementById('lyraccount').className = "";

    }

    _showEnclosure() {

        document.getElementById('lyrlastname').className = "d-none";
        document.getElementById('lyrpublichealtinfoimage').className = "d-none";
        document.getElementById('lyrtutor').className = "d-none";
        document.getElementById('lyraddressphones').className = "";
        document.getElementById('lyraddress').className = ""
        document.getElementById('lyrenclouretype').className = "";
        document.getElementById('lyraccount').className = "";


    }

    _editAccount() {

        let ajaxobj;
        let json;
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", BaseUsers._getInstance().getRESTURL() + "Users/User/" + document.getElementById('slcuser').value, true);
        ajaxobj.onreadystatechange = function () {
            if (ajaxobj.readyState == 4) {
                if (ajaxobj.status == 200) {


                    try {

                        json = JSON.parse(ajaxobj.responseText);
                        document.getElementById('txtemail').value = json.email;
                        document.getElementById('txtemail').disabled = true;
                        document.getElementById('txtpassword').value = "";
                        document.getElementById('slcrole').value = json.role;
                        document.getElementById('txtname').value = json.name;
                        document.getElementById('txtlastname').value = json.lastname;
                        document.getElementById('txtpublichealtinfo').value = json.publichealtinfo;
                        document.getElementById('imgusuario').src = json.image;
                        document.getElementById('slctutor').value = json.tutor;
                        document.getElementById('txtphone').value = json.phone;
                        document.getElementById('txtdescriptionphone').value = json.descriptionphone;
                        document.getElementById('txtaddress').value = json.address;
                        document.getElementById('txtcountry').value = json.country;
                        document.getElementById('txtcity').value = json.city;
                        document.getElementById('txtstate').value = json.state;
                        document.getElementById('txtpostalcode').value = json.postalcode;
                        document.getElementById('slcenclosuretype').value = json.enclosuretype;
                        document.getElementById('lyraccount').className = "";
                        BaseUsers._getInstance()._addAccount();
                        document.getElementById('lyruser').className = "";
                        document.getElementById('lyrtutor').className = "d-none";
                        document.getElementById('lyrrole').className = "d-none";
                        BaseUsers._getInstance()._mode = "edit";
                        BaseUsers._getInstance()._userid = json.id;


                    } catch (e) {
                        alert(BaseUsers._getInstance().language['errorloadingdata']);
                        BaseUsers._getInstance().setVisible(false);

                    }

                } else {

                    alert(BaseUsers._getInstance().language['errorloadingdata']);
                    BaseUsers._getInstance().setVisible(false);
                }
            }
        }
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);


    }

    _deleteAccount() {

        let ajaxobj;
        let json;
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("DELETE", BaseUsers._getInstance().getRESTURL() + "Users/User/" + document.getElementById('slcuser').value, true);
        ajaxobj.onreadystatechange = function () {
            if (ajaxobj.readyState == 4) {
                if (ajaxobj.status == 200) {


                    alert(BaseUsers._getInstance().language['accountdelete']);
                    BaseUsers._getInstance()._showmainpage();

                } else {

                    if (ajaxobj.responseText.indexOf('admin can not delete') != -1) {

                        alert(BaseUsers._getInstance().language['admincannotbedelete']);

                    } else if (ajaxobj.responseText.indexOf('tutor can not delete') != -1) {

                        alert(BaseUsers._getInstance().language['tutorcannotbedelete']);

                    } else {
                        alert(BaseUsers._getInstance().language['errordeletingaccount']);
                    }
                }
            }
        }
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);



    }

    _save() {

        let normalexecution;
        let jsonobject;
        let ajaxobj;

        normalexecution = true;

        if (document.getElementById('txtemail').value.trim() == "") {

            alert(BaseUsers._getInstance().language['emailnovalid']);
            normalexecution = false;

        } else if (document.getElementById('txtpassword').value.trim() == "") {

            alert(BaseUsers._getInstance().language['passwordnovalid']);
            normalexecution = false;

        } else if (document.getElementById('txtname').value.trim() == "") {

            alert(BaseUsers._getInstance().language['namenovalid']);
            normalexecution = false;

        } else if (document.getElementById('slcrole').value != 4 && document.getElementById('txtlastname').value.trim() == "") {

            alert(BaseUsers._getInstance().language['lastnamenovalid']);
            normalexecution = false;

        } else if (document.getElementById('slcrole').value != 1) {

            if (BaseUsers._getInstance()._isValidPhone(document.getElementById('txtphone').value.trim()) == false) {

                alert(BaseUsers._getInstance().language['phonenovalid']);
                normalexecution = false;

            } else if (document.getElementById('txtdescriptionphone').value.trim() == "") {

                alert(BaseUsers._getInstance().language['descriptionphonenovalid']);
                normalexecution = false;


            } else if (document.getElementById('slcrole').value != 2) {

                if (document.getElementById('txtaddress').value.trim() == "") {

                    alert(BaseUsers._getInstance().language['addressnovalid']);
                    normalexecution = false;

                } else if (document.getElementById('txtcountry').value.trim() == "") {

                    alert(BaseUsers._getInstance().language['countrynovalid']);
                    normalexecution = false;

                } else if (document.getElementById('txtcity').value.trim() == "") {

                    alert(BaseUsers._getInstance().language['citynovalid']);
                    normalexecution = false;

                } else if (document.getElementById('txtstate').value.trim() == "") {

                    alert(BaseUsers._getInstance().language['statenovalid']);
                    normalexecution = false;

                } else if (document.getElementById('txtpostalcode').value.trim() == "") {

                    alert(BaseUsers._getInstance().language['postalcodenovalid']);
                    normalexecution = false;

                }

            }
        }

        if (normalexecution == true) {

            jsonobject = new Object();
            jsonobject.id = BaseUsers._getInstance()._userid;
            jsonobject.email = document.getElementById('txtemail').value.trim();
            jsonobject.password = document.getElementById('txtpassword').value.trim();

            try {
                if (BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 1) {

                    jsonobject.role = parseInt(document.getElementById('slcrole').value, 10);

                } else if (BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 3) {

                    jsonobject.role = 2

                } else {
                    jsonobject.role = parseInt(BaseUsers._getInstance().getAppsContext().getUserConfig().getValue('user').role.id);
                }
            } catch (e) {

                jsonobject.role = 0;

            }
            jsonobject.name = document.getElementById('txtname').value.trim();
            jsonobject.lastname = document.getElementById('txtlastname').value.trim();
            jsonobject.publichealtinfo = document.getElementById('txtpublichealtinfo').value.trim();

            if (document.getElementById("txtimage").value.trim() != "") {
                jsonobject.image = document.getElementById('imgusuario').src;
            } else {

                jsonobject.image = "";
            }
            jsonobject.phone = document.getElementById('txtphone').value.trim();
            jsonobject.descriptionphone = document.getElementById('txtdescriptionphone').value.trim();
            jsonobject.address = document.getElementById('txtaddress').value.trim();
            jsonobject.country = document.getElementById('txtcountry').value.trim();
            jsonobject.city = document.getElementById('txtcity').value.trim();
            jsonobject.state = document.getElementById('txtstate').value.trim();
            jsonobject.postalcode = document.getElementById('txtpostalcode').value.trim();

            try {

                jsonobject.enclosuretype = parseInt(document.getElementById('slcenclosuretype').value.trim(), 10);

            } catch (e) {
                jsonobject.enclosuretype = 0
            }
            if (document.getElementById('slcrole').value == 2) {

                try {
                    if (BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").role.id == 1) {
                        jsonobject.tutor = parseInt(document.getElementById('slctutor').value, 10);
                    } else {

                        jsonobject.tutor = parseInt(BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").id, 10);
                    }
                } catch (e) {
                    jsonobject.role = 0;
                }
            } else {
                jsonobject.tutor = 0;
            }



            ajaxobj = new XMLHttpRequest();
            if (BaseUsers._getInstance()._mode == "add") {
                ajaxobj.open("POST", BaseUsers._getInstance().getRESTURL() + "Users/User", true);
            } else {

                ajaxobj.open("PUT", BaseUsers._getInstance().getRESTURL() + "Users/User/" + BaseUsers._getInstance()._userid, true);

            }
            ajaxobj.onreadystatechange = function () {

                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 200 || ajaxobj.status == 201) {

                        if (BaseUsers._getInstance()._mode == "add") {
                            alert(BaseUsers._getInstance().language['acountadded']);
                        } else {

                            alert(BaseUsers._getInstance().language['accountdataupdate']);
                        }
                        BaseUsers._getInstance()._showmainpage();
                    } else {

                        if (BaseUsers._getInstance()._mode == "add") {
                            alert(BaseUsers._getInstance().language['erroraddingacount']);
                        } else {

                            alert(BaseUsers._getInstance().language['errorupdatingacountdata']);
                        }

                    }
                }
            }

            ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseUsers._getInstance().getAppsContext().getUserConfig().getValue("user").token)
            ajaxobj.setRequestHeader("Content-type", "text/json");
            ajaxobj.send(JSON.stringify(jsonobject));


        }



    }

    _checkEmail(email)
    {

        let filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        let retval;

        retval = true;

        if (!filter.test(email.value)) {
            retval = false;
        }

        return retval;
    }

    _isValidPhone(phone) {

        let retval;
        let i;
        retval = true



        if (phone.trim() != "") {

            i = 0;
            retval = true;
            while (i < phone.length && retval == true) {

                retval = (phone.charAt(i) >= "0" && phone.charAt(i) <= "9");
                i++;

            }

        } else {

            retval = false;

        }
        return retval
    }

    _loadimage() {

        let files;
        let fr;
        files = document.getElementById('txtimage').files;

        if (FileReader && files && files.length) {
            fr = new FileReader();
            fr.onload = function () {
                document.getElementById('imgusuario').src = fr.result;
            }
            fr.readAsDataURL(files[0]);
        }


    }

    static _getInstance() {


        return BaseUsers.prototype.obj;
    }

}