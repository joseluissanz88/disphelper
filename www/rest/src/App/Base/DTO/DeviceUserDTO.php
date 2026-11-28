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
class DeviceUserDTO {
    public $id;
    public $name;
    public $lastname;
    public $publichealtinfo;
    public $image;
    public $imageformat;
    public $tutor;
           


    

    
    
    function __construct($id=0,$name="",$lastname="",$publichealtinfo="",$image=NULL,$imageformat="",$tutor=0) {
        
        $this->id=$id;
        $this->name=$name;
        $this->lastname=$lastname;
        $this->publichealtinfo=$publichealtinfo;
        $this->image=$image;
        $this->imageformat=$imageformat;
        $this->tutor=$tutor;
        
    }
    
    function getId() {
        return $this->id;
    }

    function getName() {
        return $this->name;
    }

    function getLastname() {
        return $this->lastname;
    }

    function getPublichealtinfo() {
        return $this->publichealtinfo;
    }

    function getImage() {
        return $this->image;
    }

    function getImageformat() {
        return $this->imageformat;
    }

    function getTutor() {
        return $this->tutor;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setName($name): void {
        $this->name = $name;
    }

    function setLastname($lastname): void {
        $this->lastname = $lastname;
    }

    function setPublichealtinfo($publichealtinfo): void {
        $this->publichealtinfo = $publichealtinfo;
    }

    function setImage($image): void {
        $this->image = $image;
    }

    function setImageformat($imageformat): void {
        $this->imageformat = $imageformat;
    }

    function setTutor($tutor): void {
        $this->tutor = $tutor;
    }





    
    
}
