<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\Membership;
use Apicore\Schemas\MembershipSchema;

final class MembershipController extends BaseController
{
    protected const MODEL_CLASS = Membership::class;
    protected const SCHEMA = MembershipSchema::class;
}