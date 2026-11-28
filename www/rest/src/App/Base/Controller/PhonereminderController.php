<?php

namespace App\Base\Controller;

use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/Phonereminders/', function ($app) {



    $app->get('Phonereminder', function (Request $request, Response $response, $args) {

        $retval = TRUE;
        $retval = $this->get("phonereminderservice")->getPhoneReminders();
        $response->getBody()->write(json_encode($retval));



        return $response;
    })->setName("getphonereminder")->add(new ACL($this->getContainer()));


    $app->get('Phonereminder/{idphonereminder}', function (Request $request, Response $response, $args) {

        $retval = NULL;
        $retval = $this->get("phonereminderservice")->getPhoneReminderById((int) $args['idphonereminder']);

        if ($retval !== NULL) {
            $response->getBody()->write(json_encode($retval));
        } else {
            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("getphonereminderbyid")->add(new ACL($this->getContainer()));


    $app->post('Phonereminder', function (Request $request, Response $response, $args) {



        $json = NULL;
        $retval = FALSE;


        $json = json_decode($request->getBody()->getContents());

        if ($json->reminder == NULL || trim($json->reminder) == "" || (int) $json->userphone <= 0) {


            $response = $response->withStatus(500);
        } else {

            $retval = $this->get("phonereminderservice")->addPhoneReminder($json);
            if ($retval === TRUE) {

                $response = $response->withStatus(201);
            } else {
                $response = $response->withStatus(500);
            }
        }
        return $response;
    })->setName("postphonereminder")->add(new ACL($this->getContainer()));


    $app->put('Phonereminder/{idphonereminder}', function (Request $request, Response $response, $args) {



        $json = NULL;
        $retval = FALSE;


        $json = json_decode($request->getBody()->getContents());

        if ($json->reminder == NULL || trim($json->reminder) == "" || (int) $json->userphone <= 0) {


            $response = $response->withStatus(500);
        } else {

            $retval = $this->get("phonereminderservice")->updatePhoneReminder($args['idphonereminder'], $json);
            if ($retval === TRUE) {

                $response = $response->withStatus(200);
            } else {
                $response = $response->withStatus(500);
            }
        }
        return $response;
    })->setName("putphonereminder")->add(new ACL($this->getContainer()));




    $app->delete('Phonereminder/{idphonereminder}[/{soliddelete}]', function (Request $request, Response $response, $args) {

        $solid = FALSE;
        $retval = TRUE;
        
        if (isset($args['soliddelete']) === TRUE && (int) $args['soliddelete'] !== "0") {

            $solid = TRUE;
        }
        $retval = $this->get("phonereminderservice")->deleteReminder((int) $args['idphonereminder'], $solid);

        if ($retval === FALSE) {

            $response = $response->withStatus(404);
        }



        return $response;
    })->setName("deletephonereminder")->add(new ACL($this->getContainer()));





    $app->get('EnclosurePhoneReminder/{idenclosure}', function (Request $request, Response $response, $args) {

        $reminders = NULL;
        $reminders = $this->get("phonereminderservice")->getRemindersByEnclosure((int) $args['idenclosure']);
        $response->getBody()->write(json_encode($reminders));


        return $response;
    })->setName("getenclosurephonereminder")->add(new ACL($this->getContainer()));
});
