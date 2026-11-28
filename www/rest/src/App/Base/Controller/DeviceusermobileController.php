<?php

namespace App\Base\Controller;

use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/Deviceusermobiles/', function ($app) {

    $app->get('Deviceusermobile', function (Request $request, Response $response, $args) {

        $retval = array();
        $retval = $this->get('deviceusermobileservice')->getAllDeviceusermobile();

        $response->getBody()->write(json_encode($retval));

        return $response;
    })->setName("getdeviceusermobile")->add(new ACL($this->getContainer()));

    $app->get('DeviceuserDeviceusermobile/{iddeviceuser}', function (Request $request, Response $response, $args) {

        $retval = NULL;

        $deviceuser = $this->get('deviceusermobileservice')->getDeviceusermobileByDeviceuser($args['iddeviceuser']);
        if ($deviceuser !== NULL) {

            $response->getBody()->write(json_encode($deviceuser));
        } else {

            $response = $response->withStatus(404);
        }
    })->setName("getdeviceusermobilebyid")->add(new ACL($this->getContainer()));


    $app->put('Deviceusermobile/{id}', function (Request $request, Response $response, $args) {

    
        $mobile = NULL;
        $mobile = $this->get("deviceusermobileservice")->updateDeviceusermobile($args['id'], json_decode($request->getBody()->getContents()));

        if ($mobile === TRUE) {

            $response = $response->withStatus(200);
        } else {

            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("updatedeviceusermobile")->add(new ACL($this->getContainer()));
});
