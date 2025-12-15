<?php

include("classes/FirstInterface.php");
include("classes/AbsTest.php");

class First extends AbsTest implements FirstInterface{
    // access modifier 
    // public private protected 
    protected $name;
    public $address;
    public $email;
    public $phone;

  public function Employee():string{

  }
    public function Students():array{

    }
    public function Drivers(){
        
    }

     public  function doctors(){

     }

    public function __construct($name, $address, $email, $phone){
        $this->name = $name;
        $this->address = $address;
        $this->email = $email;
        $this->phone = $phone;  
    }
      public function displayInfo(): void{
        echo " ".$this->name."
         ".$this->address.$this->email." ".$this->phone;
      }

      public function testing(){
        echo "testing from first class  ";
      }

    

}

class Second extends First{

    private $count;

    public function __construct($count){
        $this->count = $count;
        parent::__construct("Asmita","Kathmandu","","986545667567");    
        
    }
    public function setName($name){
        $this->name = $name;
    }   

    public function updateCount($count){
        $this->count = $count;
    }
    public function countDisplay(){
      echo "The count is: ".$this->count;
    }

    public function testing(){
        parent::testing();
        echo "testing from second class";
    }
    public static $details="Details from second class";
}

class StatsTest{

public static $address="Kathmandu";
public static $email="Kathmandu";
public static $phone="Kathmandu";
// public static $obj;  
    private function __construct(){
       
    }

    public static function printAddress(){
        echo self::$address;
    }

    // public static function returnFirst(){
    //   $obj=new First("Asmita","Kathmandu","","986545667567"); 
    //   return $obj;
    // }

    
}

/////encapsulation
 class Employee{
    private $name;
    private $address;
    private $email;
    private $phone;
    private $file;

    public function setName($name){
        $this->name=$name;
    }

    public function setAddress($address){
        $this->address=$address;
    }

    public function setEmail($email){
        $this->email=$email;
    }

    public function setPhone($phone){
        $this->phone=$phone;
    }
    public function setFile($file){
        $this->file=$file;
    }

    public function getName(){
        return $this->name;
    }
    public function getAddress(){
        return $this->address;
    }   

    public function getEmail(){ 
        return $this->email;
    }
    public function getPhone(){
        return $this->phone;
    }   

    public function getFile(){     
        return $this->file;
    }



   
 }




