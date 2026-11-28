<?php

namespace App\Base\DTO;

class PhonealertsDTO {

    public $id;
    public $message;
    public $creationdate;
    public $responsedate;
    public $userphone;

    function __construct($id = 0, $message = "", $creationdate = "0000-00-00 00:00:00", $responsedate = NULL, $userphone=NULL) {

        $this->id = $id;
        $this->message = $message;
        $this->creationdate = $creationdate;
        $this->responsedate = $responsedate;
        $this->userphone = $userphone;
    }

    
    function getId() {
        return $this->id;
    }

    function getMessage() {
        return $this->message;
    }

    function getCreationdate() {
        return $this->creationdate;
    }

    function getResponsedate() {
        return $this->responsedate;
    }

    function getUserphone() {
        return $this->userphone;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setMessage($message): void {
        $this->message = $message;
    }

    function setCreationdate($creationdate): void {
        $this->creationdate = $creationdate;
    }

    function setResponsedate($responsedate): void {
        $this->responsedate = $responsedate;
    }

    function setUserphone($userphone): void {
        $this->userphone = $userphone;
    }


    
    
}
