<?php

namespace App\Http\Controllers;

use App\Constants\CacheKeys;
use App\Constants\Config;
use App\Constants\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HomeCtaSetting;
use App\Models\HomeHeroSetting;
use App\Models\HomeLocationSetting;
use App\Models\HomeNewsItem;
use App\Models\HomeServiceItem;
use App\Models\HomeStatsItem;
use App\Models\HomeTestimonial;
use App\Models\HomeWhyChooseItem;
use App\Models\Product;
use App\Services\ContactService;
use App\Services\SlideService;
use App\Traits\HasTranslatableColumns;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    use HasTranslatableColumns;

    public function __construct(
        private SlideService $slideService,
        private ContactService $contactService
    ) {
        parent::__construct();
    }

    public function index()
    {
        // Cache featured products for better performance - only selected products
        $cacheKey = CacheKeys::HOME_FEATURED_PRODUCTS;
        $homeProducts = Cache::remember(
            $cacheKey,
            CacheKeys::TTL_MEDIUM,
            fn () => $this->loadHomeFeaturedProducts()
        );

        // Log visits immediately when opening the page
        // Only log unique visits per session (once per hour)
        $sessionKey = 'last_visit_logged';
        if (! session()->has($sessionKey) || session($sessionKey) < now()->subHour()) {
            DB::table('website_visits')->insert([
                'visited_at' => now(),
            ]);
            session([$sessionKey => now()]);
        }

        // Cache active slides - get all active slides for better UX
        $slides = Cache::remember(
            CacheKeys::SLIDES_ACTIVE,
            CacheKeys::TTL_SHORT,
            function () {
                return $this->slideService->getActive(); // Get all active slides, no limit
            }
        );

        $locale = app()->getLocale();

        // Safely determine the name column - use fallback if columns don't exist yet
        $nameColumn = $this->getTranslatableColumn('categories', $locale);

        // Cache featured categories for homepage (all selected)
        $categories = Cache::remember(
            CacheKeys::categoriesLocale($locale),
            CacheKeys::TTL_SHORT,
            function () use ($nameColumn) {
                return Category::where('is_featured_home', true)
                    ->orderBy('home_display_order')
                    ->orderBy($nameColumn)
                    ->get();
            }
        );

        // Cache featured brands for homepage
        $brandNameColumn = $this->getTranslatableColumn('brands', $locale);
        $brands = Cache::remember(
            CacheKeys::brandsLocale($locale),
            CacheKeys::TTL_SHORT,
            function () use ($brandNameColumn) {
                return Brand::where('is_featured_home', true)
                    ->orderBy('home_display_order')
                    ->orderBy($brandNameColumn, 'ASC')
                    ->get();
            }
        );

        // Load Home Settings with Fallback (without cache to ensure fresh data)
        // Get the most recently updated record to ensure we have the latest image
        $heroSetting = HomeHeroSetting::orderBy('updated_at', 'desc')->first();
        $whyChooseItems = HomeWhyChooseItem::where('is_active', true)
            ->orderBy('display_order')
            ->get();
        $serviceItems = HomeServiceItem::where('is_active', true)
            ->orderBy('display_order')
            ->get();
        $testimonials = HomeTestimonial::where('is_active', true)
            ->orderBy('display_order')
            ->take(3)
            ->get();
        $newsItems = HomeNewsItem::where('is_active', true)
            ->orderBy('display_order')
            ->take(3)
            ->get();
        $locationSetting = HomeLocationSetting::first();
        $statsItems = HomeStatsItem::where('is_active', true)
            ->orderBy('display_order')
            ->get();
        $ctaSetting = HomeCtaSetting::first();

        return view('index', compact(
            'slides',
            'categories',
            'homeProducts',
            'brands',
            'heroSetting',
            'whyChooseItems',
            'serviceItems',
            'testimonials',
            'newsItems',
            'locationSetting',
            'statsItems',
            'ctaSetting'
        ));
    }

    /**
     * Retrieve featured products for the home page - only selected products
     */
    private function loadHomeFeaturedProducts(): Collection
    {
        return Product::with(['category', 'brand', 'specifications'])
            ->where('status', ProductStatus::PUBLISHED)
            ->where('is_featured', true)
            ->whereNotNull('main_image')
            ->latest()
            ->get();
    }

    public function about()
    {
        // Load Statistics Items to ensure consistency across all pages
        $statsItems = HomeStatsItem::where('is_active', true)
            ->orderBy('display_order')
            ->get();

        // Load Location Settings to ensure consistency across all pages
        $locationSetting = HomeLocationSetting::first();

        // Load CTA Settings to keep CTA consistent across pages
        $ctaSetting = HomeCtaSetting::first();

        return view('about', compact('statsItems', 'locationSetting', 'ctaSetting'));
    }

    public function contact()
    {
        // Load Location Settings to ensure consistency across all pages
        $locationSetting = HomeLocationSetting::first();

        return view('contact', compact('locationSetting'));
    }

    public function contact_store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'comment' => 'required',
        ]);

        $this->contactService->create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'comment' => $request->comment,
        ]);

        return redirect()->route('home.contact')
            ->with('success', 'Your message has been sent successfully');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $locale = app()->getLocale();
        $nameColumn = $this->getTranslatableColumn('products', $locale);
        $results = Product::where($nameColumn, 'LIKE', "%{$query}%")
            ->take(Config::SEARCH_RESULTS_LIMIT)
            ->get();

        return response()->json($results);
    }
}
