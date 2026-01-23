<?php

namespace App\Hiker\Resources\Organizations;

use Hiker\Hiker;
use Illuminate\Contracts\Auth\Authenticatable;
use Hiker\Permissions\Profileable;

class Profile implements Profileable
{
    /**
     * The current user model.
     */
    protected Authenticatable $user;

    /**
     * Create the roles profile controller.
     *
     * @return void
     */
    public function __construct(Authenticatable $user)
    {
        $this->user = $user;
    }

    /**
     * Get current role value.
     */
    public function get()
    {
        return $this->user->currentOrganization();
    }

    /**
     * Set current company value.
     *
     * @param  mixed  $value
     * @return void
     */
    public function set($value)
    {
        $this->user->setCurrentOrganization($value);
    }
}
