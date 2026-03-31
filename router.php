<?php
require_once 'config.php';

class Router{
    const KEY = ["cats" => "cats.php"];

    public function __construct(){

        foreach ($_GET as $key => $_) {
            //echo($key."<br>");

            if(array_key_exists($key, $this::KEY)){
                include("controller/".$key.".php");
            }
            else{
                echo("404");
            }
        }
    }

    public function get($url){
        $dest = $this::KEY[$url];
        return $dest;
    }
}
?>