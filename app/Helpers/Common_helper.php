<?php

if (!function_exists('has_permission')) {
    function has_permission($permission_key)
    {
        $session = session();
        $permissions = $session->get('user_permissions') ?? [];

        return in_array($permission_key, $permissions);
    }
}

if (!function_exists('has_any_permission')) {
    function has_any_permission(array $permissions)
    {
        $sessionPermissions = session()->get('user_permissions') ?? [];
        
        foreach ($permissions as $perm) {
            if (in_array($perm, $sessionPermissions)) {
                return true;
            }
        }
        
        return false;
    }
}
