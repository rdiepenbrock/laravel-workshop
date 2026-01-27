<?php

namespace App\Queries;

use App\Models\Profile;
use Illuminate\Support\Collection;

class TimelineQuery
{
    public function __construct(private Profile $viewer) {}

    public static function forViewer(Profile $viewer): self {
        return new self($viewer);
    }

    public function paginate(int $perPage = 20)
    {

    }

    public function get(): Collection
    {

    }
}
