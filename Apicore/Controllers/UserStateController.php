<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\UserState;
use Apicore\Schemas\UserStateSchema;

final class UserStateController extends BaseController
{
    protected const MODEL_CLASS = UserState::class;
    protected const SCHEMA = UserStateSchema::class;
}