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
class UsersDTO {

    public $id=0;
    public $email="";
    public $role=NULL;
    public $publichealtinfo="";
    public $tutorphone="";
    public $name="";
    public $lastname="";
    
   
    
    
    function __construct($id=0,$email="",$role=0,$publichealtinfo="",$tutorphone="",$name="",$lastnamee="") {
        
        $this->id=$id;
        $this->email=$email;
        $this->role=$role;
        $this->publichealtinfo=$publichealtinfo;
        $this->tutorphone=$tutorphone;
        $this->name=$name;
        $this->lastname=$lastnamee;
        
    }
    
    function getId() {
        return $this->id;
    }

    function getEmail() {
        return $this->email;
    }

    function getRole() {
        return $this->role;
    }

    function getPublichealtinfo() {
        return $this->publichealtinfo;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setEmail($email): void {
        $this->email = $email;
    }

    function setRole($role): void {
        $this->role = $role;
    }

    function setPublichealtinfo($publichealtinfo): void {
        $this->publichealtinfo = $publichealtinfo;
    }


    function getTutorphone() {
        return $this->tutorphone;
    }

    function setTutorphone($tutorphone): void {
        $this->tutorphone = $tutorphone;
    }


    function getName() {
        return $this->name;
    }

    function getLastname() {
        return $this->lastname;
    }

    function setName($name): void {
        $this->name = $name;
    }

    function setLastname($lastname): void {
        $this->lastname = $lastname;
    }



    
    
}
