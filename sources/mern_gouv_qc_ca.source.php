<?php
namespace STPH\addressAutoComplete;

if (!class_exists("source")) require_once( __DIR__ . "/../classes/source.class.php" );

class mern_gouv_qc_ca extends source {

    public function mapAddress($value) {
    
        $address = new Address;

        // Available attributes:
        //    $value->address
        //    $value->location->x
        //    $value->location->y
        //    $value->attributes->Loc_name
        //    $value->attributes->Score
        //    $value->attributes->Match_addr
        //    $value->attributes->House
        //    $value->attributes->Side
        //    $value->attributes->PreDir
        //    $value->attributes->PreType
        //    $value->attributes->StreetName
        //    $value->attributes->SufType
        //    $value->attributes->SufDir
        //    $value->attributes->City
        //    $value->attributes->State
        //    $value->attributes->ZIP
        //    $value->attributes->User_fld
        //    $value->attributes->Addr_type
        
        //  Set label and value to given address
        $address->label = $value->address;
        $address->value = $value->address;

        $address->parts->street = $value->attributes->PreDir . " " . $value->attributes->StreetName . " " . $value->attributes->SufDir;
        $address->parts->number = $value->attributes->House;

        $address->parts->code = $value->attributes->ZIP;
        $address->parts->city = $value->attributes->City;

        // Hard coded - Quebec only
        $address->parts->country = "Canada";

        $address->meta->x = $value->location->x;
        $address->meta->y = $value->location->y;
        //$address->meta->id = $value->id;

        return $address;       

    }
    
}
