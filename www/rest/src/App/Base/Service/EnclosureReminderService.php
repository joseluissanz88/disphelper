<?php

namespace App\Base\Service;

use App\Base\DTO\EnclosureReminderDTO;
use App\Base\Lib\StringUtils;

class EnclosureReminderService {

    private $em;
    private $userservice;

    public function __construct(\Doctrine\ORM\EntityManager $em, UserService $userservice) {


        $this->em = $em;
        $this->userservice = $userservice;
    }

    public function getAllEnclosureReminders() {
        $currentuser = NULL;
        $enclosurereminders = array();
        $counter = 0;
        $retval = array();

        $currentuser = $this->userservice->getCurrentUser();


        if ($currentuser->getRole()->getId() == 1) {
            $enclosurereminders = $this->em->getRepository('Enclosurereminder')->findAll();
        } else {

            $enclosurereminders = $this->em->getRepository('Enclosurereminder')->findBy(array('enclosure' => $this->userservice->getCurrentUser()->getId()));
        }

        $counter = count($enclosurereminders);
        for ($i = 0; $i < $counter; $i++) {

            $retval[$i] = new EnclosureReminderDTO($enclosurereminders[$i]->getId(), $enclosurereminders[$i]->getReminder(), $enclosurereminders[$i]->getDeviceusermobile()->getUser()->getName(), $enclosurereminders[$i]->getDeviceusermobile()->getUser()->getLastname(), $enclosurereminders[$i]->getDeviceusermobile()->getUser()->getImage(), $enclosurereminders[$i]->getDeviceusermobile()->getUser()->getImageformat(), $enclosurereminders[$i]->getDeviceusermobile()->getId(), $enclosurereminders[$i]->getEnclosure()->getId()->getId(), $enclosurereminders[$i]->getEnclosure()->getName());
        }

        return $retval;
    }

    public function addEnclosureReminder($enclosurereminder) {
        $currentuser = NULL;
        $phone = NULL;
        $enclosure = NULL;
        $reminder = NULL;
        $retval = FALSE;

        $currentuser = $this->userservice->getCurrentUser();
        if ($currentuser->getRole()->getId() == 1) {
            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $enclosurereminder->deviceusermobile));
        } else {

            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
        }
        $enclosure = $this->em->getRepository('Enlosure')->find($enclosurereminder->enclosure);
        $reminder = new \Enclosurereminder();
        //$reminder->setId(0);
        $reminder->setReminder($enclosurereminder->reminder);
        $reminder->setEnclosure($enclosure);
        $reminder->setDeviceusermobile($phone);

        $this->em->beginTransaction();
        try {

            $this->em->persist($reminder);
            $this->em->flush();
            $this->em->commit();
            $retval = TRUE;
        } catch (\Exception $e) {
            $this->em->rollback();
            throw $e;
        }


        return $retval;
    }

    public function deleteEnclosureReminder($id) {

        $currentuser = NULL;
        $reminder = NULL;
        $retval = FALSE;


        $currentuser = $this->userservice->getCurrentUser();
        if ($currentuser->getRole()->getId() == 1) {
            $reminder = $this->em->getRepository('Enclosurereminder')->find($id);
        } else {
            $reminder = $this->em->getRepository('Enclosurereminder')->findOneBy(array('id' => $id, 'enclosure' => $this->userservice->getCurrentUser()->getId()));
        }

        if ($reminder !== NULL) {
            $this->em->beginTransaction();

            try {

                $this->em->remove($reminder);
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
