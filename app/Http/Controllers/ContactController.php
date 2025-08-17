<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Hiển thị trang liên hệ.
     */
    public function show()
    {
        return view('appointments.contact');
    }
}
