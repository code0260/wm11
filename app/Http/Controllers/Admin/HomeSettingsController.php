<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
use App\Models\LoginSetting;
use App\Models\Product;
use App\Traits\HasTranslatableColumns;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeSettingsController extends Controller
{
    use HasTranslatableColumns;

    /**
     * Display home settings index page
     */
    public function index($locale)
    {
        return view('admin.home-settings.index');
    }

    // =================================================================
    // HERO SECTION
    // =================================================================
    public function hero($locale)
    {
        // Get the hero setting - always get the first (and should be only) record
        $hero = HomeHeroSetting::first();

        return view('admin.home-settings.hero', compact('hero'));
    }

    public function heroUpdate(Request $request, $locale)
    {
        $request->validate([
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'slogan_en' => 'nullable|string|max:255',
            'slogan_ar' => 'nullable|string|max:255',
            'sub_slogan_en' => 'nullable|string|max:255',
            'sub_slogan_ar' => 'nullable|string|max:255',
            'button_text_en' => 'nullable|string|max:255',
            'button_text_ar' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
        ]);

        // Get existing hero or create new one
        $hero = HomeHeroSetting::first();
        if (! $hero) {
            $hero = new HomeHeroSetting;
        }

        // Handle image upload
        if ($request->hasFile('background_image')) {
            // Delete old image if exists
            if ($hero->background_image && Storage::disk('public')->exists($hero->background_image)) {
                Storage::disk('public')->delete($hero->background_image);
            }

            // Store the new image
            $path = $request->file('background_image')->store('home-settings', 'public');
            $hero->background_image = $path;

            // Verify the file was saved
            if (! Storage::disk('public')->exists($path)) {
                return redirect()->route('admin.home-settings.hero', ['locale' => $locale])
                    ->with('error', 'Failed to save image. Please try again.');
            }
        }

        // Update all fields - use null if empty string to allow clearing
        $hero->slogan_en = $request->filled('slogan_en') ? $request->input('slogan_en') : null;
        $hero->slogan_ar = $request->filled('slogan_ar') ? $request->input('slogan_ar') : null;
        $hero->sub_slogan_en = $request->filled('sub_slogan_en') ? $request->input('sub_slogan_en') : null;
        $hero->sub_slogan_ar = $request->filled('sub_slogan_ar') ? $request->input('sub_slogan_ar') : null;
        $hero->button_text_en = $request->filled('button_text_en') ? $request->input('button_text_en') : null;
        $hero->button_text_ar = $request->filled('button_text_ar') ? $request->input('button_text_ar') : null;
        $hero->button_link = $request->filled('button_link') ? $request->input('button_link') : '#why-choose-us';

        // Save the model
        $saved = $hero->save();

        // Verify the save was successful
        if (! $saved) {
            return redirect()->route('admin.home-settings.hero', ['locale' => $locale])
                ->with('error', 'Failed to save hero settings. Please try again.');
        }

        // Refresh the model to ensure we have the latest data
        $hero->refresh();

        // Clear all caches to ensure fresh data
        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.home-settings.hero', ['locale' => $locale])
            ->with('status', 'Hero settings updated successfully! The changes will appear on the homepage immediately.');
    }

    /**
     * Reset hero settings to defaults (delete custom record and image)
     */
    public function heroReset($locale)
    {
        $hero = HomeHeroSetting::first();

        if ($hero) {
            // delete stored image if exists
            if ($hero->background_image && Storage::disk('public')->exists($hero->background_image)) {
                Storage::disk('public')->delete($hero->background_image);
            }
            $hero->delete();
        }

        // clear caches so homepage uses defaults immediately
        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.home-settings.hero', ['locale' => $locale])
            ->with('status', 'Hero settings reset to defaults. The homepage will now use the default content and image.');
    }

    // =================================================================
    // WHY CHOOSE US
    // =================================================================
    public function whyChooseUs($locale)
    {
        $items = HomeWhyChooseItem::orderBy('display_order')->get();

        return view('admin.home-settings.why-choose-us', compact('items'));
    }

    public function whyChooseUsStore(Request $request, $locale)
    {
        $request->validate([
            'icon' => 'required|string|max:100',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        HomeWhyChooseItem::create($request->all());

        return redirect()->route('admin.home-settings.why-choose-us', ['locale' => $locale])
            ->with('status', 'Item added successfully!');
    }

    public function whyChooseUsUpdate(Request $request, $locale, $id)
    {
        $item = HomeWhyChooseItem::findOrFail($id);

        $request->validate([
            'icon' => 'required|string|max:100',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $item->update($request->all());

        return redirect()->route('admin.home-settings.why-choose-us', ['locale' => $locale])
            ->with('status', 'Item updated successfully!');
    }

    public function whyChooseUsEdit($locale, $id)
    {
        $item = HomeWhyChooseItem::findOrFail($id);

        return response()->json($item);
    }

    public function whyChooseUsDestroy($locale, $id)
    {
        $item = HomeWhyChooseItem::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.home-settings.why-choose-us', ['locale' => $locale])
            ->with('status', 'Item deleted successfully!');
    }

    public function whyChooseUsReset($locale)
    {
        $items = HomeWhyChooseItem::all();
        foreach ($items as $item) {
            if ($item->icon) {
                // Icons are FontAwesome classes, no file to delete
            }
            $item->delete();
        }

        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');

        return redirect()->route('admin.home-settings.why-choose-us', ['locale' => $locale])
            ->with('status', 'All items deleted. The homepage will now use default content.');
    }

    // =================================================================
    // SERVICES
    // =================================================================
    public function services($locale)
    {
        $items = HomeServiceItem::orderBy('display_order')->get();

        return view('admin.home-settings.services', compact('items'));
    }

    public function servicesStore(Request $request, $locale)
    {
        $request->validate([
            'icon' => 'required|string|max:100',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'slug' => 'required|string|max:255|unique:home_service_items,slug',
            'link' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        HomeServiceItem::create($request->all());

        return redirect()->route('admin.home-settings.services', ['locale' => $locale])
            ->with('status', 'Service added successfully!');
    }

    public function servicesUpdate(Request $request, $locale, $id)
    {
        $item = HomeServiceItem::findOrFail($id);

        $request->validate([
            'icon' => 'required|string|max:100',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'slug' => 'required|string|max:255|unique:home_service_items,slug,'.$id,
            'link' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $item->update($request->all());

        return redirect()->route('admin.home-settings.services', ['locale' => $locale])
            ->with('status', 'Service updated successfully!');
    }

    public function servicesEdit($locale, $id)
    {
        $item = HomeServiceItem::findOrFail($id);

        return response()->json($item);
    }

    public function servicesDestroy($locale, $id)
    {
        $item = HomeServiceItem::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.home-settings.services', ['locale' => $locale])
            ->with('status', 'Service deleted successfully!');
    }

    public function servicesReset($locale)
    {
        $items = HomeServiceItem::all();
        foreach ($items as $item) {
            if ($item->icon) {
                // Icons are FontAwesome classes, no file to delete
            }
            $item->delete();
        }

        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');

        return redirect()->route('admin.home-settings.services', ['locale' => $locale])
            ->with('status', 'All services deleted. The homepage will now use default content.');
    }

    // =================================================================
    // TESTIMONIALS
    // =================================================================
    public function testimonials($locale)
    {
        $items = HomeTestimonial::orderBy('display_order')->get();

        return view('admin.home-settings.testimonials', compact('items'));
    }

    public function testimonialsStore(Request $request, $locale)
    {
        $request->validate([
            'logo_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'quote_en' => 'required|string',
            'quote_ar' => 'required|string',
            'author_name_en' => 'required|string|max:255',
            'author_name_ar' => 'required|string|max:255',
            'author_title_en' => 'required|string|max:255',
            'author_title_ar' => 'required|string|max:255',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo_image')) {
            $path = $request->file('logo_image')->store('home-settings/testimonials', 'public');
            $data['logo_image'] = $path;
        }

        HomeTestimonial::create($data);

        return redirect()->route('admin.home-settings.testimonials', ['locale' => $locale])
            ->with('status', 'Testimonial added successfully!');
    }

    public function testimonialsUpdate(Request $request, $locale, $id)
    {
        $item = HomeTestimonial::findOrFail($id);

        $request->validate([
            'logo_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'quote_en' => 'required|string',
            'quote_ar' => 'required|string',
            'author_name_en' => 'required|string|max:255',
            'author_name_ar' => 'required|string|max:255',
            'author_title_en' => 'required|string|max:255',
            'author_title_ar' => 'required|string|max:255',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo_image')) {
            // Delete old image
            if ($item->logo_image) {
                Storage::disk('public')->delete($item->logo_image);
            }

            $path = $request->file('logo_image')->store('home-settings/testimonials', 'public');
            $data['logo_image'] = $path;
        } else {
            unset($data['logo_image']);
        }

        $item->update($data);

        return redirect()->route('admin.home-settings.testimonials', ['locale' => $locale])
            ->with('status', 'Testimonial updated successfully!');
    }

    public function testimonialsEdit($locale, $id)
    {
        $item = HomeTestimonial::findOrFail($id);

        return response()->json($item);
    }

    public function testimonialsDestroy($locale, $id)
    {
        $item = HomeTestimonial::findOrFail($id);

        if ($item->logo_image) {
            Storage::disk('public')->delete($item->logo_image);
        }

        $item->delete();

        return redirect()->route('admin.home-settings.testimonials', ['locale' => $locale])
            ->with('status', 'Testimonial deleted successfully!');
    }

    public function testimonialsReset($locale)
    {
        $items = HomeTestimonial::all();
        foreach ($items as $item) {
            if ($item->logo_image && Storage::disk('public')->exists($item->logo_image)) {
                Storage::disk('public')->delete($item->logo_image);
            }
            $item->delete();
        }

        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');

        return redirect()->route('admin.home-settings.testimonials', ['locale' => $locale])
            ->with('status', 'All testimonials deleted. The homepage will now use default content.');
    }

    // =================================================================
    // NEWS
    // =================================================================
    public function news($locale)
    {
        $items = HomeNewsItem::orderBy('display_order')->get();

        return view('admin.home-settings.news', compact('items'));
    }

    public function newsStore(Request $request, $locale)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'category_en' => 'required|string|max:255',
            'category_ar' => 'required|string|max:255',
            'date' => 'required|date',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'excerpt_en' => 'required|string',
            'excerpt_ar' => 'required|string',
            'link' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('home-settings/news', 'public');
            $data['image'] = $path;
        }

        HomeNewsItem::create($data);

        return redirect()->route('admin.home-settings.news', ['locale' => $locale])
            ->with('status', 'News item added successfully!');
    }

    public function newsUpdate(Request $request, $locale, $id)
    {
        $item = HomeNewsItem::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'category_en' => 'required|string|max:255',
            'category_ar' => 'required|string|max:255',
            'date' => 'required|date',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'excerpt_en' => 'required|string',
            'excerpt_ar' => 'required|string',
            'link' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }

            $path = $request->file('image')->store('home-settings/news', 'public');
            $data['image'] = $path;
        } else {
            unset($data['image']);
        }

        $item->update($data);

        return redirect()->route('admin.home-settings.news', ['locale' => $locale])
            ->with('status', 'News item updated successfully!');
    }

    public function newsEdit($locale, $id)
    {
        $item = HomeNewsItem::findOrFail($id);

        return response()->json($item);
    }

    public function newsDestroy($locale, $id)
    {
        $item = HomeNewsItem::findOrFail($id);

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('admin.home-settings.news', ['locale' => $locale])
            ->with('status', 'News item deleted successfully!');
    }

    public function newsReset($locale)
    {
        $items = HomeNewsItem::all();
        foreach ($items as $item) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $item->delete();
        }

        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');

        return redirect()->route('admin.home-settings.news', ['locale' => $locale])
            ->with('status', 'All news items deleted. The homepage will now use default content.');
    }

    // =================================================================
    // LOCATION
    // =================================================================
    public function location($locale)
    {
        $location = HomeLocationSetting::first();

        return view('admin.home-settings.location', compact('location'));
    }

    public function locationUpdate(Request $request, $locale)
    {
        $request->validate([
            'address_en' => 'required|string',
            'address_ar' => 'required|string',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'map_latitude' => 'nullable|numeric',
            'map_longitude' => 'nullable|numeric',
            'google_maps_link' => 'nullable|string',
        ]);

        $location = HomeLocationSetting::firstOrNew();
        $location->fill($request->all());
        $location->save();

        return redirect()->route('admin.home-settings.location', ['locale' => $locale])
            ->with('status', 'Location settings updated successfully!');
    }

    public function locationReset($locale)
    {
        $location = HomeLocationSetting::first();

        if ($location) {
            $location->delete();
        }

        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.home-settings.location', ['locale' => $locale])
            ->with('status', 'Location settings reset to defaults. The homepage will now use the default location information.');
    }

    // =================================================================
    // STATS
    // =================================================================
    public function stats($locale)
    {
        $items = HomeStatsItem::orderBy('display_order')->get();

        return view('admin.home-settings.stats', compact('items'));
    }

    public function statsStore(Request $request, $locale)
    {
        $request->validate([
            'value' => 'required|integer',
            'suffix' => 'nullable|string|max:10',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        HomeStatsItem::create($request->all());

        return redirect()->route('admin.home-settings.stats', ['locale' => $locale])
            ->with('status', 'Stat item added successfully!');
    }

    public function statsUpdate(Request $request, $locale, $id)
    {
        $item = HomeStatsItem::findOrFail($id);

        $request->validate([
            'value' => 'required|integer',
            'suffix' => 'nullable|string|max:10',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $item->update($request->all());

        return redirect()->route('admin.home-settings.stats', ['locale' => $locale])
            ->with('status', 'Stat item updated successfully!');
    }

    public function statsEdit($locale, $id)
    {
        $item = HomeStatsItem::findOrFail($id);

        return response()->json($item);
    }

    public function statsDestroy($locale, $id)
    {
        $item = HomeStatsItem::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.home-settings.stats', ['locale' => $locale])
            ->with('status', 'Stat item deleted successfully!');
    }

    public function statsReset($locale)
    {
        $items = HomeStatsItem::all();
        foreach ($items as $item) {
            $item->delete();
        }

        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');

        return redirect()->route('admin.home-settings.stats', ['locale' => $locale])
            ->with('status', 'All stats deleted. The homepage will now use default content.');
    }

    // =================================================================
    // CTA
    // =================================================================
    public function cta($locale)
    {
        $cta = HomeCtaSetting::first();

        return view('admin.home-settings.cta', compact('cta'));
    }

    public function ctaUpdate(Request $request, $locale)
    {
        $request->validate([
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'subtitle_en' => 'required|string',
            'subtitle_ar' => 'required|string',
            'button_text_en' => 'required|string|max:255',
            'button_text_ar' => 'required|string|max:255',
            'button_link' => 'required|string|max:255',
        ]);

        $cta = HomeCtaSetting::firstOrNew();

        if ($request->hasFile('background_image')) {
            // Delete old image if exists
            if ($cta->background_image) {
                Storage::disk('public')->delete($cta->background_image);
            }

            $path = $request->file('background_image')->store('home-settings', 'public');
            $cta->background_image = $path;
        }

        $cta->fill($request->except('background_image'));
        $cta->save();

        return redirect()->route('admin.home-settings.cta', ['locale' => $locale])
            ->with('status', 'CTA settings updated successfully!');
    }

    public function ctaReset($locale)
    {
        $cta = HomeCtaSetting::first();

        if ($cta) {
            // Delete stored image if exists
            if ($cta->background_image && Storage::disk('public')->exists($cta->background_image)) {
                Storage::disk('public')->delete($cta->background_image);
            }
            $cta->delete();
        }

        // Clear caches so homepage uses defaults immediately
        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.home-settings.cta', ['locale' => $locale])
            ->with('status', 'CTA settings reset to defaults. The homepage will now use the default CTA content and image.');
    }

    // =================================================================
    // LOGIN PAGE SETTINGS
    // =================================================================
    public function login($locale)
    {
        $login = LoginSetting::first();

        return view('admin.login-settings.index', compact('login'));
    }

    public function loginUpdate(Request $request, $locale)
    {
        $request->validate([
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        // Get existing login setting or create new one
        $login = LoginSetting::first();
        if (! $login) {
            $login = new LoginSetting;
        }

        // Handle image upload
        if ($request->hasFile('background_image')) {
            // Delete old image if exists
            if ($login->background_image && Storage::disk('public')->exists($login->background_image)) {
                Storage::disk('public')->delete($login->background_image);
            }

            // Store the new image
            $path = $request->file('background_image')->store('login-settings', 'public');
            $login->background_image = $path;

            // Verify the file was saved
            if (! Storage::disk('public')->exists($path)) {
                return redirect()->route('admin.login-settings.index', ['locale' => $locale])
                    ->with('error', 'Failed to save image. Please try again.');
            }
        }

        // Save the model
        $saved = $login->save();

        // Verify the save was successful
        if (! $saved) {
            return redirect()->route('admin.login-settings.index', ['locale' => $locale])
                ->with('error', 'Failed to save login settings. Please try again.');
        }

        // Refresh the model to ensure we have the latest data
        $login->refresh();

        // Clear all caches to ensure fresh data
        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.login-settings.index', ['locale' => $locale])
            ->with('status', 'Login page settings updated successfully! The changes will appear on the login page immediately.');
    }

    /**
     * Reset login settings to defaults (delete custom record and image)
     */
    public function loginReset($locale)
    {
        $login = LoginSetting::first();

        if ($login) {
            // delete stored image if exists
            if ($login->background_image && Storage::disk('public')->exists($login->background_image)) {
                Storage::disk('public')->delete($login->background_image);
            }
            $login->delete();
        }

        // clear caches so login page uses defaults immediately
        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.login-settings.index', ['locale' => $locale])
            ->with('status', 'Login page settings reset to defaults. The login page will now use the default background image.');
    }

    // =================================================================
    // CATEGORIES FOR HOMEPAGE
    // =================================================================
    public function categories($locale)
    {
        $nameColumn = $this->getTranslatableColumn('categories', $locale);
        $categories = Category::orderBy($nameColumn)->get();

        return view('admin.home-settings.categories', compact('categories'));
    }

    public function categoriesUpdate(Request $request, $locale)
    {
        $request->validate([
            'featured_categories' => 'nullable|array',
            'featured_categories.*' => 'exists:categories,id',
            'display_orders' => 'nullable|array',
            'display_orders.*' => 'nullable|integer|min:1',
        ]);

        // Reset all categories
        Category::query()->update([
            'is_featured_home' => false,
            'home_display_order' => null,
        ]);

        // Set featured categories
        if ($request->has('featured_categories') && is_array($request->featured_categories)) {
            foreach ($request->featured_categories as $index => $categoryId) {
                Category::where('id', $categoryId)->update([
                    'is_featured_home' => true,
                    'home_display_order' => $request->display_orders[$categoryId] ?? ($index + 1),
                ]);
            }
        }

        // Clear caches
        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.home-settings.categories', ['locale' => $locale])
            ->with('status', 'Homepage categories updated successfully!');
    }

    // =================================================================
    // BRANDS FOR HOMEPAGE
    // =================================================================
    public function brands($locale)
    {
        $nameColumn = $this->getTranslatableColumn('brands', $locale);
        $brands = Brand::orderBy($nameColumn)->get();

        return view('admin.home-settings.brands', compact('brands'));
    }

    public function brandsUpdate(Request $request, $locale)
    {
        $request->validate([
            'featured_brands' => 'nullable|array',
            'featured_brands.*' => 'exists:brands,id',
            'display_orders' => 'nullable|array',
            'display_orders.*' => 'nullable|integer|min:1',
        ]);

        // Reset all brands
        Brand::query()->update([
            'is_featured_home' => false,
            'home_display_order' => null,
        ]);

        // Set featured brands
        if ($request->has('featured_brands')) {
            foreach ($request->featured_brands as $index => $brandId) {
                Brand::where('id', $brandId)->update([
                    'is_featured_home' => true,
                    'home_display_order' => $request->display_orders[$brandId] ?? ($index + 1),
                ]);
            }
        }

        // Clear caches
        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.home-settings.brands', ['locale' => $locale])
            ->with('status', 'Homepage brands updated successfully!');
    }

    // =================================================================
    // PRODUCTS FOR HOMEPAGE
    // =================================================================
    public function products($locale)
    {
        $nameColumn = $this->getTranslatableColumn('products', $locale);
        $products = Product::where('status', 'published')
            ->orderBy($nameColumn)
            ->get();

        return view('admin.home-settings.products', compact('products'));
    }

    public function productsUpdate(Request $request, $locale)
    {
        $request->validate([
            'featured_products' => 'nullable|array',
            'featured_products.*' => 'exists:products,id',
        ]);

        // Reset all products
        Product::query()->update([
            'is_featured' => false,
        ]);

        // Set featured products
        if ($request->has('featured_products')) {
            Product::whereIn('id', $request->featured_products)->update([
                'is_featured' => true,
            ]);
        }

        // Clear caches
        \Illuminate\Support\Facades\Cache::flush();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        return redirect()->route('admin.home-settings.products', ['locale' => $locale])
            ->with('status', 'Homepage products updated successfully!');
    }
}
