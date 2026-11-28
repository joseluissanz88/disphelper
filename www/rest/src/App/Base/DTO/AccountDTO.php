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
class AccountDTO {

    public $id = 0;
    public $email = "";
    public $role = 0;
    public $publichealtinfo = "";
    public $name = "";
    public $lastname = "";
    public $image = "";
    public $phone = "";
    public $descriptionphone = "";
    public $address = "";
    public $country = "";
    public $city = "";
    public $state = "";
    public $postalcode = "";
    public $enclosuretype = 0;
    public $tutor=0;

    function __construct($id = 0, $email = "", $role = 0, $publichealtinfo = "", $name = "", $lastname = "", $image = "", $phone = "", $descriptionphone = "", $address = "", $country = "", $city = "", $state = "", $postalcode = "", $enclosuretype = 0,$tutor=0) {
        $this->id = $id;
        $this->email = $email;
        $this->role = $role;
        $this->publichealtinfo = $publichealtinfo;
        $this->name = $name;
        $this->lastname = $lastname;
        $this->image = $image;
        $this->phone = $phone;
        $this->descriptionphone = $descriptionphone;
        $this->address = $address;
        $this->country = $country;
        $this->city = $city;
        $this->state = $state;
        $this->postalcode = $postalcode;
        $this->enclosuretype = $enclosuretype;
        $this->tutor=$tutor;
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

    function getName() {
        return $this->name;
    }

    function getLastname() {
        return $this->lastname;
    }

    function getImage() {
        return $this->image;
    }

    function getPhone() {
        return $this->phone;
    }

    function getDescriptionphone() {
        return $this->descriptionphone;
    }

    function getAddress() {
        return $this->address;
    }

    function getCountry() {
        return $this->country;
    }

    function getCity() {
        return $this->city;
    }

    function getState() {
        return $this->state;
    }

    function getPostalcode() {
        return $this->postalcode;
    }

    function getEnclosuretype() {
        return $this->enclosuretype;
    }

    function getTutor() {
        return $this->tutor;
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

    function setName($name): void {
        $this->name = $name;
    }

    function setLastname($lastname): void {
        $this->lastname = $lastname;
    }

    function setImage($image): void {
        $this->image = $image;
    }

    function setPhone($phone): void {
        $this->phone = $phone;
    }

    function setDescriptionphone($descriptionphone): void {
        $this->descriptionphone = $descriptionphone;
    }

    function setAddress($address): void {
        $this->address = $address;
    }

    function setCountry($country): void {
        $this->country = $country;
    }

    function setCity($city): void {
        $this->city = $city;
    }

    function setState($state): void {
        $this->state = $state;
    }

    function setPostalcode($postalcode): void {
        $this->postalcode = $postalcode;
    }

    function setEnclosuretype($enclosuretype): void {
        $this->enclosuretype = $enclosuretype;
    }

    function setTutor($tutor): void {
        $this->tutor = $tutor;
    }



}
