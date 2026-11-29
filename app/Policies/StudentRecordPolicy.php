<?php

namespace App\Policies;

use App\Models\StudentRecord;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentRecordPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the student record.
     */
    public function view(User $user, StudentRecord $studentRecord): bool
    {
        return $user->canAccessStudent($studentRecord);
    }

    /**
     * Determine whether the user can create student records.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the student record.
     */
    public function update(User $user, StudentRecord $studentRecord): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the student record.
     */
    public function delete(User $user, StudentRecord $studentRecord): bool
    {
        return $user->isSuperAdmin();
    }
}
