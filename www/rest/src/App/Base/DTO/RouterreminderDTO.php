<?php
namespace App\Base\DTO;
class RouterreminderDTO {

    public $id;
    public $reminder;
    public $enclosurerouter;
    public $deviceusermobile;
    function __construct($id=0, $reminder="", $enclosurerouter=NULL, $deviceusermobile=NULL) {
        $this->id = $id;
        $this->reminder = $reminder;
        $this->enclosurerouter = $enclosurerouter;
        $this->deviceusermobile = $deviceusermobile;
    }
    function getId() {
        return $this->id;
    }

    function getReminder() {
        return $this->reminder;
    }

    function getDeviceusermobile() {
        return $this->deviceusermobile;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setReminder($reminder): void {
        $this->reminder = $reminder;
    }

    function setDeviceusermobile($deviceusermobile): void {
        $this->deviceusermobile = $deviceusermobile;
    }



    
    
}
