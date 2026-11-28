<?php

namespace App\Base\Service;
use App\Base\DTO\TutorDTO;

class TutorService {

    private $em;

    public function __construct(\Doctrine\ORM\EntityManager $em) {


        $this->em = $em;
    }

    public function getAllTutors() {

        $tutors = array();
        $counter = 0;
        $retval = array();

        $tutors = $this->em->getRepository('Tutor')->findAll();


        $counter = count($tutors);
        for ($i = 0; $i < $counter; $i++) {

            $retval[$i] = new TutorDTO($tutors[$i]->getId()->getId(), $tutors[$i]->getName(), $tutors[$i]->getLastname());
        }
        return $retval;
    }

    public function getTutorById($id) {

        $tutor = NULL;
        $retval = NULL;

        $tutor = $this->em->getRepository('Tutor')->find($id);


        if ($tutor!==NULL) {
            $retval = new TutorDTO($tutor->getId()->getId(), $tutor->getName(), $tutor->getLastname());
        }

        return $retval;
    }

}
