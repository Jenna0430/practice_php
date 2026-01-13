<?php

class Logger{
    private static ?Logger $instance = null;
    public static $logCount;

    public static function getInstance(): Logger {
        if (self::$instance === null) {
            self::$instance = new Logger();
        }
        return self::$instance;
    }

    public static function logMessage($message){
        self::$logCount++;
        return "{$message} -" . self::$logCount;
    }

    public function getTotalLogs(){
        return self::$logCount;
    }
}

$log1 = Logger::getInstance();

var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
var_dump($log1->logMessage('log output'));
echo $log1->getTotalLogs();

?>