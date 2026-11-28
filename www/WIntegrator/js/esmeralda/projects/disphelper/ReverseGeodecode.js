class ReverseGeodecode {

    constructor(apikey = "", successcallback = null, errorcallback = null) {

        this.apikey = apikey;
        this.successcallback = successcallback;
        this.errorcallback = errorcallback;
    }

    setApikey(apikey) {

        this.apikey = apikey;
    }

    getApikey() {

        return this.apikey;
    }

    setSuccesscallback(successcallback) {

        this.successcallback = successcallback;
    }

    getSuccesscallback() {

        return this.successcallback;
    }

    setErrorcallback(errorcallback) {

        this.errorcallback = errorcallback;
    }

    getErrorcallback() {

        return this.errorcallback;
    }

    getCurrentPosition() {


        let successresponse;
        let errorresponse;
        let obj;
        if (typeof (cordova) != "undefined") {

            successresponse = this.successcallback;
            errorresponse = this.errorresponse;
            obj = this;
            navigator.geolocation.getCurrentPosition(function (position) {

                let latitude;
                let longitude;
                latitude = position.coords.latitude;
                longitude = position.coords.longitude;
                obj.getPosition(latitude, longitude);
            },
                    function (err) {

                        if (typeof (errorresponse) == "function") {
                            errorresponse(err);
                        }


                    }
            , {enableHighAccuracy: true});
        }

    }

    getPosition(latitude, longitude) {


        let successresponse;
        let errorresponse;
        let ajaxobj;
        let json;
        if (typeof (cordova) != "undefined") {
            successresponse = this.successcallback;
            errorresponse = this.errorresponse;
            json = {
                "location": {
                    "latLng": {
                        "lat": latitude,
                        "lng": longitude
                    }
                },
                "options": {
                    "thumbMaps": true
                },
                "includeNearestIntersection": true,
                "includeRoadMetadata": true
            }

            json = JSON.stringify(json);
            ajaxobj = new XMLHttpRequest();
            ajaxobj.open("POST", "https://www.mapquestapi.com/geocoding/v1/reverse?key=" + this.apikey, true);
            ajaxobj.onreadystatechange = function () {

                let jsonobj;
                let retval;
                if (ajaxobj.readyState == 4) {

                    if (ajaxobj.status == 200) {



                        try {

                            jsonobj = JSON.parse(ajaxobj.responseText);
                            if (jsonobj.info.statuscode == 0) {


                                if (typeof (successresponse) == "function") {

                                    retval = new GeoDecodeDTO(jsonobj.results[0].providedLocation.latLng.lat, jsonobj.results[0].providedLocation.latLng.lng, jsonobj.results[0].locations[0].adminArea1, jsonobj.results[0].locations[0].adminArea3, jsonobj.results[0].locations[0].adminArea5, jsonobj.results[0].locations[0].street, jsonobj.results[0].locations[0].postalCode, "http://maps.google.com/maps?q=" + jsonobj.results[0].providedLocation.latLng.lat + "," + jsonobj.results[0].providedLocation.latLng.lng);
                                    successresponse(retval);
                                }



                            } else {



                                if (typeof (errorresponse) == "function") {
                                    errorresponse(new Error("Bad map response"));
                                }

                            }
                        } catch (e) {

                            if (typeof (errorresponse) == "function") {
                                errorresponse(e);
                            }


                        }



                    } else {
                        if (typeof (errorresponse) == "function") {
                            errorresponse(ajaxobj.responseText);
                        }


                    }
                }


            }
            ajaxobj.setRequestHeader("Content-type", "application/json");
            ajaxobj.send(json);
        }
    }

}
