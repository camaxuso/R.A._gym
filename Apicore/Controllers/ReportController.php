<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\Report;
use Apicore\Schemas\ReportSchema;

final class ReportController extends BaseController
{
    protected const MODEL_CLASS = Report::class;
    protected const SCHEMA = ReportSchema::class;
}