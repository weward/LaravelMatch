<?php

namespace App\Services;

use App\Enums\ProfileFilterOptions;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProfileService
{
    protected $perPage;

    public function __construct()
    {
        $this->perPage = ProfileFilterOptions::perPage();
    }

    public function filter($params)
    {
        $entities = User::with(['profile']);

        if (Auth::check()) {
            $entities = $entities->whereNot('id', request()->user()->id);
        }

        if (isset($params['age'])) {
            $entities = $entities->whereHas('profile', function ($query) use ($params) {
                $query->whereBetween('age', [$params['age'][0], $params['age'][1]]);
            });
        }

        $perPage = $params['per_page'] ?? $this->perPage;

        $entities = $entities->paginate($perPage);

        return $entities;
    }

    public function getFilterOptions()
    {
        return ProfileFilterOptions::all();
    }
}
