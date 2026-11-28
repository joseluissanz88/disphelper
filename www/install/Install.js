class Install {

    static init() {

        document.getElementById('dbserveraddress').onchange = Install.disablestep2;
        document.getElementById('dbserverport').onchange = Install.disablestep2;
        document.getElementById('dbserverusername').onchange = Install.disablestep2;
        document.getElementById('dbserverpassword').onchange = Install.disablestep2;
        document.getElementById('dbtablename').onchange = Install.disablestep2;
        document.getElementById('checkconnection').onclick = Install.checkconnection;
        document.getElementById('gotostep1').onclick = Install.gotostep1
        document.getElementById('dbconnection').onsubmit = Install.gotostep2;
        document.getElementById('configurationdata').onsubmit = Install.finish;
        document.getElementById('gotoapplication').onclick = Install.gotoapplication;
    }

    static disablestep2() {

        document.getElementById('gotostep2').disabled = true;
        document.getElementById('gotostep2').className = "btn btn-light";
    }

    static checkconnection() {

        let ajaxobj;
        let json;
        document.getElementById('messagestep1').innerHTML = "";
        json = new Object();
        json.dbserveraddress = document.getElementById("dbserveraddress").value.trim();
        json.dbserverport = document.getElementById("dbserverport").value.trim();
        json.dbserverusername = document.getElementById("dbserverusername").value.trim();
        json.dbserverpassword = document.getElementById("dbserverpassword").value.trim();
        json.dbtablename = document.getElementById("dbtablename").value.trim();
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("POST", "checkdb.php", true);
        ajaxobj.onreadystatechange = function () {

            if (ajaxobj.readyState == 4) {

                if (ajaxobj.status == 200) {

                    document.getElementById('gotostep2').disabled = false;
                    document.getElementById('gotostep2').className = "btn btn-primary";
                } else {

                    document.getElementById('messagestep1').className = "text-danger";
                    document.getElementById('messagestep1').innerHTML = JSON.parse(ajaxobj.responseText);
                }

            }

        }
        ajaxobj.setRequestHeader("Content-type", "text/json");
        ajaxobj.send(JSON.stringify(json));
    }

    static gotostep1() {

        document.getElementById("lyrdbconnection").className = "";
        document.getElementById("lyrconfigurationdata").className = "d-none";
    }

    static gotostep2() {

        document.getElementById("lyrdbconnection").className = "d-none";
        document.getElementById("lyrconfigurationdata").className = "";
        return false;
    }

    static finish() {

        let ajaxobj;
        let json;
        let urlcron;
        let urlcron2;

        document.getElementById('messagestep1').innerHTML = "";


        urlcron = document.getElementById("url").value.trim();
        urlcron2 = document.getElementById("url").value.trim();

        if (urlcron.substring(urlcron.length - 1) != "/") {

            urlcron = urlcron + "/";
            urlcron2 = urlcron2 + "/";

        }
        urlcron = urlcron + "rest/Crons/CheckAlert";
        urlcron2 = urlcron2 + "rest/Crons/CheckBattery";

        json = new Object();
        json.dbserveraddress = document.getElementById("dbserveraddress").value.trim();
        json.dbserverport = document.getElementById("dbserverport").value.trim();
        json.dbserverusername = document.getElementById("dbserverusername").value.trim();
        json.dbserverpassword = document.getElementById("dbserverpassword").value.trim();
        json.dbtablename = document.getElementById("dbtablename").value.trim();
        json.url = document.getElementById("url").value.trim();
        json.smtpserveraddress = document.getElementById("smtpserveraddress").value.trim();
        json.smtpserverport = document.getElementById("smtpserverport").value.trim();
        json.smtpserverfromaddress = document.getElementById("smtpserverfromaddress").value.trim();
        json.smtpserverusername = document.getElementById("smtpserverusername").value.trim();
        json.smtpserverpassword = document.getElementById("smtpserverpassword").value.trim();
        json.smtpsecurity = document.getElementById("smtpsecurity").value.trim();
        json.accountname = document.getElementById("accountname").value.trim();
        json.accountlastname = document.getElementById("accountlastname").value.trim();
        json.accountaddress = document.getElementById("accountaddress").value.trim();
        json.accountpassword = document.getElementById("accountpassword").value.trim();
        ajaxobj = new XMLHttpRequest();
        ajaxobj.open("POST", "install.php", false);
        ajaxobj.setRequestHeader("Content-type", "text/json");
        ajaxobj.send(JSON.stringify(json));
        if (ajaxobj.status == 200) {

            document.getElementById('messagefinish').innerHTML = "No olvide agregar dos tareas programadas que se ejecuten cada minuto y realicen solicitudes a las siguientes URLs:<br><small>" + urlcron + "<br>" + urlcron2 + "</small><br><br> Además es necesario que elimine la carpeta install del directorio donde instaló la aplicación"
            document.getElementById('messagefinish').className = "";
            document.getElementById('lyrconfigurationdata').className = "d-none";
            document.getElementById('lyrfinish').className = "";

        } else {

            try {
                document.getElementById('messagestep2').className = "text-danger";
                document.getElementById('messagestep2').innerHTML = JSON.parse(ajaxobj.responseText)

            } catch (e) {


            }

        }



        return false;
    }

    static gotoapplication() {

        location.href = document.getElementById('url').value.trim();

    }

}



window.onload = Install.init;
