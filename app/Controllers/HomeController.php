<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\{Banner, Vehicle, TourPackage, Testimonial, BlogPost, Faq, Setting, VehicleCategory};

/**
 * HomeController — renders the homepage.
 */
class HomeController extends Controller
{
    public function index(array $params = []): void
    {
        $banners      = (new Banner())->getActive();
        $vehicleModel = new Vehicle();
        $featured     = $vehicleModel->getFeatured(12);
        $vehicleImages = $vehicleModel->getImagesForVehicleIds(array_column($featured, 'id'));
        $packages     = (new TourPackage())->getFeatured(4);
        $testimonials = (new Testimonial())->getFeatured(6);
        $blogs        = (new BlogPost())->getLatest(3);
        $faqs         = (new Faq())->getActive();
        $faqs         = array_slice($faqs, 0, 6);
        $categories   = (new VehicleCategory())->getWithVehicleCount();

        $settings     = (new Setting())->getAllFlat();
        $phone        = $settings['phone']            ?? env('PHONE_NUMBER', '+919826258844');
        $wa           = $settings['whatsapp_number']  ?? env('WHATSAPP_NUMBER', '919826258844');
        $waMsgTpl     = $settings['wa_message_general'] ?? 'Hello OM Trip and Travels, I would like to enquire. Page: {page_url}';
        $appUrl       = rtrim(env('APP_URL', ''), '/');
        $waMsg        = str_replace('{page_url}', $appUrl . '/', $waMsgTpl);
        $waUrl        = 'https://wa.me/' . $wa . '?text=' . rawurlencode($waMsg);

        $seo = $this->getPageSeo('home', [
            'pageTitle'       => 'OM Trip and Travels | Force Urbania, Maharaja Tempo Traveller & Cab Rental in Indore',
            'metaDescription' => 'Book Force Urbania 17-Seater, Maharaja Tempo Traveller, Innova Crysta & Toyota Fortuner on rent in Indore. Tour packages for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh, Jaipur & Rajasthan.',
            'metaKeywords'    => 'Force Urbania on rent Indore, Maharaja Tempo Traveller Indore, Tempo Traveller Indore, Indore to Ujjain taxi, Khatu Shyam Ji tour from Indore, Sanwaliya Seth darshan, Rajasthan tour package Indore, OM Trip and Travels',
            'ogImage'         => $appUrl . '/assets/images/og-default.jpg',
        ]);

        $this->render('home/index', array_merge($seo, compact(
            'banners', 'featured', 'vehicleImages', 'packages', 'testimonials',
            'blogs', 'faqs', 'categories', 'phone', 'wa',
            'waUrl', 'waMsgTpl', 'appUrl', 'settings'
        )));
    }
}

