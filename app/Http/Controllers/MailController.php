<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BidMail;

class MailController extends Controller
{
    public function index() {

        $mailData = [
            'title' => 'Mail from ItSolutionStuff.com',
            'body' => 'This is for testing email using smtp.'
        ];

        Mail::to('surajsaroj8@gmail.com')->send(new BidMail($mailData));
        // dd("Email is sent successfully.");

    }
}
