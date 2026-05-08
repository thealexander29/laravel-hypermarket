<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Response;
use Inertia\ResponseFactory;

class DashboardController extends Controller
{
    public function index(): ResponseFactory|Response
    {
        return inertia('Admin/Dashboard/Index');
    }
}
