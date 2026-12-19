<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Testimonial;
use App\Property;
use App\Service;
use App\Slider;
use App\Post;
use App\User;

class FrontpageController extends Controller
{

    public function index()
    {
        $sliders      = Slider::latest()->get();
        $properties   = Property::latest()->where('featured', 1)->with('rating')->withCount('comments')->take(6)->get();
        $services     = Service::orderBy('service_order')->get();
        $testimonials = Testimonial::latest()->get();
        $posts        = Post::latest()->where('status', 1)->take(6)->get();

        $allProperties = Property::latest()->get(['city', 'city_slug', 'image', 'price']);
        $cityShowcase = $allProperties->groupBy('city_slug')->map(function ($items) {
            $first = $items->first();
            return [
                'city'      => $first->city,
                'city_slug' => $first->city_slug,
                'image'     => $first->image,
                'count'     => $items->count(),
                'min_price' => $items->min('price'),
            ];
        })->values()->take(4);

        $stats = [
            'properties' => Property::count(),
            'cities'     => Property::distinct('city_slug')->count('city_slug'),
            'advisors'   => User::where('role_id', 2)->count(),
            'clients'    => Testimonial::count() * 48,
        ];

        return view('frontend.index', compact('sliders', 'properties', 'services', 'testimonials', 'posts', 'cityShowcase', 'stats'));
    }


    public function search(Request $request)
    {
        $city     = strtolower($request->city);
        $type     = $request->type;
        $purpose  = $request->purpose;
        $bedroom  = $request->bedroom;
        $bathroom = $request->bathroom;
        $minprice = $request->minprice;
        $maxprice = $request->maxprice;
        $minarea  = $request->minarea;
        $maxarea  = $request->maxarea;
        $featured = $request->featured;
        $sort     = $request->get('sort', 'newest');

        $query = Property::withCount('comments')
                        ->when($city, function ($query, $city) {
                            return $query->whereRaw('LOWER(city) LIKE ?', ['%' . $city . '%']);
                        })
                        ->when($type, function ($query, $type) {
                            return $query->where('type', '=', $type);
                        })
                        ->when($purpose, function ($query, $purpose) {
                            return $query->where('purpose', '=', $purpose);
                        })
                        ->when($bedroom, function ($query, $bedroom) {
                            return $query->where('bedroom', '=', $bedroom);
                        })
                        ->when($bathroom, function ($query, $bathroom) {
                            return $query->where('bathroom', '=', $bathroom);
                        })
                        ->when($minprice, function ($query, $minprice) {
                            return $query->where('price', '>=', $minprice);
                        })
                        ->when($maxprice, function ($query, $maxprice) {
                            return $query->where('price', '<=', $maxprice);
                        })
                        ->when($minarea, function ($query, $minarea) {
                            return $query->where('area', '>=', $minarea);
                        })
                        ->when($maxarea, function ($query, $maxarea) {
                            return $query->where('area', '<=', $maxarea);
                        })
                        ->when($featured, function ($query) {
                            return $query->where('featured', '=', 1);
                        });

        switch ($sort) {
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

        $properties = $query->paginate(10)->appends($request->query());

        return view('pages.search', compact('properties'));
    }

}
