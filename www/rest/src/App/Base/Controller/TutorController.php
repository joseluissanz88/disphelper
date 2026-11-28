<?php

namespace App\Base\Controller;

use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/Tutors/', function ($app) {




    $app->get('Tutor', function (Request $request, Response $response, $args) {


        $tutor = NULL;
        $tutor = $this->get("tutorservice")->getAllTutors();
        if ($tutor !== NULL) {

            $response->getBody()->write(json_encode($tutor));
        } else {

            $response = $response->withStatus(404);
        }


        return $response;
    })->setName("getalltutors")->add(new ACL($this->getContainer()));

    $app->get('Tutor/{id}', function (Request $request, Response $response, $args) {


        $tutor = NULL;
        $tutor = $this->get("tutorservice")->getTutorById($args['id']);
        if ($tutor !== NULL) {

            $response->getBody()->write(json_encode($tutor));
        } else {

            $response = $response->withStatus(404);
        }



        return $response;
    })->setName("gettutorbyid")->add(new ACL($this->getContainer()));
});
