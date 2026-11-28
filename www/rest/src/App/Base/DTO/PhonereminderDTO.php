<?php

namespace App\Base\DTO;

class PhonereminderDTO {

    public $id;
    public $reminder;
    public $enclosure;
    public $enclosurename;
    public $userphone;
    public $userphonename;
    public $userphonelastname;
            
    public $status;

    public function __construct($id = 0, $reminder = "", $enclosure = 0, $enclosurename="",$userphone = 0,$userphonename="",$userphonelastname="",$status = 0) {
        $this->id = $id;
        $this->reminder = $reminder;
        $this->enclosure = $enclosure;
        $this->enclosurename = $enclosurename;
        $this->userphone = $userphone;
        $this->userphonename=$userphonename;
        $this->userphonelastname=$userphonelastname;    
        $this->status = $status;
    }

   
    function getId() {
        return $this->id;
    }

    function getReminder() {
        return $this->reminder;
    }

    function getEnclosure() {
        return $this->enclosure;
    }

    function getEnclosurename() {
        return $this->enclosurename;
    }

    function getUserphone() {
        return $this->userphone;
    }

    function getUserphonename() {
        return $this->userphonename;
    }

    function getUserphonelastname() {
        return $this->userphonelastname;
    }

    function getStatus() {
        return $this->status;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setReminder($reminder): void {
        $this->reminder = $reminder;
    }

    function setEnclosure($enclosure): void {
        $this->enclosure = $enclosure;
    }

    function setEnclosurename($enclosurename): void {
        $this->enclosurename = $enclosurename;
    }

    function setUserphone($userphone): void {
        $this->userphone = $userphone;
    }

    function setUserphonename($userphonename): void {
        $this->userphonename = $userphonename;
    }

    function setUserphonelastname($userphonelastname): void {
        $this->userphonelastname = $userphonelastname;
    }

    function setStatus($status): void {
        $this->status = $status;
    }




}
