<?php

namespace App\Http\Controllers\Api\V1\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = DoctorReview::where('doctor_id', auth()->user()->doctor->id)->get();
        return response()->json(['data' => $reviews]);
    }
}
