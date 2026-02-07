<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

Route::get('/', function () {
    return DB::table('Customers')->select('ContactName')->where(function ($query) {
        $query->where('CustomerID', '>',10)->where('CustomerID', '<', 20);
    })->get();
});
