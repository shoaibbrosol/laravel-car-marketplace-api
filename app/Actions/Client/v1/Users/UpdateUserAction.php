<?php

declare(strict_types=1);

namespace App\Actions\Client\v1\Users;

use App\Enums\Admin\v1\MediaModels;
use App\Models\User;
use App\Http\Payloads\Client\v1\Users\UpdateUserPayload;
use App\Models\Media;
use App\Models\Role;
use App\Services\MediaService;
use Illuminate\Support\Facades\Hash;

final readonly class UpdateUserAction
{
    public function handle(UpdateUserPayload $payload): ?User
    {
        $user = User::findOrFail($payload->id);
        $image = $payload->image;

        $allowNull = [
            'bio',
            'street_address',
            'country_id',
            'state_id',
            'city_id',
        ];

        $data = collect($payload->toArray())
            ->except(['image', 'id'])
            ->reject(function ($value, $key) use ($allowNull) {
                return is_null($value) && !in_array($key, $allowNull);
            })->toArray();

        $user->fill($data)->save();

        if ($image) {
            MediaService::deleteModelImages($user);
            $images[] = $image;
            $files = MediaService::createFilePayload($images);

            $modelEnum = MediaModels::models['user'] ?? null;
            $modelClass = $modelEnum['value'];

            if (! $modelClass || !class_exists($modelClass)) {
                abort(400, "Invalid model type: quota");
            }

            MediaService::createMedia($user, "auction_sheet_details", $files, $modelClass, $modelEnum['thumbnail'], [], $modelEnum['watermark']);
        }

        return $user;
    }
}
