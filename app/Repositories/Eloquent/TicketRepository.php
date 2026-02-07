<?php

namespace App\Repositories\Eloquent;

use App\Models\Ticket;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class TicketRepository extends BaseRepository implements TicketRepositoryInterface
{
    /**
     * Helper to get the model instance.
     *
     * @return Model
     */
    public function getModel(): Model
    {
        return new Ticket();
    }
}
