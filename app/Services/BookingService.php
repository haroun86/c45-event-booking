<?php

namespace App\Services;

use App\Models\Booking;
use DB;
use App\Models\Event;

class BookingService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function bookEvent($eventId, $userId, $quantity)
    {
        //! transaction
       return DB::transaction(function () use ($eventId, $userId, $quantity) {
         //! lock
        $event = Event::where('id', $eventId)->lockForUpdate()
        ->findOrFail($eventId);
        
        //! check
        if($event-> available_seats < $quantity) {
            throw new \Exception('Not enough available seats');
        }
        //! update
        $event->decrement('available_seats', $quantity);
        // $event->available_seats -= $quantity;
        // $event->save();
        //! create
            $booking = Booking::create([
           "event_id" => $eventId,
           "user_id" => $userId,
           "quantity" => $quantity,
           "total_price" => $event->price * $quantity,
           "status" => "pending",
       ]);
       return $booking;

        });
    }
}
