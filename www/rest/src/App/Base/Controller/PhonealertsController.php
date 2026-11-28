<?php

namespace App\Base\Controller;

use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/Phonealerts/', function ($app) {



    $app->get('Phonealert', function (Request $request, Response $response, $args) {

        $retval = array();
        $retval = $this->get("phonealertservice")->getPhoneAlerts();

        $response->getBody()->write(json_encode($retval));

        return $response;
    })->setName("getphonealert")->add(new ACL($this->getContainer()));


    $app->get('Phonealert/{idphonealert}', function (Request $request, Response $response, $args) {

        $retval = NULL;
        $retval = $this->get("phonealertservice")->getPhoneAlertsById((int) $args['idphonealert']);

        if ($retval !== NULL) {
            $response->getBody()->write(json_encode($retval));
        } else {
            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("getphonealertbyid")->add(new ACL($this->getContainer()));


    $app->post('Phonealert', function (Request $request, Response $response, $args) {



        $json = NULL;
        $retval = FALSE;


        $json = json_decode($request->getBody()->getContents());

        if ($json->message == NULL || trim($json->message) == "" || (int) $json->userphone <= 0) {


            $response = $response->withStatus(500);
        } else {

            $retval = $this->get("phonealertservice")->addPhoneAlert($json);
            if ($retval === TRUE) {

                $response = $response->withStatus(201);
            } else {
                $response = $response->withStatus(500);
            }
        }
        return $response;
    })->setName("postphonealert")->add(new ACL($this->getContainer()));


    $app->put('Phonealert/{idphonealert}', function (Request $request, Response $response, $args) {



        $json = NULL;
        $retval = FALSE;


        $json = json_decode($request->getBody()->getContents());

        if ($json->message == NULL || trim($json->message) == "" || (int) $json->userphone <= 0) {


            $response = $response->withStatus(500);
        } else {

            $retval = $this->get("phonealertservice")->updatePhoneAlert($args['idphonealert'], $json);
            if ($retval === TRUE) {

                $response = $response->withStatus(200);
            } else {
                $response = $response->withStatus(500);
            }
        }
        return $response;
    })->setName("putphonealert")->add(new ACL($this->getContainer()));




    $app->delete('Phonealert/{idphonealert}', function (Request $request, Response $response, $args) {

        $retval = TRUE;

        $retval = $this->get("phonealertservice")->deletePhoneAlert((int) $args['idphonealert']);

        if ($retval === FALSE) {

            $response = $response->withStatus(404);
        }



        return $response;
    })->setName("deletephonealert")->add(new ACL($this->getContainer()));


    $app->get('DeviceuserPhonealert/{iddeviceuser}', function(Request $request, Response $response, $args) {


        $retval = array();
        $retval = $this->get("phonealertservice")->getPhoneAlertsByDeviceUser((int) $args['iddeviceuser']);
        $response->getBody()->write(json_encode($retval));

        return $response;
    })->setName("getphonealertsbydeviceuser")->add(new ACL($this->getContainer()));



    $app->get('CreationdatePhonealert/{creationdate}', function(Request $request, Response $response, $args) {


        $retval = array();
        $retval = $this->get("phonealertservice")->getPhoneAlertsByCreationDate($args['creationdate']);
        $response->getBody()->write(json_encode($retval));

        return $response;
    })->setName("getphonealertsbycreationdate")->add(new ACL($this->getContainer()));

    
});
