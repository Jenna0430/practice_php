<?php

class invalidAgeException extends Exception {
     public function __construct($message = "Invalid") {
        parent::__construct($message);
    }
}

function validateAge($age){
    if($age < 18){
        throw new invalidAgeException("The provided age is invalid");
    }
    return true;
}

try {
    validateAge(16);
} catch (invalidAgeException $e) {
    echo "Caught custom email exception: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Caught general exception: " . $e->getMessage() . "\n";
} finally {
    echo "Validation process finished.\n";
}

?>