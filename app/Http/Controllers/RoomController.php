<?php

namespace App\Http\Controllers;

use App\Events\RoomStarted;
use App\Models\Room;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    // Room yaratish
    public function store(Request $request)
    {
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        $room = Room::create([
            'quiz_id' => $request->quiz_id,
            'room_code' => strtoupper(uniqid()), // unique kod
            'status' => 'waiting',
        ]);

        return redirect()->route('rooms.join', $room->room_code);
    }

    // Roomga qo‘shilish
    public function join($roomCode)
    {
        $room = Room::where('room_code', $roomCode)->firstOrFail();

        $score = Score::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'quiz_id' => $room->quiz_id,
                'room_id' => $room->id,
            ],
            [
                'score' => 0,
            ]
        );

        return view('rooms.join', compact('room', 'score'));
    }

    // Quizni boshlash
    public function start(Request $request, $roomCode)
    {
        $room = Room::where('room_code', $roomCode)->firstOrFail();

        $room->update(['status' => 'ongoing']);

        broadcast(new RoomStarted($room)); // barcha userlarga signal yuboradi

        return response()->json(['success' => true]);
    }

    // Quizni o‘ynash
    public function play($roomCode)
    {
        $room = Room::where('room_code', $roomCode)->firstOrFail();

        if ($room->status !== 'ongoing') {
            abort(403, 'Room hali boshlanmagan!');
        }

        $questions = $room->quiz->questions;

        return view('rooms.play', compact('room', 'questions'));
    }
}
