<?php

namespace App\Base\Service;

use App\Base\Lib\JWTUtils;
use App\Base\DTO\UsersDTO;
use App\Base\DTO\RoleDTO;
use App\Base\DTO\DeviceUserDTO;

class DeviceUserService {

    private $em;
    private $userservice;

    public function __construct(\Doctrine\ORM\EntityManager $em, UserService $userservice) {


        $this->em = $em;
        $this->userservice = $userservice;
    }

    public function getAllDeviceUsers() {

        $deviceusers = array();
        $counter = 0;
        $retval = array();

        if ($this->userservice->getCurrentUser()->getRole()->getId() == 1) {
            $deviceusers = $this->em->getRepository('DeviceUser')->findAll();
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 2) {
            $deviceusers[0] = $this->em->getRepository('DeviceUser')->find($this->userservice->getCurrentUser()->getId());
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 3) {

            $deviceusers = $this->em->getRepository('DeviceUser')->findBy(array('tutor' => $this->userservice->getCurrentUser()->getId()));
        }

        $counter = count($deviceusers);
        for ($i = 0; $i < $counter; $i++) {


            $retval[$i] = new DeviceUserDTO($deviceusers[$i]->getId()->getId(), $deviceusers[$i]->getName(), $deviceusers[$i]->getLastname(), $deviceusers[$i]->getPublichealtinfo(), $deviceusers[$i]->getImage(), $deviceusers[$i]->getImageformat(), $deviceusers[$i]->getTutor()->getId()->getId());
        }
        return $retval;
    }

    public function getDeviceUserById($id) {

        $deviceuser = NULL;
        $retval = NULL;

        if ($this->userservice->getCurrentUser()->getRole()->getId() == 1) {
            $deviceuser = $this->em->getRepository('DeviceUser')->find($id);
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 2) {
            $deviceuser = $this->em->getRepository('DeviceUser')->find($this->userservice->getCurrentUser()->getId());
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 3) {

            $deviceuser = $this->em->getRepository('DeviceUser')->findOneBy(array('id' => $id, 'tutor' => $this->userservice->getCurrentUser()->getId()));
        }


        if ($deviceuser !== NULL) {
            $retval = new DeviceUserDTO($deviceuser->getId()->getId(), $deviceuser->getName(), $deviceuser->getLastname(), $deviceuser->getPublichealtinfo(), $deviceuser->getImage(), $deviceuser->getImageformat(), $deviceuser->getTutor()->getId()->getId());
        }
        return $retval;
    }

}
