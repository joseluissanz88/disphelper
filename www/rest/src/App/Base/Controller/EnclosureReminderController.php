<?php

namespace App\Base\Controller;

use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/EnclosureReminders/', function ($app) {


    $app->get('EnclosureReminder', function (Request $request, Response $response, $args) {


        $enclosurereminders = array();
        $enclosurereminders = $this->get("enclosurereminderservice")->getAllEnclosureReminders();
        if ($enclosurereminders !== NULL) {

            $response->getBody()->write(json_encode($enclosurereminders));
        } else {

            $response = $response->withStatus(404);
        }
    })->setName("getallenclosurereminders")->add(new ACL($this->getContainer()));


    $app->post('EnclosureReminder', function (Request $request, Response $response, $args) {

        $json = NULL;
        $retval = FALSE;


        $json = json_decode($request->getBody()->getContents());

        if ($json->reminder == NULL || trim($json->reminder) == "") {


            $response = $response->withStatus(500);
        } else {

            $retval = $this->get("enclosurereminderservice")->addEnclosureReminder($json);
            if ($retval === TRUE) {

                $response = $response->withStatus(201);
            } else {
                $response = $response->withStatus(500);
            }
        }
        return $response;
    })->setName("postenclosurereminder")->add(new ACL($this->getContainer()));



    $app->delete('EnclosureReminder/{id}', function (Request $request, Response $response, $args) {

        $retval = FALSE;

        $retval = $this->get("enclosurereminderservice")->deleteEnclosureReminder($args['id']);
        if ($retval === TRUE) {

            $response = $response->withStatus(200);
        } else {
            $response = $response->withStatus(404);
        }
        return $response;
    })->setName("deleteenclosurereminder")->add(new ACL($this->getContainer()));
});
