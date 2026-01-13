<?php

trait LoggerTrait {
    public function log($message) {
        echo "log: {$message}";
    }
}

class fileUploader {

    use LoggerTrait;
    public function uploadFile($filename){
        $this->log("The file {$filename} was uploaded successfully");
    }

}

class orderProcessor {
     use LoggerTrait;
     public function orderCounter($numberOfOrders){
        $this->log("Total number of orders per day: {$numberOfOrders}");
     }

}

$file = new fileUploader;
$file->uploadFile('resume.pdf');

$order = new orderProcessor;
$order->orderCounter(25);


?>