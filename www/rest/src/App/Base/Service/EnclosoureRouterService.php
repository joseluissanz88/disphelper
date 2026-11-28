<?php

namespace App\Base\Service;

use App\Base\DTO\EnclosureRouterDTO;
use App\Base\Lib\StringUtils;

class EnclosureRouterService {

    private $em;
    private $userservice;

    public function __construct(\Doctrine\ORM\EntityManager $em, UserService $userservice) {


        $this->em = $em;
        $this->userservice = $userservice;
    }

    public function getAllRouters() {

        $currentuser = NULL;
        $routers = array();
        $counter = 0;
        $retval = array();
        $currentuser = $this->userservice->getCurrentUser();

        if ($currentuser->getRole()->getId() == 1) {
            $routers = $this->em->getRepository("Enclosurerouter")->findAll();
        } else {

            $routers = $this->em->getRepository("Enclosurerouter")->findBy(array('enclosure' => $currentuser->getId()));
        }

        if ($routers != NULL && count($routers) >= 1) {
            $counter = count($routers);
            for ($i = 0; $i < $counter; $i++) {

                if ($currentuser->getRole()->getId() == 1) {
                    //$retval[$i] = new EnclosureRouterDTO($routers[$i]->getId(), $routers[$i]->getEth0mac(), $routers[$i]->getWlan0mac(), $routers[$i]->getSsid(), $routers[$i]->getPassword(), $routers[$i]->getEnclosure()->getId()->getId(), "", "");
                    $retval[$i] = new EnclosureRouterDTO($routers[$i]->getId(), "", $routers[$i]->getWlan0mac(), $routers[$i]->getSsid(), "", $routers[$i]->getEnclosure()->getId()->getId(), "", "");
                } else {

                    //$retval[$i] = new EnclosureRouterDTO($routers[$i]->getId(), $routers[$i]->getEth0mac(), $routers[$i]->getWlan0mac(), $routers[$i]->getSsid(), $routers[$i]->getPassword(), $routers[$i]->getEnclosure()->getId()->getId(), "", "");
                    $retval[$i] = new EnclosureRouterDTO($routers[$i]->getId(), "", $routers[$i]->getWlan0mac(), $routers[$i]->getSsid(), "", $routers[$i]->getEnclosure()->getId()->getId(), "", "");
                }
            }
        }
        return $retval;
    }

    public function getAllRoutersByEnclousure($idenclousure) {

        $routers = array();
        $counter = 0;
        $retval = array();
    

        $routers = $this->em->getRepository("Enclosurerouter")->findBy(array('enclosure' => $idenclousure));

        if ($routers != NULL && count($routers) >= 1) {
            $counter = count($routers);
            for ($i = 0; $i < $counter; $i++) {


                $retval[$i] = new EnclosureRouterDTO($routers[$i]->getId(), "", $routers[$i]->getWlan0mac(), $routers[$i]->getSsid(), "", $routers[$i]->getEnclosure()->getId()->getId(), "", "");
            }
        }
        return $retval;
    }

    public function getRouterById($id) {

        $currentuser = NULL;
        $router = NULL;
        $retval = NULL;
        $currentuser = $this->userservice->getCurrentUser();

        if ($currentuser->getRole()->getId() == 1) {
            $router = $this->em->getRepository("Enclosurerouter")->find($id);
        } else {

            $router = $this->em->getRepository("Enclosurerouter")->findOneBy(array('id' => $id, 'enclosure' => $currentuser->getId()));
        }

        if ($router != NULL) {

            if ($currentuser->getRole()->getId() == 1) {
                //$retval = new EnclosureRouterDTO($router->getId(), $router->getEth0mac(), $router->getWlan0mac(), $router->getSsid(), $router->getPassword(), $router->getEnclosure()->getId()->getId(), "", "");
                $retval = new EnclosureRouterDTO($router->getId(), "", $router->getWlan0mac(), $router->getSsid(), "", $router->getEnclosure()->getId()->getId(), "", "");
            } else {

                //$retval = new EnclosureRouterDTO($router->getId(), $router->getEth0mac(), $router->getWlan0mac(), $router->getSsid(), $router->getPassword(), $router->getEnclosure()->getId()->getId(), "", "");
                $retval = new EnclosureRouterDTO($router->getId(), "", $router->getWlan0mac(), $router->getSsid(), "", $router->getEnclosure()->getId()->getId(), "", "");
            }
        }
        return $retval;
    }

    public function getRouterByWlan0mac($wlan0mac) {

        $currentuser = NULL;
        $router = NULL;
        $secret = array();
        $retval = NULL;

        $currentuser = $this->userservice->getCurrentUser();
        $router = $this->em->getRepository("Enclosurerouter")->findOneBy(array('wlan0mac' => $wlan0mac));
        if ($router != NULL) {

            if ($currentuser->getRole()->getId() == 1) {
                $retval = new EnclosureRouterDTO($router->getId(), "", $router->getWlan0mac(), $router->getSsid(), "", $router->getEnclosure()->getId()->getId(), "", "");
            } else {
                $retval = new EnclosureRouterDTO($router->getId(), "", $router->getWlan0mac(), $router->getSsid(), "", $router->getEnclosure()->getId()->getId(), "", "");
            }
        }
        return $retval;
    }

    public function addRouter($routerinfo) {


        $currentuser = NULL;
        $router = NULL;
        $enclosure=NULL;
        $retval = FALSE;


        $currentuser = $this->userservice->getCurrentUser();
        $router = new \Enclosurerouter();
        $router->setSsid($routerinfo->ssid);
        $router->setPassword("");
        $router->setEth0mac($routerinfo->wlan0mac);
        $router->setWlan0mac($routerinfo->wlan0mac);
        if ($currentuser->getRole()->getId() == 1) {
            $enclosure=$this->em->getRepository('Enlosure')->find($routerinfo->enclosure);
        } else {

            $enclosure=$this->em->getRepository('Enlosure')->find($currentuser->getId());
        }
        $router->setEnclosure($enclosure);

        $this->em->beginTransaction();
        try {

            $this->em->persist($router);
            $this->em->flush();
            $this->em->commit();
            $retval = TRUE;
        } catch (\Exception $e) {
            $this->em->rollback();
            throw $e;
        }

        return $retval;
    }

    public function updateRouter($id, $routerinfo) {


        $currentuser = NULL;
        $router = NULL;
        $retval = FALSE;
        $currentuser = $this->userservice->getCurrentUser();

        if ($currentuser->getRole()->getId() == 1) {
            $router = $this->em->getRepository("Enclosurerouter")->find($id);
        } else {

            $router = $this->em->getRepository("Enclosurerouter")->findOneBy(array('id' => $id, 'enclosure' => $currentuser->getId()));
        }

        if ($router != NULL) {
            $this->em->beginTransaction();
            try {
                $router->setSsid($routerinfo->ssid);
                $router->setPassword("");
                $router->setEth0mac($routerinfo->wlan0mac);
                $router->setWlan0mac($routerinfo->wlan0mac);
                $this->em->flush();
                $this->em->commit();
                $retval = TRUE;
            } catch (\Exception $e) {
                $this->em->rollback();
                throw $e;
            }
        }

        return $retval;
    }

    public function deleteRouter($id) {


        $currentuser = NULL;
        $router = NULL;
        $retval = FALSE;
        $currentuser = $this->userservice->getCurrentUser();

        if ($currentuser->getRole()->getId() == 1) {
            $router = $this->em->getRepository("Enclosurerouter")->find($id);
        } else {

            $router = $this->em->getRepository("Enclosurerouter")->findOneBy(array('id' => $id, 'enclosure' => $currentuser->getId()));
        }

        if ($router != NULL) {


            $this->em->beginTransaction();

            try {

                $this->em->remove($router);
                $this->em->flush();
                $this->em->commit();
                $retval = TRUE;
            } catch (\Exception $e) {
                $this->em->rollback();
                throw $e;
            }
        }

        return $retval;
    }

    private function calculatesecretresponse($idrouter) {

        $router = NULL;
        $retval = array();

        $router = $this->em->getRepository("Enclosurerouter")->find($idrouter);
        $retval[0] = StringUtils::generateRandomString();
        $retval[1] = strtoupper(hash_hmac("sha256", $retval[0], strtoupper($router->getEth0mac()) . strtoupper($router->getWlan0mac()) . strtoupper($router->getEnclosure()->getId()->getPassword())));

        return $retval;
    }

}
