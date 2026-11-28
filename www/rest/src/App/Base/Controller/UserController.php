<?php

namespace App\Base\Controller;

use App\Base\Lib\JWTUtils;
use Slim\Http\Request;
use Slim\Http\Response;

$app->group('/Users/', function ($app) {

    $app->post('login', function (Request $request, Response $response, $args) {


        $email = "";
        $password = "";
        $config = NULL;
        $token = "";

        $email = $request->getParam("email", "");
        $password = $request->getParam("password", "");
        $config = $this->get('disphelperconfigservice');


        if ($email !== NULL && $password !== NULL && trim($email) !== "" && trim($password) !== "") {



            if ($this->get('userservice')->login($email, $password) === TRUE) {


                $response->getBody()->write(json_encode(array("email" => $email, "token" => (new JWTUtils($config['secret']))->createToken($email))));
            } else {

                $response->getBody()->write(json_encode(array('error' => 'usernovalid')));
            }
        } else {

            $response = $response->withStatus(400);
        }


        return $response;
    })->setName("postlogin");

    $app->get('currentUser', function (Request $request, Response $response, $args) {



        $response->getBody()->write(json_encode($this->get('userservice')->getCurrentUser()));
    })->add(new ACL($this->getContainer()))->setName("getcurrentuser");

    $app->get('noop', function (Request $request, Response $response, $args) {



        $response->getBody()->write(json_encode($this->get('userservice')->noop()));
    })->setName("getnoop")->add(new ACL($this->getContainer()));

    $app->get('User', function (Request $request, Response $response, $args) {



        $response->getBody()->write(json_encode($this->get('userservice')->getAllUsers()));
    })->setName("getallusers")->add(new ACL($this->getContainer()));

    $app->get('User/{id}', function (Request $request, Response $response, $args) {



        $response->getBody()->write(json_encode($this->get('userservice')->getUserById($args['id'])));
    })->setName("getuserbyid")->add(new ACL($this->getContainer()));

    $app->post('User', function (Request $request, Response $response, $args) {

        $json = NULL;
        $retval = FALSE;

        $json = json_decode($request->getBody()->getContents());

        $retval = $this->get("userservice")->addUser($json);
        if ($retval === TRUE) {

            $response = $response->withStatus(201);
        } else {
            $response = $response->withStatus(500);
        }
        return $response;
    })->setName("postuser")->add(new ACL($this->getContainer()));


    $app->put('User/{id}', function (Request $request, Response $response, $args) {

        $json = NULL;
        $retval = FALSE;


        $json = json_decode($request->getBody()->getContents());



        $retval = $this->get("userservice")->updateUser((int) $args['id'], $json);
        if ($retval === TRUE) {

            $response = $response->withStatus(200);
        } else {
            $response = $response->withStatus(500);
        }
        return $response;
    })->setName("putuser")->add(new ACL($this->getContainer()));


    $app->delete('User/{id}', function (Request $request, Response $response, $args) {

        $retval = FALSE;

        $retval = $this->get("userservice")->deleteUser((int) $args['id']);
        if ($retval === TRUE) {

            $response = $response->withStatus(200);
        } else {
            $response = $response->withStatus(500);
        }
        return $response;
    })->setName("deleteuser")->add(new ACL($this->getContainer()));

    $app->get('Role', function (Request $request, Response $response, $args) {

        $response->getBody()->write(json_encode($this->get('userservice')->getAllRoles()));
    })->add(new ACL($this->getContainer()))->setName("getallroles");
});



