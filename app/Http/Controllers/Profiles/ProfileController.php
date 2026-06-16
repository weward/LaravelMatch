<?php

namespace App\Http\Controllers\Profiles;

use App\Http\Controllers\Controller;
use App\Http\Requests\Message\StoreMessageRequest;
use App\Models\Profile;
use App\Services\ProfileService;
use App\Services\InboxService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;
use App\Services\MessageService;
use Illuminate\Support\Facades\Gate;

class ProfileController extends Controller
{
    protected $profileService;
    protected $inboxService;
    protected $messageService;

    public function __construct(
        ProfileService $profileService,
        InboxService $inboxService,
        MessageService $messageService
    ) {
        $this->profileService = $profileService;
        $this->inboxService = $inboxService;
        $this->messageService = $messageService;
    }

    /**
     * Display the Profiles index page
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Profile::class);

        $filterParams = $request->query();
        $results = $this->profileService->filter($filterParams);

        return Inertia::render('profiles/Index', [
            'users' => Inertia::defer(fn() => $results),
            'filterParams' => $filterParams,
            'filterOptions' => $this->profileService->getFilterOptions()
        ]);
    }

    /**
     * Display the Profiles show page
     */
    public function show(Request $request, User $user)
    {
        Gate::authorize('view', Profile::class);

        return Inertia::render('profiles/Show', [
            'user' => $user,
        ]);
    }

    /**
     * Send message to the Profile owner
     */
    public function sendMessage(StoreMessageRequest $request, User $user)
    {
        Gate::authorize('sendMessage', [Profile::class, $user]);

        $inbox = $this->inboxService->loadConversation($request->user()->id, $user->id);
        $message = $this->messageService->save($inbox, $request->all());

        if (!$message) {
            return response()->json(['message' => 'Failed to send message'], 500);
        }

        return response()->json(['message' => 'Your message was sent successfully!'], 200);
    }
}
