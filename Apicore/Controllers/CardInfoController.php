<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\CardInfo;
use Apicore\Schemas\CardInfoSchema;

final class CardInfoController extends BaseController
{
    protected const MODEL_CLASS = CardInfo::class;
    protected const SCHEMA = CardInfoSchema::class;
}