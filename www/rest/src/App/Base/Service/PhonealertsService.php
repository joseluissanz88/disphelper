<?php

namespace App\Base\Service;

use App\Base\DTO\PhonealertsDTO;
use App\Base\Lib\StringUtils;

class PhonerealertsService {

    private $em;
    private $userservice;

    public function __construct(\Doctrine\ORM\EntityManager $em, UserService $userservice) {


        $this->em = $em;
        $this->userservice = $userservice;
    }

    public function getPhoneAlerts() {

        $phone = NULL;
        $users = array();
        $counter = 0;
        $counter2 = 0;
        $alerts = array();
        $alerts2 = array();
        $retval = array();




        if ($this->userservice->getCurrentUser()->getRole()->getId() === 1) {
            $alerts = $this->em->getRepository('Phonaslerts')->findAll();
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() === 2) {
            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
            $alerts = $this->em->getRepository('Phonaslerts')->findBy(array('userphone' => $phone));
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() === 3) {

            $users = $this->em->getRepository('DeviceUser')->findBy(array('tutor' => $this->userservice->getCurrentUser()->getId()));

            $counter = count($users);

            for ($i = 0; $i < $counter; $i++) {
                $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $users[$i]->getId()->getId()));
                $alerts2 = $this->em->getRepository('Phonaslerts')->findBy(array('userphone' => $phone));
                $counter2 = count($alerts2);
                for ($j = 0; $j < $counter2; $j++) {
                    $alerts[] = $alerts2[$j];
                }
            }
        }



        $counter = count($alerts);
        for ($i = 0; $i < $counter; $i++) {
            $retval[$i] = new PhonealertsDTO($alerts[$i]->getId(), $alerts[$i]->getMessage(), $alerts[$i]->getCreationdate()->format("Y-m-d H:i:s"), $alerts[$i]->getResponsedate(), $alerts[$i]->getUserphone()->getId());
            if ($retval[$i]->getResponsedate() !== NULL) {

                $retval[$i]->setCreationdate($retval[$i]->getResponsedate()->format("Y-m-d H:i:s"));
            }
        }
        return $retval;
    }

    public function getPhoneAlertsById($idphonealert) {

        $phone = NULL;
        $alert = NULL;
        $retval = NULL;


        if ($this->userservice->getCurrentUser()->getRole()->getId() === 1) {
            $alert = $this->em->getRepository('Phonaslerts')->find($idphonealert);
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() === 2) {
            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
            $alert = $this->em->getRepository('Phonaslerts')->findOneBy(array('userphone' => $phone, 'id' => $idphonealert));
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() === 3) {

            $alert = $this->em->getRepository('Deviceusermobile')->find($idphonealert);


            if ($alert != NULL && $alert->getUserphone()->getUser()->getId() !== $this->userservice->getCurrentUser()->getId() && $this->Isdeviceuservalid($alert->getUserphone()->getUser()->getId(), $this->userservice->getCurrentUser()->getId()) === FALSE) {

                $alert = NULL;
            }
        }

        if ($alert !== NULL) {

            $retval = new PhonealertsDTO($alert->getId(), $alert->getMessage(), $alert->getCreationdate()->format("Y-m-d H:i:s"), $alert->getResponsedate(), $alert->getUserphone()->getId());
            if ($retval->getResponsedate() !== NULL) {

                $retval->setCreationdate($retval->getResponsedate()->format("Y-m-d H:i:s"));
            }
        }


        return $retval;
    }



    public function getPhoneAlertsByDeviceUser($iddeviceuser) {

        $deviceuser = NULL;
        $phone = NULL;
        $alerts = array();
        $retval = array();




        if ($this->userservice->getCurrentUser()->getRole()->getId() == 1) {

            $deviceuser = $this->em->getRepository('DeviceUser')->find($iddeviceuser);
        } else if ($this->userservice->getCurrentUser()->getRole()->getId() == 3) {

            $deviceuser = $this->em->getRepository('DeviceUser')->findOneBy(array('id' => $iddeviceuser, 'tutor' => $this->userservice->getCurrentUser()->getId()));
        }


        if ($deviceuser !== NULL) {

            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $iddeviceuser));
            $alerts = $this->em->getRepository('Phonaslerts')->findBy(array('userphone' => $phone));
        }

        $counter = count($alerts);

        for ($i = 0; $i < $counter; $i++) {
            $retval[$i] = new PhonealertsDTO($alerts[$i]->getId(), $alerts[$i]->getMessage(), $alerts[$i]->getCreationdate()->format("Y-m-d H:i:s"), $alerts[$i]->getResponsedate(), $alerts[$i]->getUserphone()->getId());
            if ($retval[$i]->getResponsedate() !== NULL) {

                $retval[$i]->setCreationdate($retval[$i]->getResponsedate()->format("Y-m-d H:i:s"));
            }
        }


        return $retval;
    }

    
    
        public function getPhoneAlertsByCreationDate($creationdate) {

        $phone = NULL;
        $alert = NULL;
        $retval = NULL;



        $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $this->userservice->getCurrentUser()->getId()));
        $alert = $this->em->getRepository('Phonaslerts')->findOneBy(array('userphone' => $phone,'creationdate' => new \DateTime($creationdate),'responsedate'=>NULL));

        if ($alert !== NULL) {

            $retval = new PhonealertsDTO($alert->getId(), $alert->getMessage(), $alert->getCreationdate()->format("Y-m-d H:i:s"), $alert->getResponsedate(), $alert->getUserphone()->getId());
            if ($retval->getResponsedate() !== NULL) {

                $retval->setCreationdate($retval->getResponsedate()->format("Y-m-d H:i:s"));
            }
        }


        return $retval;
    }
    
    
    
    public function addPhoneAlert($phonealert) {

        $currentuser = NULL;
        $phone = NULL;
        $alert = NULL;
        $retval = FALSE;
        $currentuser = $this->userservice->getCurrentUser();

        if ($currentuser->getRole()->getId() == 1) {
            $phone = $this->em->getRepository('Deviceusermobile')->find((int) $phonealert->userphone);
        } else if ($currentuser->getRole()->getId() == 2) {

            $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('id' => (int) $phonealert->userphone, 'user' => (int) $this->userservice->getCurrentUser()->getId()));
        } else {

            $phone = $this->em->getRepository('Deviceusermobile')->find($phonealert->userphone);
            if ($phone === NULL || $phone->getUser()->getTutor()->getId()->getId() !== $currentuser->getId()) {

                $phone = NULL;
            }
        }





        $alert = new \Phonaslerts();
        $alert->setMessage($phonealert->message);
        $alert->setUserphone($phone);
        $alert->setCreationdate(new \DateTime($phonealert->creationdate));
        $alert->setResponsedate(null);





        $this->em->beginTransaction();
        try {

            $this->em->persist($alert);
            $this->em->flush();
            $this->em->commit();
            $retval = TRUE;
        } catch (\Exception $e) {
            $this->em->rollback();
            throw $e;
        }


        return $retval;
    }

    public function updatePhoneAlert($id, $phonealert) {

        $currentuser = NULL;
        $phone = NULL;
        $alert = NULL;
        $retval = FALSE;


        $currentuser = $this->userservice->getCurrentUser();


        $alert = $this->em->getRepository('Phonaslerts')->find((int) $id);


        if ($alert !== NULL || ($currentuser->getRole()->getId() === 2 && $alert->getUserphone()->getUser()->getId()->getId() === $currentuser->getId()) || ($currentuser->getRole()->getId() === 3 && $alert->getUserphone()->getUser()->getTutor()->getId()->getId() === $currentuser->getId())) {


            if ($currentuser->getRole()->getId() == 1) {
                $phone = $this->em->getRepository('Deviceusermobile')->find((int) $phonealert->userphone);
            } else if ($currentuser->getRole()->getId() == 2) {

                $phone = $this->em->getRepository('Deviceusermobile')->findOneBy(array('id' => (int) $phonealert->userphone, 'user' => (int) $this->userservice->getCurrentUser()->getId()));
            } else {

                $phone = $this->em->getRepository('Deviceusermobile')->find($phonealert->userphone);
                if ($phone === NULL || $phone->getUser()->getTutor()->getId()->getId() !== $currentuser->getId()) {

                    $phone = NULL;
                }
            }



            $alert->setMessage($phonealert->message);
            $alert->setUserphone($phone);
            $alert->setCreationdate(new \DateTime($phonealert->creationdate));

            if ($phonealert->responsedate !== NULL) {

                $alert->setResponsedate(new \DateTime($phonealert->responsedate));
            } else {
                $alert->setResponsedate(NULL);
            }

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

    public function deletePhoneAlert($id) {

        $currentuser = NULL;
        $alert = NULL;
        $retval = FALSE;

        $currentuser = $this->userservice->getCurrentUser();


        $alert = $this->em->getRepository('Phonaslerts')->find((int) $id);


        if ($alert !== NULL && (($currentuser->getRole()->getId() === 1) || ($currentuser->getRole()->getId() === 2 && $alert->getUserphone()->getUser()->getId()->getId() === $currentuser->getId()) || ($currentuser->getRole()->getId() === 3 && $alert->getUserphone()->getUser()->getTutor()->getId()->getId() === $currentuser->getId()))) {



            $this->em->beginTransaction();

            try {
                $this->em->remove($alert);
                $this->em->flush();
                $this->em->commit();
                $retval = TRUE;
            } catch (\Exception $e) {
                $this->em->rollback();
                throw $e;
            }


            return $retval;
        }
    }

}
