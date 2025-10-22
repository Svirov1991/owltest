<?php

namespace App\Policies;
 use App\Models\User;

 class ZonePolicy extends BasePolicy
 {
     public static function getPermissionPrefix(): string
     {
         return 'zone';
     }

 }
