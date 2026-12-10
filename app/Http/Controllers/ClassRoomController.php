<?php

namespace App\Http\Controllers;

use App\Models\PoolClass;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function join(Request $request, PoolClass $poolClass)
    {
        abort_unless(
            $poolClass->canJoinOnline($request->user()),
            403,
            'You are not authorized to join this online class.'
        );

        return view('classes.live-room', [
            'class' => $poolClass->load('instructor'),
            'user'  => $request->user(),
            'isInstructor' => (int) $poolClass->instructor_id === (int) $request->user()->id,
        ]);
    }
}