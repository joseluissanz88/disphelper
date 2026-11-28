<?php

namespace App\Base\Service;

class CronService {

    private $em;
    private $sedmail;
    private $config;

    public function __construct(\Doctrine\ORM\EntityManager $em, SendMailService $sendmail, array $config) {

        $this->em = $em;
        $this->sedmail = $sendmail;
        $this->config = $config;
    }

    public function checkAlerts() {
        $repository = NULL;
        $query = NULL;
        $result = NULL;
        $datetime = NULL;
        $now = NULL;
        $counter = 0;


        $now = new \DateTime();
        $datetime = new \DateTime();
        $datetime = $datetime->sub(new \DateInterval('PT2M'));
	$datetime=$datetime->format('Y-m-d H:i:s');
	 $repository = $this->em->getRepository('Phonaslerts');
        $query = $repository->createQueryBuilder('a')->where('a.creationdate<=:creationdate and a.responsedate IS NULL')->setParameter('creationdate', $datetime)->getQuery();

        $result = $query->getResult();
	

        $counter = count($result);
	


        for ($i=0;$i<$counter;$i++) {
            $this->sedmail->sendMessage($this->config['from'], $result[$i]->getUserphone()->getUser()->getTutor()->getId()->getEmail(), $result[$i]->getUserphone()->getUser()->getName() . " " . $result[$i]->getUserphone()->getUser()->getLastname() . " no ha respondido a un alerta involuntaria", $result[$i]->getUserphone()->getUser()->getName() . " " . $result[$i]->getUserphone()->getUser()->getLastname() . " no ha respondido a un alerta involuntaria del " . $result[$i]->getCreationdate()->format('Y-m-d H:i:s'));
            $result[$i]->setResponsedate($now);
	}

        $this->em->beginTransaction();
        try {

            $this->em->flush();
            $this->em->commit();
        } catch (\Exception $e) {
            $this->em->rollback();
            throw $e;
        }

    }

    public function checkBatery() {

        $repository = NULL;
        $query = NULL;
        $result = NULL;
        $counter = 0;


        $repository = $this->em->getRepository('Deviceusermobile');
        $query = $repository->createQueryBuilder('a')->where('a.baterystatus<=:baterystatus')->setParameter('baterystatus', 5)->getQuery();
        $result = $query->getResult();
        $counter = count($result);

        for ($i = 0; $i < $counter; $i++) {

            $this->sedmail->sendMessage($this->config['from'], $result[$i]->getUser()->getTutor()->getId()->getEmail(), $result[$i]->getUser()->getName() . " " . $result[$i]->getUser()->getLastname() . " le queda un " . $result[$i]->getBaterystatus() . "% de bateria", $result[$i]->getUser()->getName() . " " . $result[$i]->getUser()->getLastname() . " le queda un " . $result[$i]->getBaterystatus() . "% de bateria");
        }
    }

}
