<?php
    class AB{
        private $host="localhost";
        private $fNev="root";
        private $jelszo="";
        private $abNev="magyarkarta";
        private $kapcsolat;

        public function __construct()
        {
           mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
           try{
            $this->kapcsolat=new mysqli(
                $this->host,
                $this->fNev,
                $this->jelszo,
                $this->abNev
            );
            $this->kapcsolat->set_charset("utf8");
           
           }catch (mysqli_sql_exception $e){
               throw new Exception(
                "Hiba a kapcsolódás során: ".$e->getMessage());
        }
    }
    public function kapcsolatlezar()
    {
        
    }
    }

?>