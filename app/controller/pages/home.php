<?php 

namespace App\controller\pages;
use \App\utils\View;
class Home {
    /**
     * @return string
     */
    public static function getHome(){
        return View::render('pages/home');
    }
}