<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Models\Post;
use Illuminate\Support\Collection;

final readonly class SearchPostsAction
{
    /**
     * Search for posts by name, reference_id, or slug.
     *
     * @param string|null $query
     * @param int $limit
     * @return Collection
     */
    public function handle(?string $query = null, int $limit = 200): Collection
    {
        $posts = Post::query()
            ->with('user')
            ->when(!empty($query), function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('reference_id', 'like', '%' . $query . '%')
                  ->orWhere('slug', 'like', '%' . $query . '%');
            })
            ->where('user_id', '<>', auth()->user()->id)
            ->limit($limit)
            ->get();

        return $posts;
    }
}
