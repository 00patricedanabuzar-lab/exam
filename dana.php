<?php
    $data = file_get_contents("dataset.json");
    $data = json_decode($data);
    
    foreach ($data as $person) {
        if ($person->spouse !== null) {
            echo $person->first_name . " " . $person->last_name . " is married to " . $person->spouse->name . "\n";
        }
    }




    