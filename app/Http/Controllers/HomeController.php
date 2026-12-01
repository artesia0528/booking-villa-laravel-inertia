<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\PublicHomeData;
use Inertia\Inertia;
use Inertia\Response;

final class HomeController extends Controller
{
    public function __invoke(PublicHomeData $data): Response
    {
        return Inertia::render('Welcome', $data->payload());
    }
}
