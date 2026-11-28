<?php

namespace App\Base\Service;
use \App\Base\DTO\EnlosureDTO;
use \App\Base\DTO\EnclosuretypeDTO;
class EnclosureService {

    private $em;
    private $userservice;

    public function __construct(\Doctrine\ORM\EntityManager $em, UserService $userservice) {


        $this->em = $em;
        $this->userservice = $userservice;
    }

    public function getAllEnclosures() {

        $enclosures = array();
        $counter = 0;
        $retval = array();

        $enclosures = $this->em->getRepository('Enlosure')->findAll();
 

        $counter = count($enclosures);
        for ($i = 0; $i < $counter; $i++) {

            $retval[$i] = new EnlosureDTO($enclosures[$i]->getId()->getId(), $enclosures[$i]->getName(),new EnclosuretypeDTO($enclosures[$i]->getType()->getId(),$enclosures[$i]->getType()->getType()));
           
        }
        return $retval;
    }
    public function getAllEnclosuretypes() {

        $enclosuretypes = array();
        $counter = 0;
        $retval = array();

        $enclosuretypes = $this->em->getRepository('Enclosuretype')->findAll();
 

        $counter = count($enclosuretypes);
        for ($i = 0; $i < $counter; $i++) {


            $retval[$i] = new EnclosuretypeDTO($enclosuretypes[$i]->getId(),$enclosuretypes[$i]->getType());
           
        }
        return $retval;
    }



}
