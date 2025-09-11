<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dapur extends BaseController
{
    public function index()
    {
        return view('dapur/dashboardDapur');
    }
}
