<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\UserCard;
use Apicore\Schemas\UserCardSchema;

final class UserCardController extends BaseController
{
    protected const MODEL_CLASS = UserCard::class;
    protected const SCHEMA = UserCardSchema::class;
}