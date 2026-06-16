<?php

namespace App\Http\Controllers\Inbox;

use App\Http\Controllers\Controller;
use App\Models\Inbox;
use App\Services\InboxService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class InboxController extends Controller
{
    protected $inboxService;

    public function __construct(InboxService $inboxService)
    {
        $this->inboxService = $inboxService;
    }

    /**
     * Show the Inbox index page
     * 
     * @param Request  $request 
     * 
     * @return Inertia
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Inbox::class);

        $entities = $this->inboxService->filter(Auth::user()->id);

        return Inertia::render('inbox/Index', [
            'entities' => $entities,
        ]);
    }

    /**
     * Return the Inbox record
     */
    public function show(Request $request, Inbox $entity)
    {
        Gate::authorize('view', $entity);

        $entity->load(['messages']);

        return response()->json(['inbox' => $entity], 200);
    }
}
