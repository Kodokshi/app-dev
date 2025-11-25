<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LydoController extends Controller
{
    public function index() {
        return view('lydo.index');
    }

    public function reviewQueue() {
        return view('lydo.reviewQueue');
    }

    public function allProjects() {
        return view('lydo.allProject');
    }

    public function barangays() {
        return view('lydo.barangay');
    }

    public function reports() {
        return view('lydo.report');
    }

    public function notifications() {
        return view('lydo.notification');
    }

    public function profile() {
        return view('lydo.profile');
    }

    public function userManagement() {
        return view('lydo.userManagement');
    }
}
