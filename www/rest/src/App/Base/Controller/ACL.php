<?php

namespace App\Base\Controller;

use Slim\Container;
use Slim\Http\Request;
use Slim\Http\Response;

class ACL {

    private $container;

    public function __construct(Container $container) {

        $this->container = $container;
    }

    public function __invoke(Request $request, Response $response, $next) {


        $user = NULL;
        $user = $this->container->get("userservice")->getCurrentUser();


        if ($user === NULL) {

            $response = $response->withStatus(401);
        } else if ($this->isAuthorized($request, $user) === FALSE) {


            $response = $response->withStatus(403);
        } else {

            $response = $next($request, $response);
        }
        return $response;
    }

    private function isAuthorized($request, $userdto) {


        $retval = FALSE;
        if ($request->getAttribute('route')->getName() == "getcurrentuser") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "getnoop") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "getapplication") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "getdeviceuserbyid") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "getenclosuretypes") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "getallusers") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "getuserbyid") {
            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "putuser") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "deleteuser") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "getallroles") {

            $retval = TRUE;
        } else if ($request->getAttribute('route')->getName() == "gettutorbyid") {

            $retval = TRUE;
        } else if ($userdto->getRole()->getId() == 1) {

            $retval = TRUE;
        } else if ($userdto->getRole()->getId() == 2) {

            if ($request->getAttribute('route')->getName() == "getenclosurerouterbywlan0mac") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getenclosurephonereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postenclosurereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "deletephonereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getalldeviceusers") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postphonereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getenclosure") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getdeviceusermobile") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonereminderbyid") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postenclosurereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "putphonereminder") {

                $retval = TRUE;
            }


            if ($request->getAttribute('route')->getName() == "getphonealert") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonealertbyid") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonealertsbydeviceuser") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonealertsbycreationdate") {


                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postphonealert") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "putphonealert") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "deletephonealert") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getdeviceusermobilebyid") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "updatedeviceusermobile") {

                $retval = TRUE;
            }
        } else if ($userdto->getRole()->getId() == 3) {

            if ($request->getAttribute('route')->getName() == "getphonereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "deletephonereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getalldeviceusers") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postphonereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getenclosure") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getdeviceusermobile") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonereminderbyid") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postenclosurereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "putphonereminder") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postuser") {

                $retval = TRUE;
            }

            if ($request->getAttribute('route')->getName() == "getphonealert") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonealertbyid") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonealertbyid") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postphonealert") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "putphonealert") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "deletephonealert") {


                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getphonealertsbydeviceuser") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getdeviceusermobilebyid") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "updatedeviceusermobile") {

                $retval = TRUE;
            }
        } else if ($userdto->getRole()->getId() == 4) {


            if ($request->getAttribute('route')->getName() == "getallenclosurerouters") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getenclosurerouterbyid") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "postenclosurerouter") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "putenclosurerouter") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "deleteenclosurerouter") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "getallenclosurereminders") {

                $retval = TRUE;
            } else if ($request->getAttribute('route')->getName() == "deleteenclosurereminder") {

                $retval = TRUE;
            }
        }


        return $retval;
    }

}
