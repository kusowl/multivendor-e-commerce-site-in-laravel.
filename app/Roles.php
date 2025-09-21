<?php

namespace App;

enum Roles: string
{
    case Customer = 'customer';
    case Vendor = 'vendor';
    case DeliveryPartner = 'partner';
    case Admin = 'admin';

    /**
     * @param  Roles[]  $roles
     * @return string
     */
    public static function rolesToString(Roles ...$roles)
    {
        return implode(',', array_map(fn (Roles $role) => $role->value, $roles));
    }
}
