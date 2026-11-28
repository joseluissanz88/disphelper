<?php

namespace App\Base\Service;

use App\Base\DTO\DeviceusermobileDTO;

class DeviceusermobileService {

    private $em;
    private $userservice;
    private $deviceuserservice;

    public function __construct(\Doctrine\ORM\EntityManager $em, UserService $userservice, DeviceUserService $deviceuserservice) {


        $this->em = $em;
        $this->userservice = $userservice;
        $this->deviceuserservice = $deviceuserservice;
    }

    public function getAllDeviceusermobile() {

        $deviceuser = array();
        $deviceusermobile = array();
        $user = NULL;
        $counter = 0;
        $retval = array();



        if ($this->userservice->getCurrentUser()->getRole()->getId() == 1) {
            $deviceusermobile = $this->em->getRepository('Deviceusermobile')->findAll();
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 2) {
            $deviceusermobile[0] = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 3) {

            $deviceuser = $this->deviceuserservice->getAllDeviceUsers();
            $counter = count($deviceuser);

            for ($i = 0; $i < $counter; $i++) {
                $deviceusermobile[$i] = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $deviceuser[$i]->getId()));
            }
        }

        $counter = count($deviceusermobile);
        for ($i = 0; $i < $counter; $i++) {
            $retval[$i] = new DeviceusermobileDTO($deviceusermobile[$i]->getId(), $deviceusermobile[$i]->getMobilename(), $deviceusermobile[$i]->getBaterystatus(), $deviceusermobile[$i]->getUser()->getId()->getId(), $deviceusermobile[$i]->getPhonenumber()->getId());
        }

        return $retval;
    }

    function getDeviceusermobileByDeviceuser($id) {

        $user = NULL;
        $retval = NULL;

        $user = $this->deviceuserservice->getDeviceUserById($id);
        if ($user !== NULL) {

            $user = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $user->getId()));
            if ($user !== NULL) {

                $retval = new DeviceusermobileDTO($user->getId(), $user->getMobilename(), $user->getBaterystatus(), $user->getUser()->getId()->getId(), $user->getPhonenumber()->getId());
            }
        }
        return $retval;
    }

    public function updateDeviceusermobile($id, $deviceusermobile) {

        $mobile = NULL;
        $retval = FALSE;

        if ($this->userservice->getCurrentUser()->getRole()->getId() == 1) {
            $mobile = $this->em->getRepository('Deviceusermobile')->find($id);
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 2) {
            $mobile = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 3) {
            $mobile = $this->em->getRepository('Deviceusermobile')->find($id);
            if ($mobile->getUser()->getTutor()->getId()->getId() !== $this->userservice->getCurrentUser()->getId()) {
                $mobile = NULL;
            }
        }

        if ($mobile != NULL) {
            $this->em->beginTransaction();
            $mobile->setMobilename($deviceusermobile->mobilename);
            $mobile->setBaterystatus($deviceusermobile->baterystatus);
            try {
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

}
