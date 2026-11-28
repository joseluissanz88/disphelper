<?php

namespace App\Base\DTO;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of UsersDTO
 *
 * @author LingMoy
 */
class EnclosureReminderDTO {

    public $id;
    public $reminder;
    public $deviceusername;
    public $deviceuserlastname;
    public $deviceuserimage;
    public $deviceuserformatimage;
    public $deviceusermobile;
    public $enclosure;
    public $enclosurename;

    function __construct($id = 0, $reminder = "", $deviceusername = "", $deviceuserlastname = "", $deviceuserimage = NULL, $deviceuserformatimage = "", $deviceusermobile = 0, $enclosure = 0, $enclosurename = "") {

        $this->id = $id;
        $this->reminder = $reminder;
        $this->deviceusername = $deviceusername;
        $this->deviceuserlastname = $deviceuserlastname;
        $this->deviceuserimage = $deviceuserimage;
        $this->deviceuserformatimage = $deviceuserformatimage;
        $this->deviceusermobile = $deviceusermobile;
        $this->enclosure = $enclosure;
        $this->enclosurename = $enclosurename;
    }

    
    function getId() {
        return $this->id;
    }

    function getReminder() {
        return $this->reminder;
    }

    function getDeviceusername() {
        return $this->deviceusername;
    }

    function getDeviceuserlastname() {
        return $this->deviceuserlastname;
    }

    function getDeviceuserimage() {
        return $this->deviceuserimage;
    }

    function getDeviceuserformatimage() {
        return $this->deviceuserformatimage;
    }

    function getDeviceusermobile() {
        return $this->deviceusermobile;
    }

    function getEnclosure() {
        return $this->enclosure;
    }

    function getEnclosurename() {
        return $this->enclosurename;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setReminder($reminder): void {
        $this->reminder = $reminder;
    }

    function setDeviceusername($deviceusername): void {
        $this->deviceusername = $deviceusername;
    }

    function setDeviceuserlastname($deviceuserlastname): void {
        $this->deviceuserlastname = $deviceuserlastname;
    }

    function setDeviceuserimage($deviceuserimage): void {
        $this->deviceuserimage = $deviceuserimage;
    }

    function setDeviceuserformatimage($deviceuserformatimage): void {
        $this->deviceuserformatimage = $deviceuserformatimage;
    }

    function setDeviceusermobile($deviceusermobile): void {
        $this->deviceusermobile = $deviceusermobile;
    }

    function setEnclosure($enclosure): void {
        $this->enclosure = $enclosure;
    }

    function setEnclosurename($enclosurename): void {
        $this->enclosurename = $enclosurename;
    }


    
}
