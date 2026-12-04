<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\State;
use Apicore\Schemas\StateSchema;

final class StateController extends BaseController
{
    protected const MODEL_CLASS = State::class;
    protected const SCHEMA = StateSchema::class;
}