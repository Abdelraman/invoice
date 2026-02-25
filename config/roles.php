<?php

return [
    'available_roles' => [
        ['entity' => 'roles', 'translation' => 'roles.roles', 'permissions' => ['create', 'read', 'update', 'delete']],
        ['entity' => 'admins', 'translation' => 'admins.admins', 'permissions' => ['create', 'read', 'update', 'delete']],
        // ['entity' => 'users', 'translation' => 'users.users', 'permissions' => ['read']],
        ['entity' => 'countries', 'translation' => 'countries.countries', 'permissions' => ['create', 'read', 'update', 'delete']],
        ['entity' => 'governorates', 'translation' => 'governorates.governorates', 'permissions' => ['create', 'read', 'update', 'delete']],
        ['entity' => 'areas', 'translation' => 'areas.areas', 'permissions' => ['create', 'read', 'update', 'delete']],
        ['entity' => 'tenants', 'translation' => 'tenants.tenants', 'permissions' => ['create', 'read', 'update', 'delete']],
        ['entity' => 'contracts', 'translation' => 'contracts.contracts', 'permissions' => ['create', 'read', 'update', 'delete']],
        ['entity' => 'invoices', 'translation' => 'invoices.invoices', 'permissions' => ['read']],
        ['entity' => 'payments', 'translation' => 'payments.payments', 'permissions' => ['read']],
    ],

];
