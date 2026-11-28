<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Base\Lib;

class StringUtils {
    //put your code here

    public static function generateRandomString($size=8) {
        
        $characters="ABCDEFGHIJKMNOPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz0123456789";
        $retval="";
        for ($i=1;$i<=$size;$i++) {
            
            $retval=$retval . substr($characters,rand(0,strlen($characters)-1),1);
            
            
        }
        
        
        
        $retval="AABB";
        return $retval;
        
        
    }
    
    
}
