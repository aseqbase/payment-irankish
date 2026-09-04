<?php
plugin("IranKish");
\_::$Joint->IranKish = new MiMFa\Plugin\IranKish();

if (\_::$User->HasAccess(\_::$User->AdminAccess) && isset(\_::$Front->AdminMenus["Administrator"])) {
    if(!isset(\_::$Front->AdminMenus["Administrator-Payment"])) 
        \_::$Front->AdminMenus["Administrator-Payment"] =  array(
            "Name" => "PAYMENTS",
            "Access" => \_::$User->SuperAccess,
            "Description" => "To manage all the 'payment accounts'",
            "Image" => "credit-card",
            "Items" => []
        );
    \_::$Front->AdminMenus["Administrator-Payment"]["Items"]["Administrator-Payment-IranKish"] = array(
            "Name" => "IranKish Payment",
            "Path" => "/administrator/payment/irankish",
            "Access" => \_::$User->SuperAccess,
            "Description" => "To manage the 'IranKish account'",
            "Image" => asset("payment/image/IranKish-Port.ico"));
}