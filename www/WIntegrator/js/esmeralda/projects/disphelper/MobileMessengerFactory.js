class MobileMessengerFactory {

  static getInstance(messenge,config=new Array(),successcallback=null,errorcallback=null){

    let retval;
    retval=null;
    if (messenge.trim().toUpperCase()=="WHATSAPP") {

      retval=new WhatsAppMessenger(config,successcallback,errorcallback);

    }

    else if (messenge.trim().toUpperCase()=="SMS") {

      retval=new SMSMessenger(config,successcallback,errorcallback);

    }

    return retval;

  }



}
