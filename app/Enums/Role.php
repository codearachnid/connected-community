<?php

namespace App\Enums;

/**
 * Staff roles (Spatie permission role names). Members carry no role:
 * being signed in with a verified email is what makes someone a member.
 */
enum Role: string
{
    case Admin = 'admin';
    case CommunityManager = 'community_manager';
    case Treasurer = 'treasurer';

    /**
     * Roles allowed into each staff panel. Admin gets into every panel.
     *
     * @return array<string, list<self>>
     */
    public static function panels(): array
    {
        return [
            'admin' => [self::Admin],
            'community' => [self::Admin, self::CommunityManager],
            'finance' => [self::Admin, self::Treasurer],
        ];
    }
}
