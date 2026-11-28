<?php

namespace App\Base\Service;

use App\Base\DTO\PhonereminderDTO;
use App\Base\Lib\StringUtils;

class PhonereminderService {

    private $em;
    private $userservice;

    public function __construct(\Doctrine\ORM\EntityManager $em, UserService $userservice) {


        $this->em = $em;
        $this->userservice = $userservice;
    }

    public function getPhoneReminders() {


        $phone = NULL;
        $users = array();
        $counter = 0;
        $counter2 = 0;
        $reminders = array();
        $reminders2 = array();
        $retval = array();




        if ($this->userservice->getCurrentUser()->getRole()->getId() === 1) {
            $reminders = $this->em->getRepository('Phonereminder')->findAll();
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() === 2) {
            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
            $reminders = $this->em->getRepository('Phonereminder')->findBy(array('userphone' => $phone, 'status' => 2));
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() === 3) {

            $users = $this->em->getRepository('DeviceUser')->findBy(array('tutor' => $this->userservice->getCurrentUser()->getId()));

            $counter = count($users);

            for ($i = 0; $i < $counter; $i++) {
                $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $users[$i]->getId()->getId()));
                $reminders2 = $this->em->getRepository('Phonereminder')->findBy(array('userphone' => $phone));
                $counter2 = count($reminders2);
                for ($j = 0; $j < $counter2; $j++) {
                    $reminders[] = $reminders2[$j];
                }
            }
        }



        $counter = count($reminders);
        for ($i = 0; $i < $counter; $i++) {

            if ($reminders[$i]->getEnclosure() != null) {
                $retval[$i] = new PhonereminderDTO($reminders[$i]->getId(), $reminders[$i]->getReminder(), $reminders[$i]->getEnclosure()->getId()->getId(), $reminders[$i]->getEnclosure()->getName(), $reminders[$i]->getUserphone()->getId(), $reminders[$i]->getUserphone()->getUser()->getName(), $reminders[$i]->getUserphone()->getUser()->getLastName(), $reminders[$i]->getStatus()->getId());
            } else {
                $retval[$i] = new PhonereminderDTO($reminders[$i]->getId(), $reminders[$i]->getReminder(), 0, "", $reminders[$i]->getUserphone()->getId(), $reminders[$i]->getUserphone()->getUser()->getName(), $reminders[$i]->getUserphone()->getUser()->getLastName(), $reminders[$i]->getStatus()->getId());
            }
        }
        return $retval;
    }

    public function getPhoneReminderById($idphoneminder) {

        $phone = NULL;
        $reminder = NULL;
        $retval = NULL;


        if ($this->userservice->getCurrentUser()->getRole()->getId() === 1) {
            $reminder = $this->em->getRepository('Phonereminder')->find($idphoneminder);
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() === 2) {
            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
            $reminder = $this->em->getRepository('Phonereminder')->findOneBy(array('userphone' => $phone, 'id' => $idphoneminder));
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() === 3) {

            $reminder = $this->em->getRepository('Phonereminder')->find($idphoneminder);

            if ($reminder != NULL && $reminder->getUserphone()->getUser()->getTutor()->getId()->getId() !== $this->userservice->getCurrentUser()->getId()) {

                $reminder = NULL;
            }
        }

        if ($reminder !== NULL) {

            $retval = new PhonereminderDTO($reminder->getId(), $reminder->getReminder(), $reminder->getEnclosure()->getId()->getId(), $reminder->getEnclosure()->getName(), $reminder->getUserphone()->getId(), $reminder->getUserphone()->getUser()->getName(), $reminder->getUserphone()->getUser()->getLastName(), $reminder->getStatus()->getId());
        }


        return $retval;
    }

    public function getRemindersByEnclosure($idenclosure) {

        $idphone = 0;
        $reminder = NULL;
        $reminders = array();
        $counter = 0;
        $retval = array();

        $idphone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
        $reminders = $this->em->getRepository('PhoneReminder')->findBy(array('enclosure' => $idenclosure, 'userphone' => $idphone, 'status' => 2));
        $counter = count($reminders);
        for ($i = 0; $i < $counter; $i++) {

            $reminder = new PhonereminderDTO($reminders[$i]->getId(), $reminders[$i]->getReminder(), $reminders[$i]->getEnclosure()->getId()->getId(), $reminders[$i]->getEnclosure()->getName(), $reminders[$i]->getUserphone()->getId(), $reminders[$i]->getUserphone()->getUser()->getName(), $reminders[$i]->getUserphone()->getUser()->getLastName(), $reminders[$i]->getStatus()->getId());
            $retval[$i] = $reminder;
        }

        return $retval;
    }

    public function addPhoneReminder($phonereminder) {

        $currentuser = NULL;
        $enclosure = NULL;
        $phone = NULL;
        $reminder = NULL;
        $reminderstatus = NULL;
        $retval = FALSE;
        $currentuser = $this->userservice->getCurrentUser();

        if ($currentuser->getRole()->getId() == 1) {
            $phone = $this->em->getRepository('Deviceusermobile')->find((int) $phonereminder->userphone);
        } else if ($currentuser->getRole()->getId() == 2) {

            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('id' => (int) $phonereminder->userphone, 'user' => (int) $this->userservice->getCurrentUser()->getId()));
        } else {

            $phone = $this->em->getRepository('Deviceusermobile')->find($phonereminder->userphone);
            if ($phone === NULL || $phone->getUser()->getTutor()->getId()->getId() != $currentuser->getId()) {
                $phone = NULL;
            }
        }

        $enclosure = $this->em->getRepository('Enlosure')->find((int) $phonereminder->enclosure);
        $reminderstatus = $this->em->getRepository('Reminderstatus')->find((int) 2);

        $reminder = new \Phonereminder();
        $reminder->setReminder($phonereminder->reminder);
        $reminder->setUserphone($phone);
        $reminder->setEnclosure($enclosure);
        $reminder->setStatus($reminderstatus);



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

    public function updatePhoneReminder($id, $phonereminder) {

        $currentuser = NULL;
        $enclosure = NULL;
        $phone = NULL;
        $reminder = NULL;
        $reminderstatus = NULL;
        $retval = FALSE;
        $currentuser = $this->userservice->getCurrentUser();


        $reminder = $this->em->getRepository('Phonereminder')->find((int) $id);

        if ($reminder !== NULL && (($currentuser->getRole()->getId() === 1) || ($currentuser->getRole()->getId() === 2 && $reminder->getUserphone()->getUser()->getId()->getId() === $currentuser->getId()) || ($currentuser->getRole()->getId() === 3 && $reminder->getUserphone()->getUser()->getTutor()->getId()->getId() === $currentuser->getId()))) {


            if ($currentuser->getRole()->getId() == 1) {
                $phone = $this->em->getRepository('Deviceusermobile')->find((int) $phonereminder->userphone);
            } else if ($currentuser->getRole()->getId() == 2) {

                $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('id' => (int) $phonereminder->userphone, 'user' => (int) $this->userservice->getCurrentUser()->getId()));
            } else {

                $phone = $this->em->getRepository('Deviceusermobile')->find($phonereminder->userphone);
                if ($phone === NULL || $phone->getUser()->getTutor()->getId()->getId() != $currentuser->getId()) {
                    $phone = NULL;
                }
            }

            $enclosure = $this->em->getRepository('Enlosure')->find((int) $phonereminder->enclosure);
            $reminderstatus = $this->em->getRepository('Reminderstatus')->find((int) 2);


            $reminder->setReminder($phonereminder->reminder);
            $reminder->setUserphone($phone);
            $reminder->setEnclosure($enclosure);
            $reminder->setStatus($reminderstatus);



            $this->em->beginTransaction();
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

    public function deleteReminder($id, $solid = FALSE) {

        $currentuser = NULL;
        $idphone = 0;
        $reminder = NULL;
        $reminderstatus = NULL;
        $retval = FALSE;

        $reminderstatus = $this->em->getRepository('Reminderstatus')->find(3);

        $currentuser = $this->userservice->getCurrentUser();
        if ($currentuser->getRole()->getId() == 1) {
            $reminder = $this->em->getRepository('Phonereminder')->find($id);
        } else if ($currentuser->getRole()->getId() == 2) {

            $idphone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
            $reminder = $this->em->getRepository('Phonereminder')->findOneBy(array('id' => $id, 'userphone' => $idphone));
        } else {

            $reminder = $this->em->getRepository('Phonereminder')->find($id);

            if ($reminder === NULL || $reminder->getUserphone()->getUser()->getTutor()->getId()->getId() !== $this->userservice->getCurrentUser()->getId()) {
                $reminder = NULL;
            }
        }

        if ($reminder !== NULL) {
            $this->em->beginTransaction();

            try {


                if ($currentuser->getRole()->getId() === 2 || $solid === FALSE) {

                    $reminder->setStatus($reminderstatus);
                } else {
                    $this->em->remove($reminder);
                }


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
