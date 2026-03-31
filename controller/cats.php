<?php
class Cats{
    public function __construct(){
        $this->get_data();
        $this->load_view();
    }

    public function get_data(){
        include("model.php");

        $m = new Model(
            $servername = "localhost",
            $username = "root",
            $password = "",
            $dbname = "php_ukol_mvc");

        $this->data = $m->select("cats");
    }
    public function load_view(){
        include("view/cats.php");
    }
}
new Cats();
?>