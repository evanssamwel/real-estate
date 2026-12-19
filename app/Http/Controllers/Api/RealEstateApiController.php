<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Property;
use App\User;
use App\Post;

class RealEstateApiController extends Controller
{
    private function formatProperty(Property $property, $detailed = false)
    {
        $imageUrl = ($property->image && Storage::disk('public')->exists('property/' . $property->image))
            ? url(Storage::url('property/' . $property->image))
            : url(asset('frontend/images/real_estate.jpg'));

        $avgRating = $property->relationLoaded('rating') && $property->rating->count() > 0
            ? round($property->rating->avg('rating'), 2)
            : null;

        $data = [
            'id'             => $property->id,
            'title'          => $property->title,
            'slug'           => $property->slug,
            'url'            => route('property.show', $property->slug),
            'price'          => (float) $property->price,
            'price_per_sqft' => $property->area > 0 ? round($property->price / $property->area, 2) : null,
            'purpose'        => $property->purpose,
            'type'           => $property->type,
            'featured'       => (bool) $property->featured,
            'bedroom'        => (int) $property->bedroom,
            'bathroom'       => (int) $property->bathroom,
            'area_sqft'      => (int) $property->area,
            'city'           => $property->city,
            'city_slug'      => $property->city_slug,
            'address'        => $property->address,
            'coordinates'    => [
                'latitude'  => (float) $property->location_latitude,
                'longitude' => (float) $property->location_longitude,
            ],
            'image_url'      => $imageUrl,
            'rating_avg'     => $avgRating,
            'comments_count' => isset($property->comments_count) ? (int) $property->comments_count : null,
            'created_at'     => $property->created_at ? $property->created_at->toIso8601String() : null,
        ];

        if ($detailed) {
            $floorPlanUrl = ($property->floor_plan && Storage::disk('public')->exists('property/' . $property->floor_plan))
                ? url(Storage::url('property/' . $property->floor_plan))
                : null;

            $data['description']    = strip_tags($property->description);
            $data['nearby']         = strip_tags($property->nearby);
            $data['floor_plan_url'] = $floorPlanUrl;
            $data['features']       = $property->features->pluck('name')->values();
            $data['gallery_urls']   = $property->gallery->map(function ($g) {
                return url(Storage::url('property/gallery/' . $g->name));
            })->values();
            $data['advisor']        = $property->user ? [
                'id'    => $property->user->id,
                'name'  => $property->user->name,
                'email' => $property->user->email,
                'about' => $property->user->about,
            ] : null;
        }

        return $data;
    }

    public function properties(Request $request)
    {
        $query = Property::with('rating')->withCount('comments');

        $query->when($request->city, function ($q, $city) {
            $term = strtolower($city);
            return $q->whereRaw('LOWER(city) LIKE ? OR LOWER(city_slug) LIKE ?', ['%' . $term . '%', '%' . $term . '%']);
        })->when($request->purpose, function ($q, $purpose) {
            return $q->where('purpose', $purpose);
        })->when($request->type, function ($q, $type) {
            return $q->where('type', $type);
        })->when($request->featured, function ($q) {
            return $q->where('featured', 1);
        })->when($request->bedroom, function ($q, $bedroom) {
            return $q->where('bedroom', '>=', (int) $bedroom);
        })->when($request->minprice, function ($q, $min) {
            return $q->where('price', '>=', (float) $min);
        })->when($request->maxprice, function ($q, $max) {
            return $q->where('price', '<=', (float) $max);
        });

        switch ($request->get('sort', 'newest')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'area_desc':
                $query->orderBy('area', 'desc');
                break;
            case 'beds_desc':
                $query->orderBy('bedroom', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $perPage = min(50, max(1, (int) $request->get('per_page', 12)));
        $paginator = $query->paginate($perPage);

        return response()->json([
            'data' => collect($paginator->items())->map(function ($p) {
                return $this->formatProperty($p, false);
            })->values(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }

    public function propertyShow($slug)
    {
        $property = Property::with('features', 'gallery', 'user', 'rating')
            ->withCount('comments')
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json([
            'data' => $this->formatProperty($property, true),
        ]);
    }

    public function cities()
    {
        $all = Property::latest()->get(['city', 'city_slug', 'image', 'price']);
        $cities = $all->groupBy('city_slug')->map(function ($items) {
            $first = $items->first();
            $imgUrl = ($first->image && Storage::disk('public')->exists('property/' . $first->image))
                ? url(Storage::url('property/' . $first->image))
                : url(asset('frontend/images/real_estate.jpg'));
            return [
                'city'          => $first->city,
                'city_slug'     => $first->city_slug,
                'listing_count' => $items->count(),
                'avg_price'     => round($items->avg('price'), 2),
                'image_url'     => $imgUrl,
            ];
        })->values();

        return response()->json(['data' => $cities]);
    }

    public function agents()
    {
        $agents = User::where('role_id', 2)->latest()->get()->map(function ($agent) {
            $avatarUrl = ($agent->image && Storage::disk('public')->exists('users/' . $agent->image))
                ? url(Storage::url('users/' . $agent->image))
                : url(asset('frontend/images/default.png'));
            return [
                'id'             => $agent->id,
                'name'           => $agent->name,
                'username'       => $agent->username,
                'email'          => $agent->email,
                'about'          => $agent->about,
                'avatar_url'     => $avatarUrl,
                'listings_count' => Property::where('agent_id', $agent->id)->count(),
                'profile_url'    => route('agents.show', $agent->id),
            ];
        })->values();

        return response()->json(['data' => $agents]);
    }

    public function posts()
    {
        $posts = Post::with('user', 'categories', 'tags')
            ->where('status', 1)
            ->latest()
            ->get()
            ->map(function ($post) {
                $coverUrl = ($post->image && Storage::disk('public')->exists('posts/' . $post->image))
                    ? url(Storage::url('posts/' . $post->image))
                    : url(asset('frontend/images/real_estate.jpg'));
                return [
                    'id'         => $post->id,
                    'title'      => $post->title,
                    'slug'       => $post->slug,
                    'url'        => route('blog.show', $post->slug),
                    'excerpt'    => str_limit(strip_tags($post->body), 180),
                    'image_url'  => $coverUrl,
                    'view_count' => (int) $post->view_count,
                    'author'     => $post->user ? $post->user->name : null,
                    'categories' => $post->categories->pluck('name')->values(),
                    'tags'       => $post->tags->pluck('name')->values(),
                    'created_at' => $post->created_at ? $post->created_at->toIso8601String() : null,
                ];
            })->values();

        return response()->json(['data' => $posts]);
    }
}
