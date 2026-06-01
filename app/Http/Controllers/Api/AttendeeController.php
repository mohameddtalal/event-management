<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\AttendeeResource;
use App\Http\Controllers\Controller;
use App\Models\Attendee;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Http\Traits\CanLoadRelationShips;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;

class AttendeeController extends Controller implements HasMiddleware
{
    use CanLoadRelationShips, AuthorizesRequests;
    private  array $relations = ['user'];
      public static function middleware()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show','update']),
            new middleware('throttle:api', only: ['store','destroy']), //throttle middleware is used to limit the number of requests to the store and destroy methods to 60 requests per minute
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Event $event)
    {
        $attendees =$this->loadRelationships($event->attendees()->latest(), $this->relations);
        return AttendeeResource::collection($attendees->paginate());
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,Event $event)
    {
        $attendee= $this->loadRelationShips(
            $event->attendees()->create([
            'user_id'=>$request->user()->id,
        ]), $this->relations);

        return new AttendeeResource($attendee);
        

    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event,Attendee $attendee)
    {
        return new AttendeeResource($this->loadRelationShips($attendee,$this->relations));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Event $event,Attendee $attendee)
    {
        // if(Gate::denies('delete-attendee',[$event,$attendee])){
        //     abort(403,'you are not authorized to delete attendee');
        // }
        $this->authorize('delete', $attendee);
        $attendee->delete();
        return response()->json(['message' => 'Attendee deleted successfully']);
    }
}
