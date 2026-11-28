"use strict";
class TTSJS {

    constructor() {

        this.language = "es-ES";

    }

    setLanguage(language) {


        if (language == "en") {
            this.language = "en-GB";


        } else {

            this.language = "es-ES";
        }

    }

    getLanguage() {

        return this.language;

    }

    speak(text) {

        if (typeof (cordova) != "undefined") {
            try {
                TTS.speak({
                    text: text,
                    locale: this.language,
                    rate: 0.75
                }, function () {
             
                }, function (reason) {
                  
                });
            } catch (e) {


            }

        }


    }

    static getInstance() {


        if (TTSJS.prototype.obj instanceof TTSJS == false) {//if


            TTSJS.prototype.obj = new TTSJS()


        }//if

        return TTSJS.prototype.obj;


    }

}

