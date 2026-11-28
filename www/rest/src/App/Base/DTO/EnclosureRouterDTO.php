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
class EnclosureRouterDTO {

    public $id;
    public $eth0mac;
    public $wlan0mac;
    public $ssid;
    public $password;
    public $enclosure;
    public $secret;
    public $response;
    

    function __construct($id = 0, $eth0mac = "", $wlan0mac = "", $ssid = "", $password = "", $enclosure = 0,$secret="",$response="") {

        $this->id = $id;
        $this->eth0mac = $eth0mac;
        $this->wlan0mac = $wlan0mac;
        $this->ssid = $ssid;
        $this->password = $password;
        $this->enclosure = $enclosure;
        $this->secret=$secret;
        $this->response=$response;
    }

    function getId() {
        return $this->id;
    }

    function getEth0mac() {
        return $this->eth0mac;
    }

    function getWlan0mac() {
        return $this->wlan0mac;
    }

    function getSsid() {
        return $this->ssid;
    }

    function getPassword() {
        return $this->password;
    }

    function getEnclosure() {
        return $this->enclosure;
    }

    function getSecret() {
        return $this->secret;
    }

    function getResponse() {
        return $this->response;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setEth0mac($eth0mac): void {
        $this->eth0mac = $eth0mac;
    }

    function setWlan0mac($wlan0mac): void {
        $this->wlan0mac = $wlan0mac;
    }

    function setSsid($ssid): void {
        $this->ssid = $ssid;
    }

    function setPassword($password): void {
        $this->password = $password;
    }

    function setEnclosure($enclosure): void {
        $this->enclosure = $enclosure;
    }

    function setSecret($secret): void {
        $this->secret = $secret;
    }

    function setResponse($response): void {
        $this->response = $response;
    }



}
