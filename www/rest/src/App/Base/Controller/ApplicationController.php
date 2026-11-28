<?php

namespace App\Base\Controller;

use App\Base\Lib\JWTUtils;
use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/Applications/', function ($app) {

    $app->get('Application', function (Request $request, Response $response, $args) {

        $user = NULL;
        $applications = array();
        $application = array();

        $user = $this->get('userservice')->getCurrentUser();


        $application['appfile'] = "BaseReminders.js";
        $application['appclass'] = "BaseReminders";
        $application['version'] = 1.0;
        $applications['BaseReminders'] = $application;


        if ($user->getRole()->getId() !== 4) {

            $application = array();
            $application['appfile'] = "BaseAlerts.js";
            $application['appclass'] = "BaseAlerts";
            $application['version'] = 1.0;
            $applications['BaseAlerts'] = $application;
        }


        if ($user->getRole()->getId() === 1 || $user->getRole()->getId() === 3) {

            $application = array();
            $application['appfile'] = "BaseUsers.js";
            $application['appclass'] = "BaseUsers";
            $application['version'] = 1.0;
            $applications['BaseUsers'] = $application;
        }

        
        if ($user->getRole()->getId() === 1 || $user->getRole()->getId() === 4) {

            $application = array();
            $application['appfile'] = "BaseEnclosureRouter.js";
            $application['appclass'] = "BaseEnclosureRouter";
            $application['version'] = 1.0;
            $applications['BaseEnclosureRouter'] = $application;
        }

        
        $application = array();
        $application['appfile'] = "BaseMyAccount.js";
        $application['appclass'] = "BaseMyAccount";
        $application['version'] = 1.0;
        $applications['BaseMyAccount'] = $application;


        $response->getBody()->write(json_encode($applications));



        return $response;
    })->setName("getapplication")->add(new ACL($this->getContainer()));
});
