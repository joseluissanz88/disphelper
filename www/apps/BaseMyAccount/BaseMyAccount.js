"use strict"

class BaseMyAccount extends  IntegratorApp {

    constructor() {

        super();
        this.appname = "";
        this.language = new Array();
        this.accountjson = null;
        BaseMyAccount.prototype.obj = this;
    }

    init() {
        this.imageniniciar = new Image();
        this.imageniniciar.src = this.getURLResource("resources/images/startbasemyaccount.jpg");
        this.imagenparar = new Image();
        this.imagenparar.src = this.getURLResource("resources/images/stopbasemyaccount.jpg");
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

        let pagelanguage;
        let ajaxobj;
        let enclosurestype;
        let enclosure;
        let user;

        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("GET", this.getRESTURL() + "Enclosures/Enclosuretype", true);
        ajaxobj.onreadystatechange = function () {

            if (ajaxobj.readyState == 4) {

                if (ajaxobj.status == 200) {

                    try {
                        enclosurestype = JSON.parse(ajaxobj.responseText);
                        ajaxobj.open("GET", BaseMyAccount._getInstance().getRESTURL() + "Users/User/" + BaseMyAccount._getInstance().getAppsContext().getUserConfig().getValue("user").id, true);
                        ajaxobj.onreadystatechange = function () {

                            if (ajaxobj.readyState == 4) {

                                if (ajaxobj.status == 200) {
                                    try {
                                        user = JSON.parse(ajaxobj.responseText);
                                        pagelanguage = new Array();
                                        pagelanguage[0] = BaseMyAccount._getInstance().language['email'];
                                        pagelanguage[1] = BaseMyAccount._getInstance().language['password'];
                                        pagelanguage[2] = BaseMyAccount._getInstance().language['name'];
                                        pagelanguage[3] = BaseMyAccount._getInstance().language['lastname'];
                                        pagelanguage[4] = BaseMyAccount._getInstance().language['publichealtinfo'];
                                        pagelanguage[5] = BaseMyAccount._getInstance().language['image'];
                                        pagelanguage[6] = BaseMyAccount._getInstance().language['phone'];
                                        pagelanguage[7] = BaseMyAccount._getInstance().language['descriptionphone'];
                                        pagelanguage[8] = BaseMyAccount._getInstance().language['address'];
                                        pagelanguage[9] = BaseMyAccount._getInstance().language['country'];
                                        pagelanguage[10] = BaseMyAccount._getInstance().language['city'];
                                        pagelanguage[11] = BaseMyAccount._getInstance().language['state'];
                                        pagelanguage[12] = BaseMyAccount._getInstance().language['postcode'];
                                        pagelanguage[13] = BaseMyAccount._getInstance().language['enclosuretype'];
                                        pagelanguage[14] = BaseMyAccount._getInstance().language['edit'];
                                        pagelanguage[15] = BaseMyAccount._getInstance().language['close'];


                                        BaseMyAccount._getInstance().setAppTitle(BaseMyAccount._getInstance().language.appname);
                                        BaseMyAccount._getInstance().writePageFromFile("resources/pages/mainmyaccount.html", false, ...pagelanguage);
                                        document.getElementById("slcenclosuretype").innerHTML = "";
                                        for (let i = 0; i < enclosurestype.length; i++) {


                                            enclosure = document.createElement("option");
                                            enclosure.setAttribute('value', enclosurestype[i].id);
                                            enclosure.appendChild(document.createTextNode(enclosurestype[i].type));
                                            document.getElementById("slcenclosuretype").appendChild(enclosure);




                                        }

                                        document.getElementById('txtemail').value = user.email;
                                        document.getElementById('txtname').value = user.name;
                                        document.getElementById('txtlastname').value = user.lastname;
                                        document.getElementById('txtpublichealtinfo').value = user.publichealtinfo;
                                        document.getElementById('imgusuario').src = user.image;
                                        document.getElementById('txtphone').value = user.phone;
                                        document.getElementById('txtdescriptionphone').value = user.descriptionphone;
                                        document.getElementById('txtaddress').value = user.address;
                                        document.getElementById('txtcountry').value = user.country;
                                        document.getElementById('txtcity').value = user.city;
                                        document.getElementById('txtstate').value = user.state;
                                        document.getElementById('txtpostalcode').value = user.postalcode;
                                        document.getElementById("slcenclosuretype").value = user.enclosuretype;

                                        if (user.role == 1) {


                                            document.getElementById('lyraddressphones').className = "d-none";

                                        }

                                        if (user.role == 2) {


                                            document.getElementById('lyraddress').className = "d-none";
                                            document.getElementById('txtphone').disabled=true;
                                            document.getElementById('txtdescriptionphone').disabled=true;
                                            
                                        }

                                        if (user.role != 2) {

                                            document.getElementById('lyrpublichealtinfoimage').className = "d-none";

                                        }

                                        if (user.role != 4) {

                                            document.getElementById('lyrenclouretype').className = "d-none";
                                        }

                                        if (document.getElementById('btnaddedit') != null) {

                                            document.getElementById('btnaddedit').onclick = BaseMyAccount._getInstance()._editaccount;
                                        }

                                        if (document.getElementById('btnclose') != null) {

                                            document.getElementById('btnclose').onclick = BaseMyAccount._getInstance()._closewindow;
                                        }
                                        if (document.getElementById('txtimage') != null) {

                                            document.getElementById('txtimage').onchange = BaseMyAccount._getInstance()._loadimage;
                                        }

                                        BaseMyAccount._getInstance().setVisible(true);



                                    } catch (e) {

                                        BaseMyAccount._getInstance().setVisible(false);
                                        alert(BaseMyAccount._getInstance().language['errorloadingdata']);

                                    }

                                } else {

                                    BaseMyAccount._getInstance().setVisible(false);
                                    alert(BaseMyAccount._getInstance().language['errorloadingdata']);
                                }

                            }

                        }
                        ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseMyAccount._getInstance().getAppsContext().getUserConfig().getValue("user").token)
                        ajaxobj.send(null);



                    } catch (e) {

                        BaseMyAccount._getInstance().setVisible(false);
                        alert(BaseMyAccount._getInstance().language['errorloadingdata']);

                    }
                } else {

                    BaseMyAccount._getInstance().setVisible(false);
                    alert(BaseMyAccount._getInstance().language['errorloadingdata']);
                }

            }

        }
        ajaxobj.setRequestHeader("Authorization", "Bearer: " + this.getAppsContext().getUserConfig().getValue("user").token)
        ajaxobj.send(null);

    }

    _editaccount() {

        let normalexecution;
        let jsonobject;
        let ajaxobj;

        normalexecution = true;

        if (document.getElementById('txtpassword').value.trim() == "") {

            alert(BaseMyAccount._getInstance().language['passwordnovalid']);
            normalexecution = false;

        } else if (document.getElementById('txtname').value.trim() == "") {

            alert(BaseMyAccount._getInstance().language['namenovalid']);
            normalexecution = false;

        } else if (BaseMyAccount._getInstance().getAppsContext().getUserConfig().getValue('user').role.id != 4 && document.getElementById('txtlastname').value.trim() == "") {

            alert(BaseMyAccount._getInstance().language['lastnamenovalid']);
            normalexecution = false;

        } else if (BaseMyAccount._getInstance().getAppsContext().getUserConfig().getValue('user').role.id != 1) {

            if (BaseMyAccount._getInstance()._isValidPhone(document.getElementById('txtphone').value.trim()) == false) {

                alert(BaseMyAccount._getInstance().language['phonenovalid']);
                normalexecution = false;

            } else if (document.getElementById('txtdescriptionphone').value.trim() == "") {

                alert(BaseMyAccount._getInstance().language['descriptionphonenovalid']);
                normalexecution = false;


            } else if (BaseMyAccount._getInstance().getAppsContext().getUserConfig().getValue('user').role.id != 2) {

                if (document.getElementById('txtaddress').value.trim() == "") {

                    alert(BaseMyAccount._getInstance().language['addressnovalid']);
                    normalexecution = false;

                } else if (document.getElementById('txtcountry').value.trim() == "") {

                    alert(BaseMyAccount._getInstance().language['countrynovalid']);
                    normalexecution = false;

                } else if (document.getElementById('txtcity').value.trim() == "") {

                    alert(BaseMyAccount._getInstance().language['citynovalid']);
                    normalexecution = false;

                } else if (document.getElementById('txtstate').value.trim() == "") {

                    alert(BaseMyAccount._getInstance().language['statenovalid']);
                    normalexecution = false;

                } else if (document.getElementById('txtpostalcode').value.trim() == "") {

                    alert(BaseMyAccount._getInstance().language['postalcodenovalid']);
                    normalexecution = false;

                }

            }
        }

        if (normalexecution == true) {

            jsonobject = new Object();
            jsonobject.id = 0;
            jsonobject.email = document.getElementById('txtemail').value.trim();
            jsonobject.password = document.getElementById('txtpassword').value.trim();
            jsonobject.role = BaseMyAccount._getInstance().getAppsContext().getUserConfig().getValue('user').role.id;
            jsonobject.name = document.getElementById('txtname').value.trim();
            jsonobject.lastname = document.getElementById('txtlastname').value.trim();
            jsonobject.publichealtinfo = document.getElementById('txtpublichealtinfo').value.trim();
            jsonobject.image = document.getElementById('imgusuario').src;
            jsonobject.phone = document.getElementById('txtphone').value.trim();
            jsonobject.descriptionphone = document.getElementById('txtdescriptionphone').value.trim();
            jsonobject.address = document.getElementById('txtaddress').value.trim();
            jsonobject.country = document.getElementById('txtcountry').value.trim();
            jsonobject.city = document.getElementById('txtcity').value.trim();
            jsonobject.state = document.getElementById('txtstate').value.trim();
            jsonobject.postalcode = document.getElementById('txtpostalcode').value.trim();
            jsonobject.enclosuretype = document.getElementById('slcenclosuretype').value.trim();
            jsonobject.tutor = 0;
            ajaxobj = new XMLHttpRequest();
            ajaxobj.open("PUT", BaseMyAccount._getInstance().getRESTURL() + "Users/User/" + BaseMyAccount._getInstance().getAppsContext().getUserConfig().getValue("user").id, true);
            ajaxobj.onreadystatechange = function () {

                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 200) {

                        alert(BaseMyAccount._getInstance().language['accoutdataupdate']);

                    } else {

                        alert(BaseMyAccount._getInstance().language['errorupdatingacountdata']);


                    }
                }
            }

            ajaxobj.setRequestHeader("Authorization", "Bearer: " + BaseMyAccount._getInstance().getAppsContext().getUserConfig().getValue("user").token)
            ajaxobj.setRequestHeader("Content-type", "text/json");
            ajaxobj.send(JSON.stringify(jsonobject));


        }


    }

    _closewindow() {



        BaseMyAccount._getInstance().setVisible(false);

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


        return BaseMyAccount.prototype.obj;


    }

}       