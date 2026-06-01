<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Http\Resources\EventResource;
use App\Http\Traits\CanLoadRelationships;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class EventController extends Controller implements HasMiddleware
{
    use CanLoadRelationships,AuthorizesRequests;
    private  array $relations = ['user','attendees','attendees.user'];

     public static function middleware()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show']),
            new Middleware('throttle:api', only: ['store','update','destroy']), //throttle middleware is used to limit the number of requests to the store, update and destroy methods to 60 requests per minute

        ];
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
        $query=$this->loadRelationships(Event::query(),$this->relations);

        return EventResource::collection
        ($query->latest()->paginate());
    }

  
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
        
        $event = Event::create([
           ...$request->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'start_time'=>'required|date',
            'end_time'=>'required|date|after:start_time',
        ]),
        
        'user_id'=> $request->user()->id,
        ]);
        return new EventResource($this->loadRelationships($event,$this->relations));

    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
       
        return new EventResource($this->loadRelationships($event, $this->relations));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        // if(Gate::denies('update-event',$event)){
        //     abort(403,'you are not authorized to update this event');
        // }
        $this->authorize('update', $event);

        $event->update($request->validate([
            'name'=>'sometimes|string|max:255',
            'description'=>'nullable|string',
            'start_time'=>'sometimes|date',
            'end_time'=>'sometimes|date|after:start_time',
        ]));
        return new EventResource($this->loadRelationships($event, $this->relations));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();
        return response()->json(['message'=>'Event deleted successfully']);
    }
}
