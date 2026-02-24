<?php

namespace App\Providers;

use App\Events\CommentCreated;
use App\Listeners\SendCommentCreatedNotification;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(CommentCreated::class, SendCommentCreatedNotification::class);
    }
}
