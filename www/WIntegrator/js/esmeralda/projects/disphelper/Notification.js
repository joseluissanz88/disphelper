"use strict";
class Notification {

    constructor() {



    }

    createAlert(id, title, message) {
        if (typeof (cordova) != "undefined") {
            try {
                this.cancelAlert(id)
                cordova.plugins.notification.local.schedule({
                    id: id,
                    title: title,
                    text: message,
                });
            } catch (e) {

            }
        }



    }

    createStickyAlert(id, title, message) {

        if (typeof (cordova) != "undefined") {
            try {
                this.cancelAlert(id)
                cordova.plugins.notification.local.schedule({
                    id: id,
                    title: title,
                    text: message,
                    sticky: true,
                });
            } catch (e) {

            }
        }



    }

    createConfirm(id, title, message, yesbuttonlabel, nobuttonlabel, callback) {

        if (typeof (cordova) != "undefined") {
            try {
                this.cancelAlert(id);



                cordova.plugins.notification.local.schedule({
                    id: id,
                    title: title,
                    text: message,
                    actions: [
                        {id: 'yes', title: yesbuttonlabel},
                        {id: 'no', title: nobuttonlabel}
                    ]

                });

                if (typeof (callback) == "function") {

                    cordova.plugins.notification.local.on("yes", callback, this);
                    cordova.plugins.notification.local.on("no", callback, this);
                }


            } catch (e) {

            }
        }



    }

    createStickyConfirm(id, title, message, yesbuttonlabel, nobuttonlabel, callback) {

        if (typeof (cordova) != "undefined") {
            try {
                this.cancelAlert(id)
                cordova.plugins.notification.local.schedule({
                    id: id,
                    title: title,
                    text: message,
                    sticky: true,
                    actions: [
                        {id: 'yes', title: yesbuttonlabel},
                        {id: 'no', title: nobuttonlabel}
                    ]
                });

                if (typeof (callback) == "function") {

                    cordova.plugins.notification.local.on("yes", callback, this);
                    cordova.plugins.notification.local.on("no", callback, this);
                }

            } catch (e) {

            }
        }



    }


    updateStickyConfirm(id, title, message, yesbuttonlabel, nobuttonlabel) {

        if (typeof (cordova) != "undefined") {
            try {
                cordova.plugins.notification.local.update({
                    id: id,
                    title: title,
                    text: message,
                    sticky: true,
                    actions: [
                        {id: 'yes', title: yesbuttonlabel},
                        {id: 'no', title: nobuttonlabel}
                    ]
                });

      
            } catch (e) {

            }
        }



    }



    cancelAlert(id) {

        if (typeof (cordova) != "undefined") {
            try {
                cordova.plugins.notification.local.clear(id);
                cordova.plugins.notification.local.cancel(id);
            } catch (e) {

            }
        }

    }

    static getInstance() {


        if (Notification.prototype.obj instanceof Notification == false) {//if


            Notification.prototype.obj = new Notification()


        }//if

        return Notification.prototype.obj;


    }

}

