var currenttoken;
var resturl;
var role;
var runonce = false

function updatetable() {

    let ajaxobj;
    let ajaxdata;

    ajaxdata = "";
    ajaxobj = new XMLHttpRequest();

    if (role.id == 4) {
        ajaxobj.open("GET", resturl + "/EnclosureReminders/EnclosureReminder", true);
    }

    ajaxobj.onreadystatechange = function () {

        if (ajaxobj.readyState == 4) {
            if (ajaxobj.status == 200) {

                try {
                    ajaxdata = JSON.parse(ajaxobj.responseText);

                } catch (e) {

                }
            }




            postMessage(ajaxdata);





        }


    }
    ajaxobj.setRequestHeader("Authorization", "Bearer: " + currenttoken)
    ajaxobj.send();





}


onmessage = function (e) {

    let data;
    data = JSON.parse(e.data);

    currenttoken = data[0];
    resturl = data[1];
    role = data[2];
    if (runonce == false) {
        runonce = true;
        setTimeout(updatetable, 500);
    } else {
        setTimeout(updatetable, 500);
    }
};