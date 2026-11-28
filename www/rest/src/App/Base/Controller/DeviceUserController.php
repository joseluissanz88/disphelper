<?php

namespace App\Base\Controller;

use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/DeviceUsers/', function ($app) {




    $app->get('DeviceUser', function (Request $request, Response $response, $args) {


        $deviceuser = NULL;
        $deviceuser = $this->get("deviceuserservice")->getAllDeviceUsers();
        if ($deviceuser !== NULL) {

            $response->getBody()->write(json_encode($deviceuser));
        } else {

            $response = $response->withStatus(404);
        }


        return $response;
    })->setName("getalldeviceusers")->add(new ACL($this->getContainer()));

    $app->get('DeviceUser/{id}', function (Request $request, Response $response, $args) {


    $deviceuser = NULL;
        $deviceuser = $this->get("deviceuserservice")->getDeviceUserById($args['id']);
        if ($deviceuser !== NULL) {

            $response->getBody()->write(json_encode($deviceuser));
        } else {

            $response = $response->withStatus(404);
        }



        return $response;
    })->setName("getdeviceuserbyid")->add(new ACL($this->getContainer()));
});
