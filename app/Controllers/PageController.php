<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\{Faq, GalleryItem, Testimonial, Vehicle, Setting};

/**
 * PageController — static and informative public pages.
 */
class PageController extends Controller
{
    public function about(array $params = []): void
    {
        $settings = (new Setting())->getAllFlat();
        $seo = $this->getPageSeo('about', [
            'pageTitle'       => 'About Us | Force Urbania & Tempo Traveller Rental in Indore | OM Trip and Travels',
            'metaDescription' => 'Meet OM Trip and Travels at Mahesh Gard Line, Indore (452006). We operate Force Urbania Maharaja, Force Urbania 16+1, 14+1, 17+1 and 25+1 Tempo Travellers, Innova Crysta and Fortuner with experienced drivers.',
        ]);
        $schemaMarkup = json_encode(array_merge(
            ['@context' => 'https://schema.org'],
            $this->buildBreadcrumbSchema([
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'About Us', 'url' => '/about'],
            ])
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $this->view('pages/about', array_merge($seo, compact('settings', 'schemaMarkup')));
    }

    public function contact(array $params = []): void
    {
        $settings = (new Setting())->getAllFlat();
        $vehicles = (new Vehicle())->getActiveVehicles();
        $seo = $this->getPageSeo('contact', [
            'pageTitle'       => 'Contact Us | Cab & Tempo Traveller Booking Indore | OM Trip and Travels',
            'metaDescription' => 'Call +91 99269 00522 / +91 98262 58844 or WhatsApp OM Trip and Travels at Mahesh Gard Line (PO: Army Head Quarter), Indore - 452006 for Force Urbania, Tempo Traveller and SUV bookings.',
        ]);
        $schemaMarkup = json_encode(array_merge(
            ['@context' => 'https://schema.org'],
            $this->buildBreadcrumbSchema([
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Contact Us', 'url' => '/contact'],
            ])
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $this->view('pages/contact', array_merge($seo, compact('settings', 'vehicles', 'schemaMarkup')));
    }

    public function gallery(array $params = []): void
    {
        $galleryModel = new GalleryItem();
        $category = $this->get('category', '');
        $page     = max(1, $this->getInt('page', 1));

        $result     = $galleryModel->getActive($category, $page, 24);
        $categories = $galleryModel->getCategories();
        $settings   = (new Setting())->getAllFlat();

        $seo = $this->getPageSeo('gallery', [
            'pageTitle'       => 'Fleet & Tour Photo Gallery | OM Trip and Travels Indore',
            'metaDescription' => 'Browse our photo gallery showing Force Urbania, Tempo Travellers, Toyota Fortuner, Innova Crysta, and memorable customer tours from Indore.',
        ]);

        $this->view('pages/gallery', array_merge($seo, [
            'items'          => $result['data'],
            'pagination'     => $result,
            'categories'     => $categories,
            'activeCategory' => $category,
            'settings'       => $settings,
        ]));
    }

    public function testimonials(array $params = []): void
    {
        $testModel = new Testimonial();
        $page      = max(1, $this->getInt('page', 1));
        $result    = $testModel->getActive($page, 12);
        $settings  = (new Setting())->getAllFlat();

        $seo = $this->getPageSeo('testimonials', [
            'pageTitle'       => 'Customer Reviews & Testimonials | OM Trip and Travels Indore',
            'metaDescription' => 'Read genuine reviews from travelers who rented Urbania, Tempo Travellers, and luxury cars from OM Trip and Travels for pilgrimages and family vacations.',
        ]);

        $this->view('pages/testimonials', array_merge($seo, [
            'testimonials'   => $result['data'],
            'pagination'     => $result,
            'settings'       => $settings,
        ]));
    }

    public function faq(array $params = []): void
    {
        $faqModel = new Faq();
        $groupedFaqs = $faqModel->getGrouped();
        $allFaqs     = $faqModel->getActive();
        $settings    = (new Setting())->getAllFlat();

        $seo = $this->getPageSeo('faq', [
            'pageTitle'       => 'Frequently Asked Questions | Booking & Fare Info | OM Trip and Travels Indore',
            'metaDescription' => 'Common questions answered on renting Force Urbania Maharaja, Force Urbania 16+1, 14+1, 17+1 and 25+1 Tempo Travellers, Innova Crysta or Fortuner from Indore, plus toll, parking and outstation permit details.',
        ]);

        // JSON-LD: FAQPage + BreadcrumbList
        $faqEntities = [];
        foreach ($allFaqs as $faq) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name'  => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => strip_tags($faq['answer']),
                ]
            ];
        }
        $schemaMarkup = json_encode([
            '@context' => 'https://schema.org',
            '@graph'   => [
                $this->buildBreadcrumbSchema([
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => 'FAQ', 'url' => '/faq'],
                ]),
                [
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faqEntities,
                ],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $this->view('pages/faq', array_merge($seo, compact('groupedFaqs', 'settings', 'schemaMarkup')));
    }

    public function booking(array $params = []): void
    {
        $vehicles = (new Vehicle())->getActiveVehicles();
        $settings = (new Setting())->getAllFlat();
        $selectedVehicleId = $this->getInt('vehicle_id', 0);
        $selectedPackageId = $this->getInt('package_id', 0);

        $seo = $this->getPageSeo('booking', [
            'pageTitle'       => 'Book Urbania, Tempo Traveller & SUV in Indore | OM Trip and Travels',
            'metaDescription' => 'Send your trip dates, route and group size to get a direct quote for Force Urbania, Tempo Traveller, Innova Crysta or Fortuner from Indore. Call +91 99269 00522.',
        ]);
        $schemaMarkup = json_encode(array_merge(
            ['@context' => 'https://schema.org'],
            $this->buildBreadcrumbSchema([
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Booking Request', 'url' => '/booking'],
            ])
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $this->view('pages/booking', array_merge($seo, compact(
            'vehicles', 'settings', 'selectedVehicleId', 'selectedPackageId', 'schemaMarkup'
        )));
    }

    public function airportTransfers(array $params = []): void
    {
        $vehicles = (new Vehicle())->getActiveVehicles();
        $settings = (new Setting())->getAllFlat();

        $seo = $this->getPageSeo('airport-transfers', [
            'pageTitle'       => 'Indore Airport Taxi & Group Transfers | Devi Ahilyabai Holkar Airport (IDR)',
            'metaDescription' => 'Book on-time pickup and drop taxis at Devi Ahilyabai Holkar Airport (IDR), Indore. Clean Innova Crysta, Fortuner, Force Urbania and Tempo Travellers for city and Ujjain transfers.',
        ]);
        $schemaMarkup = json_encode(array_merge(
            ['@context' => 'https://schema.org'],
            $this->buildBreadcrumbSchema([
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Airport Transfers', 'url' => '/airport-transfers'],
            ])
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $this->view('pages/airport-transfers', array_merge($seo, compact('vehicles', 'settings', 'schemaMarkup')));
    }

    public function privacy(array $params = []): void
    {
        $settings = (new Setting())->getAllFlat();
        $seo = $this->getPageSeo('privacy', [
            'pageTitle'       => 'Privacy Policy | OM Trip and Travels',
            'metaDescription' => 'Privacy Policy of OM Trip and Travels. Read how we protect your personal information and enquiry data.',
        ]);

        $this->view('pages/privacy', array_merge($seo, compact('settings')));
    }

    public function terms(array $params = []): void
    {
        $settings = (new Setting())->getAllFlat();
        $seo = $this->getPageSeo('terms', [
            'pageTitle'       => 'Terms and Conditions | OM Trip and Travels',
            'metaDescription' => 'Terms and conditions for vehicle rentals, driver duties, toll/parking policies, and booking terms with OM Trip and Travels, Indore.',
        ]);

        $this->view('pages/terms', array_merge($seo, compact('settings')));
    }
}

