<?php

/*
|--------------------------------------------------------------------------
| list of permissions
|--------------------------------------------------------------------------
|
| This is the list of permissions that are used by the application.
*/
return [
    // patients
    'patients:view',
    'patients:create',
    'patients:update',
    'patients:delete',

    // checkup
    'checkup:view',
    'checkup:create',
    'checkup:update',
    'checkup:delete',

    // recipes
    'recipes:view',
    'recipes:create',
    'recipes:update',
    'recipes:delete',
    'recipes:process',
];
