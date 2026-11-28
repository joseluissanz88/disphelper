<?php

namespace App\Base\Controller;
use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/Enclosures/', function ($app) {

    $app->get('Enclosure', function (Request $request, Response $response, $args) {

       $retval=array();
       $retval=$this->get('enclosureservice')->getAllEnclosures();

        $response->getBody()->write(json_encode($retval));



        return $response;
    })->setName("getenclosure")->add(new ACL($this->getContainer()));
    
    
    $app->get('Enclosuretype', function (Request $request, Response $response, $args) {

       $retval=array();
       $retval=$this->get('enclosureservice')->getAllEnclosuretypes();

        $response->getBody()->write(json_encode($retval));



        return $response;
    })->setName("getenclosuretypes")->add(new ACL($this->getContainer()));
    
});
