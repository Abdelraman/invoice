<?php

namespace App\Enums;

enum UserTypeEnum: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case USER = 'user';

}//end of enum
