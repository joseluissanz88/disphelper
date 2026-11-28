class GeoDecodeDTO {


  constructor(latitude=0,longitude=0,country="",state="",city="",address="",postalcode="",mapurl="") {

    this.latitude=latitude;
    this.longitude=longitude;
    this.country=country;
    this.state=state;
    this.city=city;
    this.address=address;
    this.postalcode=postalcode
    this.mapurl=mapurl;

  }


  setLatitude(latitude) {

    this.latitude=latitude;


  }


  getLatitude() {

    return this.latitude;


  }


  setLongitude(longitude) {

    this.longitude=longitude;


  }


  getLongitude() {

    return this.logitude;


  }



    setCountry(country) {

      this.country=country;


    }


    getCountry() {

      return this.country;


    }


      setState(longitude) {

        this.state=state;


      }


      getState() {

        return this.state;


      }


        setCity(city) {

          this.city=city;


        }


        getCity() {

          return this.city;


        }


        setAddress(address) {

            this.address=address;


        }


        getLAddress() {

          return this.address;


        }


        setPostalcode(postalcode) {

            this.postalcode=postalcode;


        }


        getPostalcode() {

          return this.postalcode;


        }



        setMapurl(mapurl) {

          this.mapurl=mapurl;


        }


        getMapurl() {

          return this.mapurl;


        }


        toString() {

          let retval;
          retval="latitude:" + this.latitude + "\n";
          retval=retval+"longitude:" + this.longitude + "\n";
          retval=retval+"country:" + this.country + "\n";
          retval=retval+"state:" + this.state + "\n";
          retval=retval+"city:" + this.city + "\n";
          retval=retval+"address:" + this.address + "\n";
          retval=retval+"postal code:" + this.postalcode + "\n";
          retval=retval+"map url:" + this.mapurl;
          return retval;

        }

}
