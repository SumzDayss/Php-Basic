<?php
$TotalWorkHours = 0;

$listOfPpl = array(
    ["Name" => "Jānis","Surname" =>"Ozols","loma"=>"Leader","WorkHours"=>20],
    ["Name" => "Centipied","Surname" =>"verymuchyes","loma"=>"Member","WorkHours"=>15],
    ["Name" => "Human","Surname" =>"Alien","loma"=>"Member","WorkHours"=>10],
    ["Name" => "Cat","Surname" =>"Dog","loma"=>"Member","WorkHours"=>4],
    ["Name" => "Emils","Surname" =>"Markuss","loma"=>"Member","WorkHours"=>25],
    ["Name" => "Pēteris","Surname" =>"Bergmanis","loma"=>"Member","WorkHours"=>12],
    ["Name" => "Anna","Surname" =>"Bērziņa","loma"=>"Leader","WorkHours"=>26]
);

foreach ($listOfPpl as $cilveks) {

    if ($cilveks["loma"] === "Leader") {
        echo $cilveks["Name"], "\n";
    }


    $TotalWorkHours += $cilveks["WorkHours"];


    if ($cilveks["WorkHours"] > 20 && $cilveks["loma"] === "Member") {
        echo $cilveks["Name"], " saņēma zvaigžņu balvu!\n";
    }
}


echo "Total Work Hours: ", $TotalWorkHours;
