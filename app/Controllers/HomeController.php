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
        $phone        = $settings['phone']            ?? env('PHONE_NUMBER', '+919926900522');
        $wa           = $settings['whatsapp_number']  ?? env('WHATSAPP_NUMBER', '919926900522');
        $waMsgTpl     = $settings['wa_message_general'] ?? 'Hello OM Trip and Travels, I would like to enquire. Page: {page_url}';
        $appUrl       = rtrim(env('APP_URL', ''), '/');
        $waMsg        = str_replace('{page_url}', $appUrl . '/', $waMsgTpl);
        $waUrl        = 'https://wa.me/' . $wa . '?text=' . rawurlencode($waMsg);

        $seo = $this->getPageSeo('home', [
            'pageTitle'       => 'OM Trip and Travels | Force Urbania, Tempo Traveller & Car Rental in Indore',
            'metaDescription' => 'Hire Force Urbania 16+1, Maharaja 1x1, 14+1, 17+1 & 25+1 Tempo Travellers, Innova Crysta and Fortuner in Indore. Daily cabs for Ujjain, Omkareshwar, Khatu Shyam Ji and Rajasthan tours.',
            'metaKeywords'    => 'Force Urbania 16+1 on rent Indore, Force Urbania Maharaja Indore, 14 seater Tempo Traveller Indore, 17+1 Tempo Traveller Indore, 25 seater Tempo Traveller Indore, Indore to Ujjain cab, Khatu Shyam Ji tour Indore, OM Trip and Travels',
            'ogImage'         => $appUrl . '/assets/images/og-default.jpg',
        ]);

        // Homepage FAQPage + Breadcrumb JSON-LD
        $faqEntities = [];
        foreach ($faqs as $f) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name'  => $f['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => strip_tags($f['answer']),
                ],
            ];
        }
        $schemaMarkup = json_encode([
            '@context' => 'https://schema.org',
            '@graph'   => [
                $this->buildBreadcrumbSchema([['name' => 'Home', 'url' => '/']], $appUrl),
                [
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faqEntities,
                ],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $this->render('home/index', array_merge($seo, compact(
            'banners', 'featured', 'vehicleImages', 'packages', 'testimonials',
            'blogs', 'faqs', 'categories', 'phone', 'wa',
            'waUrl', 'waMsgTpl', 'appUrl', 'settings', 'schemaMarkup'
        )));
    }
}

