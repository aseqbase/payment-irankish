<?php
if(!\_::$Joint->IranKish->Terminal) return null;
library("payment/IranKishPort");
return new MiMFa\Library\Payment\IranKishPort(
    \_::$Joint->IranKish->Terminal,
    \_::$Joint->IranKish->AcceptorCode,
    \_::$Joint->IranKish->AcceptorPassword
);