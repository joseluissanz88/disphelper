<?php
namespace App\Base\DTO;
class DeviceusermobileDTO
{

    public $id;
    public $mobilename;
    public $baterystatus;
    public $user;
    public $phonenumber;


    function __construct($id=0, $mobilename="", $baterystatus=0, $user=NULL, $phonenumber=NULL) {
        $this->id = $id;
        $this->mobilename = $mobilename;
        $this->baterystatus = $baterystatus;
        $this->user = $user;
        $this->phonenumber = $phonenumber;
    }
    function getId() {
        return $this->id;
    }

    function getMobilename() {
        return $this->mobilename;
    }

    function getBaterystatus() {
        return $this->baterystatus;
    }

    function getUser() {
        return $this->user;
    }

    function getPhonenumber() {
        return $this->phonenumber;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setMobilename($mobilename): void {
        $this->mobilename = $mobilename;
    }

    function setBaterystatus($baterystatus): void {
        $this->baterystatus = $baterystatus;
    }

    function setUser($user): void {
        $this->user = $user;
    }

    function setPhonenumber($phonenumber): void {
        $this->phonenumber = $phonenumber;
    }


    
}
