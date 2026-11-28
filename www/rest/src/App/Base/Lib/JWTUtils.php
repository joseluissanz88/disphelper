<?php

namespace App\Base\Lib;

use Firebase\JWT\JWT;

class JWTUtils {

    private $key = "";
    private $expirationminutes;

    public function __construct($key = "", $expirationminutes = 5) {
       
        $this->key = $key;
        $this->expirationminutes = $expirationminutes;
    }

    public function setKey($key) {

        $this->key = $key;
    }

    public function getKey() {

        return $this->key;
    }

    public function setExpirationminutes($expirationminutes) {

        $this->expirationminutes = $expirationminutes;
    }

    public function getExpirationminutes() {

        return $this->expirationminutes;
    }

    public function createToken($email) {

        $token = array();
        $retval = "";


        $token = array(
            "sub" => "AUTHORIZATION",
            "exp" => time() + (60 * $this->expirationminutes),
            "data" => array("email" => $email),
        );

        $retval = JWT::encode($token, $this->key);

        return $retval;
    }

    public function checkToken($token) {

        $tokendecode = array();
        $retval = TRUE;

        try {

            $tokendecode = JWT::decode($token, $this->key, array('HS256'));
            $retval = FALSE;
        } catch (Exception $ex) {
            
        }




        return $retval;
    }

    public function decodeToken($token) {

        $retval = array();
        $retval = JWT::decode($token, $this->key, array('HS256'));
        return $retval;
    }

}
