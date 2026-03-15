<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Users;

use App\Enums\Admin\v1\UserStatus;
use App\Models\User;
use App\Http\Payloads\Admin\v1\Users\UpdateUserPayload;
use App\Models\Dealer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

final readonly class UpdateUserAction
{
    public function handle(UpdateUserPayload $payload): ?User
    {
        if ($payload->id) {
            $user = User::findOrFail($payload->id);
        } else {
            $user = new User();
        }

        if ($payload->email_verify && $payload->phone_verify) {
            $user->signup_type = 'both';
            $user->status = UserStatus::VERIFIED->value;
        } else if ($payload->email_verify && !$payload->phone_verify) {
            $user->signup_type = 'email';
            $user->status = UserStatus::VERIFIED->value;
        } else if (!$payload->email_verify && $payload->phone_verify) {
            $user->signup_type = 'phone_number';
            $user->status = UserStatus::VERIFIED->value;
        } else if (!$payload->email_verify && !$payload->phone_verify) {
            $user->status = UserStatus::REGISTERED->value;
        } else {
            $user->is_mannual = 1;
            $user->status = UserStatus::VERIFIED->value;
        }

        $user->name  = $payload->name;
        $user->email = $payload->email;
        $user->street_address = $payload->street_address;
        $user->country_id = $payload->country_id;
        $user->province_id = $payload->province_id;
        $user->city_id = $payload->city_id;
        $user->area_id = $payload->area_id;
        $user->zip_code = $payload->zip_code;
        $user->slogan = $payload->slogan;

        if ($payload->password) {
            $user->password = Hash::make($payload->password);
        }
        if ($payload->phone_number) {
            $user->phone_number = $payload->phone_number;
        }
        if (isset($payload->is_active)) {
            $user->is_active = $payload->is_active;
        }
        if (isset($payload->sort_order)) {
            $user->sort_order = $payload->sort_order;
        }
        if ($payload->user_type) {
            $user->user_type = $payload->user_type;
        }

        $user->save();

        if (count($payload->dealer_ids)) {
            $check = Dealer::where('sale_agent_id', $user->id)
                ->get();

            $old_dealer_ids = $check->pluck('dealer_id')->toArray();
            $new_dealers_ids = array_diff($payload->dealer_ids, $old_dealer_ids);
            if (count($new_dealers_ids)) {
                $new_dealers = User::whereIn('id', $new_dealers_ids)->get();
                $new_dealers = $new_dealers->pluck('name')->toArray();
                activity()
                    ->performedOn($user)
                    ->causedBy(auth()->user())
                    ->useLog('dealers_assigned')
                    ->withProperties(['method' => 'dealers_assigned', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has assigned ' . implode(', ', $new_dealers) . ' dealer(s) to ' . $user->name);
            }

            $prev_dealer_ids = array_diff($old_dealer_ids, $payload->dealer_ids);
            if (count($prev_dealer_ids)) {
                $old_dealers = User::whereIn('id', $prev_dealer_ids)->get();
                $old_dealers = $old_dealers->pluck('name')->toArray();
                activity()
                    ->performedOn($user)
                    ->causedBy(auth()->user())
                    ->useLog('removed_dealers')
                    ->withProperties(['method' => 'removed_dealers', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has removed ' . implode(', ', $old_dealers) . ' dealer(s) from ' . $user->name);
            }
            
            Dealer::where('sale_agent_id', $user->id)->delete();
            foreach ($payload->dealer_ids as $dealerId) {
                $dealer = Dealer::firstOrCreate(
                    ['dealer_id' => $dealerId, 'sale_agent_id' => $user->id],
                    ['sale_agent_id' => $user->id, 'dealer_id' => $dealerId]
                );

                // Optional: update sale_agent_id if it was found
                $dealer->update(['sale_agent_id' => $user->id]);
            }
        } else {
            Dealer::where('sale_agent_id', $user->id)->delete();
        }

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->useLog('user_updated')
            ->withProperties(['method' => 'user_updated', 'status' => 'success'])
            ->log(auth()->user()->name . ' has updated the user ' . $user->name);

        // Sync roles if provided and valid
        if (isset($payload->roles)) {

            if (!empty($payload->roles) && is_array($payload->roles)) {

                $roles = Role::whereIn('id', $payload->roles)
                    ->pluck('id')
                    ->toArray();

                $user->syncRoles($roles); // sync new roles

            } else {
                $user->syncRoles([]); // remove all roles
                // OR
                // $user->syncRoles(null);
            }
        }

        return $user;
    }
}
