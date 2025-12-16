<?php

include('oops.php');
class IUCD{
   
   public function saveDataInFile(Employee $emp): int{
   try {
     $name=$emp->getName();
    $address=$emp->getAddress();
    $email=$emp->getEmail();
    $phone=$emp->getPhone();
    $file_name=$emp->getFile();

    $location='../files/';
    $file=fopen($location.'user.txt','a+');
   $text = "{
            \"name\": \"$name\",
            \"address\": \"$address\",
            \"email\": \"$email\",
            \"phone\": \"$phone\",
            \"fileName\": \"$file_name\"
        },,";

    fwrite($file,$text);
    fclose($file);
    return 1;
   } catch (\Throwable $th) {
    return $th->getMessage();
   }
    
}

public function getDataFromFile($location): mixed{
                  try {
                   

                   
                    $file=fopen($location,'r');
                    $lines='';
                        while(!feof($file)) {
                            $lines .= fgets($file);
                          
                        }
                        fclose($file);
                        $jsonArray=explode(',,',$lines);
                        $data=[];
                       
                        foreach($jsonArray as $arr) {


                            if($arr!=''){
 
                               
                                $data[]=json_decode($arr,true);
                                
                            }
                        }
                        return $data;
                } catch (\Throwable $th) {
                    return $th->getMessage();
                }

     }
}