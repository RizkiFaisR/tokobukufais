<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Reusable page size for simple paginated screens.
     */
    protected int $perPage = 8;
}
