<?php
declare(strict_types=1);
namespace Apicore\Controllers;

use Apicore\Models\Payment;
use Apicore\Schemas\PaymentSchema;

final class PaymentController extends BaseController
{
    protected const MODEL_CLASS = Payment::class;
    protected const SCHEMA = PaymentSchema::class;
}