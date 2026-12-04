<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\UserMembership;
use Apicore\Schemas\UserMembershipSchema;

final class UserMembershipController extends BaseController
{
    protected const MODEL_CLASS = UserMembership::class;
    protected const SCHEMA = UserMembershipSchema::class;
}