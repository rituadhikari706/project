<?php
$location='files/';
try {
    // r,w,a,
    $text= '{"id":1,"title":"Fjallraven - Foldsack No. 1 Backpack, Fits 15 Laptops","price":109.95,"description":"Your perfect pack for everyday use and walks in the forest. Stash your laptop (up to 15 inches) in the padded sleeve, your everyday","category":"men\'s clothing","image":"https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_t.png","rating":{"rate":3.9,"count":120}},';

        $file=file_get_contents($location.'json.txt');
        file_put_contents($location.'json.txt',$file.$text);

        $images=glob('images/*.*');
        
$data=array(
    array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964),
    array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964),
    array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964),
    array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964),   
) ;

foreach ($data as  $value) {
   echo $value['brand'].' '.$value['model'].' '.$value['year'].'<br>';
}
    

    // $file = fopen($location.'json.txt','a+');
    // fwrite($file,$text);
    // $data='';
    // rewind($file);
    // while(!feof($file)) {
    //     $data.=fgets($file);
    // }

    // echo'<pre>';
    // print_r($data);
    
    // echo'</pre>';
} catch (\Throwable $th) {
    echo $th->getMessage().'';
}
?>