<?php
namespace App\Base\DTO;
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of UsersDTO
 *
 * @author LingMoy
 */
class RoleDTO {

    public $id=0;
    public $role="";
    
    
    function __construct($id=0,$role="") {
        
        $this->id=$id;
        $this->role=$role;
        
        
    }
    
    function getId() {
        return $this->id;
    }


    function getRole() {
        return $this->role;
    }

    function setId($id): void {
        $this->id = $id;
    }


    function setRole($role): void {
        $this->role = $role;
    }



    
    
}
