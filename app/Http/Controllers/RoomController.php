<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Score;
use Illuminate\Http\Request;

class RoomController extends Controller {
    public function store(Request $request) {
        $room = Room::create(['quiz_id' => $request->quiz_id]);
        return redirect()->route('rooms.join', $room->room_code);
    }

    public function join($roomCode) {
        $room = Room::where('room_code', $roomCode)->firstOrFail();
        $score = Score::firstOrCreate(['user_id' => Auth::id(), 'quiz_id' => $room->quiz_id, 'room_id' => $room->id]);
        return view('rooms.join', compact('room'));
    }

    public function start(Request $request, $roomCode) {
        $room = Room::where('room_code', $roomCode)->firstOrFail();
        $room->update(['status' => 'ongoing']);
        broadcast(new RoomStarted($room));  // Notify all in room
        return response()->json(['success' => true]);
    }

    public function play($roomCode) {
        $room = Room::where('room_code', $roomCode)->firstOrFail();
        if ($room->status !== 'ongoing') abort(403);
        $questions = $room->quiz->questions;
        return view('rooms.play', compact('room', 'questions'));
    }
}
