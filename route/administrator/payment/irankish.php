<?php
auth(\_::$User->SuperAccess);
$data = $data ?? [];
$routeHandler = function ($data) {
    return \MiMFa\Library\Revise::ToString(\_::$Joint->IranKish);
};
(new Router())
    ->Get(function () use ($routeHandler) {
        (\_::$Front->AdminView)($routeHandler, [
            "Image" => asset("payment/image/IranKish-Port.ico"),
            "Title" => "'IranKish Payment' Managements"
        ]);
    })
    ->Default(fn() => response($routeHandler($data)))
    ->Handle();