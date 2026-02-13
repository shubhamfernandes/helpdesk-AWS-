<?php

namespace App\Policies;

use App\Models\TicketFile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketFilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TicketFile $ticketFile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TicketFile $ticketFile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TicketFile $ticketFile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TicketFile $ticketFile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TicketFile $ticketFile): bool
    {
        return false;
    }

    public function download(User $user, TicketFile $file): bool
    {
        // Allow uploader
        if ((int) $file->uploaded_by === (int) $user->id) {
            return true;
        }

        // Allow admin
        if ($user->is_admin) {
            return true;
        }

        return false;
    }
}
