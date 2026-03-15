<?php

namespace App\Http\Resources\Admin\v1\Users;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Http\Resources\Admin\v1\Roles\RoleResource;
use App\Models\AuctionSheetDetail;
use App\Models\Post;
use App\Models\WishList;

class DealerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    // Counts
    $myAds = Post::where('user_id', $this->resource->id)
        ->where('status', 'active')
        ->count();

    $myAuctionSheets = AuctionSheetDetail::where('user_id', $this->resource->id)->count();
    $myWishLists = WishList::where('user_id', $this->resource->id)->count();
    $myInspections = 0;

    return [
        'id' => (string) $this->resource->id,
        'type' => 'dealer',

        // ✅ dealer at top level
        'dealer' => new UserResource($this->resource->dealer),

        // optional: keep attributes ONLY for dealer-specific data
        'attributes' => [
            'id' => $this->resource->id,
        ],

        'relationships' => [
            'roles' => $this->whenLoaded(
                'roles',
                fn () =>
                    $this->roles->isNotEmpty()
                        ? RoleResource::collection($this->roles)
                        : []
            ),
            'medias' => $this->whenLoaded('medias'),
        ],

        'links' => [
            'self' => route('admin-v1:users:show', $this->resource),
        ],

        'count' => [
            'myAds' => $myAds,
            'myAuctionSheets' => $myAuctionSheets,
            'myWishLists' => $myWishLists,
            'myInspections' => $myInspections,
        ],
    ];
}

}
