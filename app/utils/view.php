<?php 
namespace App\utils;

use Stringable;

class View  {
    /**
     * 
     */
    public static function getContentView($view){
        $file = __DIR__.'/../../resources/view/'.$view.'.html';
        return file_exists($file) ? file_get_contents($file) : '';
    }
    
    
    
    
    
    
    /**
     * Método responsavel por retornar o conteudo renderizado de uma view
     * @return String
     * @param string
     */
    public static function render($view){
        //Conteudo da view
        $contentView = self::getContentView(($view));

        return $contentView;
    }
}