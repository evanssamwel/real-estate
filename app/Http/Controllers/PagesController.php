<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\Contact;

use App\Property;
use App\Message;
use App\Gallery;
use App\Comment;
use App\Rating;
use App\Post;
use App\User;
use App\Favorite;

use Carbon\Carbon;
use Auth;
use DB;
use Illuminate\Support\Facades\Schema;

class PagesController extends Controller
{
    private function applyPropertyFiltersAndSort($query, Request $request)
    {
        $query->when($request->purpose, function ($q, $purpose) {
            return $q->where('purpose', $purpose);
        })->when($request->type, function ($q, $type) {
            return $q->where('type', $type);
        })->when($request->featured, function ($q) {
            return $q->where('featured', 1);
        });

        switch ($request->get('sort', 'newest')) {
            case 'price_asc':
                return $query->orderBy('price', 'asc');
            case 'price_desc':
                return $query->orderBy('price', 'desc');
            case 'area_desc':
                return $query->orderBy('area', 'desc');
            case 'beds_desc':
                return $query->orderBy('bedroom', 'desc');
            default:
                return $query->latest();
        }
    }

    public function properties(Request $request)
    {
        $cities = Property::select('city','city_slug')->distinct('city_slug')->get();
        $query  = Property::with('rating')->withCount('comments');
        $properties = $this->applyPropertyFiltersAndSort($query, $request)
                            ->paginate(12)
                            ->appends($request->query());

        return view('pages.properties.property', compact('properties','cities'));
    }

    public function propertieshow($slug)
    {
        $property = Property::with('features','gallery','user','comments')
                            ->withCount('comments')
                            ->where('slug', $slug)
                            ->firstOrFail();

        $rating = Rating::where('property_id',$property->id)->where('type','property')->avg('rating');                   

        $relatedproperty = Property::latest()
                    ->where('purpose', $property->purpose)
                    ->where('type', $property->type)
                    ->where('bedroom', $property->bedroom)
                    ->where('bathroom', $property->bathroom)
                    ->where('id', '!=' , $property->id)
                    ->take(5)->get();

        $videoembed = $this->convertYoutube($property->video, 560, 315);

        $cities = Property::select('city','city_slug')->distinct('city_slug')->get();

        // Track Recently Viewed Properties in session (newest first, up to 5)
        $recentIds = session('recently_viewed_properties', []);
        $recentIds = array_values(array_diff($recentIds, [$property->id]));
        array_unshift($recentIds, $property->id);
        $recentIds = array_slice($recentIds, 0, 5);
        session(['recently_viewed_properties' => $recentIds]);

        $otherRecentIds = array_slice(array_values(array_diff($recentIds, [$property->id])), 0, 4);
        $recentlyViewed = count($otherRecentIds) > 0
            ? Property::whereIn('id', $otherRecentIds)->get()->sortBy(function ($item) use ($otherRecentIds) {
                return array_search($item->id, $otherRecentIds);
            })->values()
            : collect();

        return view('pages.properties.single', compact('property','rating','relatedproperty','videoembed','cities','recentlyViewed'));
    }


    // AGENT PAGE
    public function agents()
    {
        $agents = User::latest()->where('role_id', 2)->paginate(12);

        return view('pages.agents.index', compact('agents'));
    }

    public function agentshow($id)
    {
        $agent      = User::findOrFail($id);
        $properties = Property::latest()->where('agent_id', $id)->paginate(10);

        return view('pages.agents.single', compact('agent','properties'));
    }


    // BLOG PAGE
    public function blog()
    {
        $month = request('month');
        $year  = request('year');

        $posts = Post::latest()->withCount('comments')
                                ->when($month, function ($query, $month) {
                                    return $query->whereMonth('created_at', Carbon::parse($month)->month);
                                })
                                ->when($year, function ($query, $year) {
                                    return $query->whereYear('created_at', $year);
                                })
                                ->where('status',1)
                                ->paginate(10);

        return view('pages.blog.index', compact('posts'));
    }

    public function blogshow($slug)
    {
        $post = Post::with('comments')->withCount('comments')->where('slug', $slug)->firstOrFail(); 

        $blogkey = 'blog-' . $post->id;
        if(!Session::has($blogkey)){
            $post->increment('view_count');
            Session::put($blogkey,1);
        }

        return view('pages.blog.single', compact('post'));
    }


    // BLOG COMMENT
    public function blogComments(Request $request, $id)
    {
        $request->validate([
            'body'  => 'required'
        ]);

        $post = Post::find($id);

        $post->comments()->create(
            [
                'user_id'   => Auth::id(),
                'body'      => $request->body,
                'parent'    => $request->parent,
                'parent_id' => $request->parent_id
            ]
        );

        return back();
    }


    // BLOG CATEGORIES
    public function blogCategories()
    {
        $posts = Post::latest()->withCount(['comments','categories'])
                                ->whereHas('categories', function($query){
                                    $query->where('categories.slug', '=', request('slug'));
                                })
                                ->where('status',1)
                                ->paginate(10);

        return view('pages.blog.index', compact('posts'));
    }

    // BLOG TAGS
    public function blogTags()
    {
        $posts = Post::latest()->withCount('comments')
                                ->whereHas('tags', function($query){
                                    $query->where('tags.slug', '=', request('slug'));
                                })
                                ->where('status',1)
                                ->paginate(10);

        return view('pages.blog.index', compact('posts'));
    }

    // BLOG AUTHOR
    public function blogAuthor()
    {
        $posts = Post::latest()->withCount('comments')
                                ->whereHas('user', function($query){
                                    $query->where('username', '=', request('username'));
                                })
                                ->where('status',1)
                                ->paginate(10);

        return view('pages.blog.index', compact('posts'));
    }



    // MESSAGE TO AGENT (SINGLE AGENT PAGE)
    public function messageAgent(Request $request)
    {
        $request->validate([
            'agent_id'  => 'required',
            'name'      => 'required',
            'email'     => 'required',
            'phone'     => 'required',
            'message'   => 'required'
        ]);

        Message::create($request->all());

        if($request->ajax()){
            return response()->json(['message' => 'Message send successfully.']);
        }

    }

    
    // CONATCT PAGE
    public function contact()
    {
        return view('pages.contact');
    }

    public function messageContact(Request $request)
    {
        $request->validate([
            'name'      => 'required',
            'email'     => 'required',
            'phone'     => 'required',
            'message'   => 'required'
        ]);

        $message  = $request->message;
        $mailfrom = $request->email;
        
        Message::create([
            'agent_id'  => 1,
            'name'      => $request->name,
            'email'     => $mailfrom,
            'phone'     => $request->phone,
            'message'   => $message
        ]);
            
        $adminname  = User::find(1)->name;
        $mailto     = $request->mailto;

        Mail::to($mailto)->send(new Contact($message,$adminname,$mailfrom));

        if($request->ajax()){
            return response()->json(['message' => 'Message send successfully.']);
        }

    }

    public function contactMail(Request $request)
    {
        return $request->all();
    }


    // GALLERY PAGE
    public function gallery()
    {
        $galleries = Gallery::latest()->paginate(12);

        return view('pages.gallery',compact('galleries'));
    }


    // PROPERTY COMMENT
    public function propertyComments(Request $request, $id)
    {
        $request->validate([
            'body'  => 'required'
        ]);

        $property = Property::find($id);

        $property->comments()->create(
            [
                'user_id'   => Auth::id(),
                'body'      => $request->body,
                'parent'    => $request->parent,
                'parent_id' => $request->parent_id
            ]
        );

        return back();
    }


    // PROPERTY RATING
    public function propertyRating(Request $request)
    {
        $rating      = $request->input('rating');
        $property_id = $request->input('property_id');
        $user_id     = $request->input('user_id');
        $type        = 'property';

        $rating = Rating::updateOrCreate(
            ['user_id' => $user_id, 'property_id' => $property_id, 'type' => $type],
            ['rating' => $rating]
        );

        if($request->ajax()){
            return response()->json(['rating' => $rating]);
        }
    }


    // PROPERTY CITIES
    public function propertyCities(Request $request)
    {
        $cities = Property::select('city','city_slug')->distinct('city_slug')->get();
        $query  = Property::with('rating')->withCount('comments')
                        ->where('city_slug', request('cityslug'));
        $properties = $this->applyPropertyFiltersAndSort($query, $request)
                        ->paginate(12)
                        ->appends($request->query());

        return view('pages.properties.property', compact('properties','cities'));
    }

    // TOGGLE SAVED / FAVORITE PROPERTY
    public function toggleFavorite(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        $saved = false;
        $sessionIds = session('saved_properties', []);

        if (Auth::check() && Schema::hasTable('favorites')) {
            $existing = Favorite::where('user_id', Auth::id())
                                ->where('property_id', $property->id)
                                ->first();
            if ($existing) {
                $existing->delete();
                $sessionIds = array_values(array_diff($sessionIds, [$property->id]));
                $saved = false;
            } else {
                Favorite::create([
                    'user_id'     => Auth::id(),
                    'property_id' => $property->id,
                ]);
                $saved = true;
            }
            session(['saved_properties' => $sessionIds]);
            $dbIds = Favorite::where('user_id', Auth::id())->pluck('property_id')->toArray();
            $count = count(array_unique(array_merge($dbIds, $sessionIds)));
        } else {
            if (in_array($property->id, $sessionIds)) {
                $sessionIds = array_values(array_diff($sessionIds, [$property->id]));
                $saved = false;
            } else {
                $sessionIds[] = $property->id;
                $saved = true;
            }
            session(['saved_properties' => array_values(array_unique($sessionIds))]);
            $count = count($sessionIds);
        }

        $message = $saved
            ? 'Added "' . str_limit($property->title, 30) . '" to Saved Homes'
            : 'Removed from Saved Homes';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'saved'   => $saved,
                'count'   => $count,
                'message' => $message,
            ]);
        }

        return back();
    }

    // SAVED HOMES PAGE
    public function savedProperties()
    {
        $savedIds = session('saved_properties', []);
        if (Auth::check() && Schema::hasTable('favorites')) {
            $dbIds = Favorite::where('user_id', Auth::id())->pluck('property_id')->toArray();
            $savedIds = array_values(array_unique(array_merge($dbIds, $savedIds)));
        }

        $properties = Property::whereIn('id', $savedIds)
                        ->latest()
                        ->with('rating')
                        ->withCount('comments')
                        ->get();

        return view('pages.saved', compact('properties'));
    }

    // TOGGLE PROPERTY COMPARISON (MAX 3)
    public function toggleCompare(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        $compareIds = session('compare_properties', []);
        $comparing = false;
        $maxReached = false;

        if (in_array($property->id, $compareIds)) {
            $compareIds = array_values(array_diff($compareIds, [$property->id]));
            $comparing = false;
            $message = 'Removed from comparison';
        } elseif (count($compareIds) >= 3) {
            $maxReached = true;
            $message = 'You can compare up to 3 residences at once.';
        } else {
            $compareIds[] = $property->id;
            $comparing = true;
            $message = 'Added "' . str_limit($property->title, 26) . '" to Compare (' . count($compareIds) . '/3)';
        }

        session(['compare_properties' => $compareIds]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'comparing'   => $comparing,
                'count'       => count($compareIds),
                'max_reached' => $maxReached,
                'message'     => $message,
            ]);
        }

        return back();
    }

    // CLEAR COMPARISON TRAY
    public function clearCompare(Request $request)
    {
        session()->forget('compare_properties');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['count' => 0, 'message' => 'Comparison list cleared']);
        }

        return redirect()->route('compare');
    }

    // SIDE-BY-SIDE COMPARE PAGE
    public function compareProperties()
    {
        $compareIds = session('compare_properties', []);
        $properties = count($compareIds) > 0
            ? Property::with('features', 'rating', 'user')
                ->withCount('comments')
                ->whereIn('id', $compareIds)
                ->get()
                ->sortBy(function ($item) use ($compareIds) {
                    return array_search($item->id, $compareIds);
                })
                ->values()
            : collect();

        $allFeatureNames = $properties->flatMap(function ($p) {
            return $p->features->pluck('name');
        })->unique()->sort()->values();

        return view('pages.compare', compact('properties', 'allFeatureNames'));
    }

    // INTERACTIVE MAP EXPLORER
    public function mapView(Request $request)
    {
        $cities = Property::select('city', 'city_slug')->distinct('city_slug')->get();
        $query  = Property::with('user', 'rating')->withCount('comments');

        $query->when($request->purpose, function ($q, $purpose) {
            return $q->where('purpose', $purpose);
        })->when($request->type, function ($q, $type) {
            return $q->where('type', $type);
        })->when($request->city, function ($q, $city) {
            return $q->where('city_slug', $city);
        });

        $properties = $query->latest()->get();

        return view('pages.map', compact('properties', 'cities'));
    }


    // YOUTUBE LINK TO EMBED CODE
    private function convertYoutube($youtubelink, $w = 250, $h = 140) {
        return preg_replace(
            "/\s*[a-zA-Z\/\/:\.]*youtu(be.com\/watch\?v=|.be\/)([a-zA-Z0-9\-_]+)([a-zA-Z0-9\/\*\-\_\?\&\;\%\=\.]*)/i",
            "<iframe width=\"$w\" height=\"$h\" src=\"//www.youtube.com/embed/$2\" frameborder=\"0\" allowfullscreen></iframe>",
            $youtubelink
        );
    }
    
}
