<?php

namespace App\Base\Controller;

use Slim\Http\Request;
use Slim\Http\Response;
use App\Base\Service\SendMailService;

$app->group('/Crons/', function ($app) {




    $app->get('CheckAlert', function (Request $request, Response $response, $args) {

        $this->get('cronservice')->checkAlerts();

        return $response;
    })->setName("getcheckalerts");

    $app->get('CheckBattery', function (Request $request, Response $response, $args) {

        $this->get('cronservice')->checkBatery();

        return $response;
    })->setName("getcheckbatery");
});
