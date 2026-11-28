<?php
namespace App\Base\DTO;
class EnlosureDTO {
    public $id;
    public $name;
    public $type;
 

    function __construct($id=0,$name="", $type=null) {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
    }

    function getId() {
        return $this->id;
    }

    function getName() {
        return $this->name;
    }

    function getType() {
        return $this->type;
    }

    function setId($id): void {
        $this->id = $id;
    }

    function setName($name): void {
        $this->name = $name;
    }

    function setType($type): void {
        $this->type = $type;
    }


    
}
