<?php
namespace App\Base\DTO;
class TutorDTO {
    public $id;
    public $name;
    public $lastname;
    
    function __construct($id=0,$name="",$lastname="") {
        
        $this->id=$id;
        $this->name=$name;
        $this->lastname=$lastname;
    }
    
    
    function getId() {
        return $this->id;
    }

    function getName() {
        return $this->name;
    }

    function getLastname() {
        return $this->lastname;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setName($name): void {
        $this->name = $name;
    }

    function setLastname($lastname): void {
        $this->lastname = $lastname;
    }


    
    
    
}
