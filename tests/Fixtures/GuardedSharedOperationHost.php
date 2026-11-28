<?php

declare(strict_types=1);

namespace SkyRaptor\FilamentJobFeedback\Tests\Fixtures;

use Illuminate\Support\Facades\Auth;

class GuardedSharedOperationHost extends SharedOperationHost
{
    protected function sharedOperationOwner(): int|string|null
    {
        return Auth::guard('shared')->id();
    }
}
