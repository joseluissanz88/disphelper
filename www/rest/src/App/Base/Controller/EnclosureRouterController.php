<?php

namespace App\Base\Controller;

use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/EnclosureRouters/', function ($app) {

    $app->get('EnclosureRouter', function (Request $request, Response $response, $args) {

        $router = NULL;
        $router = $this->get("enclosurerouterservice")->getAllRouters();
        if ($router !== NULL) {

            $response->getBody()->write(json_encode($router));
        } else {

            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("getallenclosurerouters")->add(new ACL($this->getContainer()));





    $app->get('EnclosureRouter/{id}', function (Request $request, Response $response, $args) {

        $router = NULL;
        $router = $this->get("enclosurerouterservice")->getRouterById($args['id']);
        if ($router !== NULL) {

            $response->getBody()->write(json_encode($router));
        } else {

            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("getenclosurerouterbyid")->add(new ACL($this->getContainer()));



    $app->post('EnclosureRouter', function (Request $request, Response $response, $args) {

        $router = NULL;
        $router = $this->get("enclosurerouterservice")->addRouter(json_decode($request->getBody()->getContents()));

        if ($router === TRUE) {

            $response = $response->withStatus(201);
        } else {

            $response = $response->withStatus(500);
        }

        return $response;
    })->setName("postenclosurerouter")->add(new ACL($this->getContainer()));




    $app->put('EnclosureRouter/{id}', function (Request $request, Response $response, $args) {

        $router = NULL;
        $router = $this->get("enclosurerouterservice")->updateRouter($args['id'], json_decode($request->getBody()->getContents()));

        if ($router === TRUE) {

            $response = $response->withStatus(200);
        } else {

            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("putenclosurerouter")->add(new ACL($this->getContainer()));


    $app->delete('EnclosureRouter/{id}', function (Request $request, Response $response, $args) {

        $router = NULL;
        $router = $this->get("enclosurerouterservice")->deleteRouter($args['id']);

        if ($router === TRUE) {

            $response = $response->withStatus(200);
        } else {
            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("deleteenclosurerouter")->add(new ACL($this->getContainer()));





    $app->get('EnclosureRouterInfo/{wlan0mac}', function (Request $request, Response $response, $args) {

        $router = NULL;
        $router = $this->get("enclosurerouterservice")->getRouterByWlan0mac($args['wlan0mac']);
        if ($router !== NULL) {

            $response->getBody()->write(json_encode($router));
        } else {

            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("getenclosurerouterbywlan0mac")->add(new ACL($this->getContainer()));

    $app->get('EnclosureRouterByEnclousure/{idenclousure}', function (Request $request, Response $response, $args) {

        $router = NULL;
        $router = $this->get("enclosurerouterservice")->getAllRoutersByEnclousure((int)$args['idenclousure']);
        if ($router !== NULL) {

            $response->getBody()->write(json_encode($router));
        } else {

            $response = $response->withStatus(404);
        }

        return $response;
    })->setName("getallenclosureroutersbyenclosure")->add(new ACL($this->getContainer()));
});
