<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\UserPhoto;
use Apicore\Schemas\UserPhotoSchema;

final class UserPhotoController extends BaseController
{
    protected const MODEL_CLASS = UserPhoto::class;
    protected const SCHEMA = UserPhotoSchema::class;
}