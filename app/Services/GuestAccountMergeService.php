<?php

namespace App\Services;

use App\Models\User;

class GuestAccountMergeService
{
    /**
     * Guest orders are not attached by email. Registration does not verify
     * the inbox, and orders do not store a browser/session owner token.
     * Historical guest records stay on their original guest account.
     */
    public function mergeForUser(User $user): int
    {
        return 0;
    }
}
