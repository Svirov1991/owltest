<?php

use Illuminate\Support\Facades\App;

if ( ! function_exists('isRoot')) {
    function isRoot(): bool
    {
        return (bool)auth()?->user()?->can(config('permission.root-name'));
    }

}
if ( ! function_exists('isOwner')) {
    function isOwner() : bool
    {
        if(!auth()?->user()){
            return false;
        }
        return \App\Models\Tenant::current()?->company?->owner_id === auth()?->user()?->id;
    }

}

