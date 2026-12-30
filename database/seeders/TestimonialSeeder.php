<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\Tour;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed all 4 testimonial types (Client Feedback, Video Feedback, Travel Stories, Tripadvisor Review).
     */
    public function run(): void
    {
        $tourIdsBySlug = Tour::pluck('id', 'slug');
        $fallbackTourId = $tourIdsBySlug->first();

        $testimonials = [
            // Client Feedback
            [
                'type' => 'client_feedback',
                'title' => 'Everest Base Camp',
                'author_name' => 'Elena Rostova',
                'country' => 'Germany',
                'date_label' => 'October 2026',
                'quote' => 'Our Tibet Travel Permits arrived on schedule, and our guide Tenzin made every monastery in Lhasa come alive. Watching sunrise over Everest North Base Camp was unforgettable.',
                'rating' => 5,
            ],
            [
                'type' => 'client_feedback',
                'title' => 'Mount Kailash Kora',
                'author_name' => 'Arvind & Meera Nair',
                'country' => 'India',
                'date_label' => 'September 2026',
                'quote' => 'Completing the 3-day Mount Kailash kora at 5,630m felt safe and deeply spiritual thanks to the crew’s acclimatization schedule, warm meals, and constant oxygen checks.',
                'rating' => 5,
            ],
            [
                'type' => 'client_feedback',
                'title' => 'Lhasa – Shigatse Overland',
                'author_name' => 'Marcus Lindqvist',
                'country' => 'Sweden',
                'date_label' => 'August 2026',
                'quote' => 'Working directly with a Lhasa local operator made all the difference. Clean 4x4 vehicles, careful plateau drivers, and zero hidden costs or shopping stops.',
                'rating' => 5,
            ],
            [
                'type' => 'client_feedback',
                'title' => 'Namtso & Yamdrok',
                'author_name' => 'Claire Beaumont',
                'country' => 'France',
                'date_label' => 'October 2026',
                'quote' => 'Namtso Lake and Yamdrok Lake looked surreal. Thank you Tibet Trekking Tour for crafting a relaxed itinerary that gave us plenty of time to acclimatize.',
                'rating' => 5,
            ],
            [
                'type' => 'client_feedback',
                'title' => 'Photography Tour',
                'author_name' => 'Kenji Takahashi',
                'country' => 'Japan',
                'date_label' => 'July 2026',
                'quote' => 'Our guide knew the exact sunrise viewpoints above Yamdrok and quiet back-alleys in Barkhor. Every permit checkpoint went smoothly.',
                'rating' => 5,
            ],
            [
                'type' => 'client_feedback',
                'title' => 'Nyingchi & Lhasa',
                'author_name' => 'Sarah & David Jenkins',
                'country' => 'United Kingdom',
                'date_label' => 'May 2026',
                'quote' => 'Mild-altitude forest trails in Nyingchi followed by Lhasa monasteries was the perfect pace for our first visit to Tibet.',
                'rating' => 5,
            ],
            [
                'type' => 'client_feedback',
                'title' => 'Ganden to Samye Trek',
                'author_name' => 'Lukas & Nina Weber',
                'country' => 'Switzerland',
                'date_label' => 'June 2026',
                'quote' => 'Crossing alpine passes between Ganden and Samye with yak support and hot camp dinners was an experience we will cherish forever.',
                'rating' => 5,
            ],

            // Video Feedback
            [
                'type' => 'video_feedback',
                'title' => 'Sunrise Over Everest North Base Camp (5,200m)',
                'author_name' => 'Elena & Thomas',
                'country' => 'Germany',
                'date_label' => '8 Days Everest Base Camp',
                'duration' => '03:45',
                'image' => 'img/mteverest%20.webp',
                'quote' => 'Sharing how gradual acclimatisation in Lhasa and Shigatse made reaching Rongbuk Monastery comfortable and memorable.',
                'rating' => 5,
            ],
            [
                'type' => 'video_feedback',
                'title' => 'Walking the Sacred 3-Day Kailash Parikrama',
                'author_name' => 'Arvind Nair & Group',
                'country' => 'India',
                'date_label' => '12 Days Kailash Yatra',
                'duration' => '05:12',
                'image' => 'img/Tibetannomad%20.webp',
                'quote' => 'Highlights from Darchen, Drirapuk Monastery, and crossing Dolma La Pass with our local Tibetan trekking crew.',
                'rating' => 5,
            ],
            [
                'type' => 'video_feedback',
                'title' => 'Potala Palace, Barkhor & Yamdrok Turquoise Lake',
                'author_name' => 'Claire Beaumont',
                'country' => 'France',
                'date_label' => '6 Days Lhasa Culture',
                'duration' => '02:58',
                'image' => 'img/Potala.webp',
                'quote' => 'First-hand reflections on Tibetan hospitality, Sera Monastery debates, and walking beside Yamdrok Yumtso.',
                'rating' => 5,
            ],
            [
                'type' => 'video_feedback',
                'title' => 'Qinghai-Tibet Sky Train & Jokhang Morning',
                'author_name' => 'Kenji & Haruka Sato',
                'country' => 'Japan',
                'date_label' => '5 Days Sky Train & Lhasa',
                'duration' => '04:18',
                'image' => 'img/hero1.webp',
                'quote' => 'Filming snow-dusted Tanggula Pass from the soft-sleeper train before arriving in sunny Lhasa.',
                'rating' => 5,
            ],

            // Travel Stories
            [
                'type' => 'travel_story',
                'title' => 'Morning Pilgrims on Barkhor Street & Sera Monastery Debates',
                'author_name' => 'Liam O’Connor',
                'country' => 'Culture & Heritage',
                'read_time' => '5 min read',
                'image' => 'img/Potala.webp',
                'tour_id' => $tourIdsBySlug->get('lhasa-easy-hikes', $fallbackTourId),
                'quote' => 'Arriving in Lhasa at 3,650m, our guide encouraged us to slow down on day one. By morning two, walking beside local pilgrims spinning prayer wheels around Jokhang Temple felt timeless.',
                'rating' => 5,
            ],
            [
                'type' => 'travel_story',
                'title' => 'Crossing Dolma La Pass: 3 Days Around Mount Kailash',
                'author_name' => 'Meera Nair',
                'country' => 'Sacred Pilgrimage',
                'read_time' => '7 min read',
                'image' => 'img/Namtsolake.webp',
                'tour_id' => $tourIdsBySlug->get('mount-kailash-kora-pilgrimage-trek', $fallbackTourId),
                'quote' => 'Standing beneath prayer flags at 5,630m with our Tibetan guide checking our pulse oximeters every few hours gave our whole group confidence and peace of mind.',
                'rating' => 5,
            ],
            [
                'type' => 'travel_story',
                'title' => 'Green Valleys & Cypress Forests of Nyingchi',
                'author_name' => 'Hannah Lind',
                'country' => 'Forest & Lake Trails',
                'read_time' => '4 min read',
                'image' => 'img/Nyingchi.webp',
                'tour_id' => $tourIdsBySlug->get('nyingchi-forest-lake-trails', $fallbackTourId),
                'quote' => 'Starting at 3,100m around Basongcuo Lake and the Great Cypress Reserve let us enjoy gentle forest walks before heading higher toward Yamdrok and Gyantse.',
                'rating' => 5,
            ],
            [
                'type' => 'travel_story',
                'title' => 'From Ganden Ridge to Samye Monastery on Foot',
                'author_name' => 'Daniel Park',
                'country' => 'Trekking & Hiking',
                'read_time' => '6 min read',
                'image' => 'img/labrang-monastey.webp',
                'tour_id' => $tourIdsBySlug->get('ganden-to-samye-valley-trek', $fallbackTourId),
                'quote' => 'Crossing alpine meadows and yak pastures between two of Tibet’s oldest monasteries was the highlight of our autumn expedition.',
                'rating' => 5,
            ],
            [
                'type' => 'travel_story',
                'title' => 'Starlight & Silence at Rongbuk Monastery (5,000m)',
                'author_name' => 'Elena Rostova',
                'country' => 'Everest Base Camp',
                'read_time' => '5 min read',
                'image' => 'img/mteverest%20.webp',
                'tour_id' => $tourIdsBySlug->get('everest-base-camp-shigatse-loop', $fallbackTourId),
                'quote' => 'Stepping outside our guesthouse under crystal-clear Himalayan stars with Everest glowing in the moonlight was pure magic.',
                'rating' => 5,
            ],

            // Tripadvisor Reviews
            [
                'type' => 'tripadvisor',
                'title' => 'Seamless Tibet Permit Handling & Genuine Local Guides',
                'author_name' => 'Martin K.',
                'country' => 'Lhasa – Everest Base Camp (7 Days)',
                'date_label' => 'October 2026',
                'quote' => 'Everything was handled directly from Lhasa without middlemen. Our original paper permit was waiting on arrival and our guide Tenzin was deeply knowledgeable.',
                'rating' => 5,
            ],
            [
                'type' => 'tripadvisor',
                'title' => 'Best Acclimatisation Pacing for First-Time Tibet Visitors',
                'author_name' => 'Sophia L.',
                'country' => 'Lhasa & Yamdrok Lake Circuit (4 Days)',
                'date_label' => 'September 2026',
                'quote' => 'The team kept days 1 and 2 relaxed in Lhasa with plenty of hydration reminders and oxygen checks. By day 3 at Yamdrok Lake we felt great.',
                'rating' => 5,
            ],
            [
                'type' => 'tripadvisor',
                'title' => 'Unforgettable Mount Kailash Kora with Experienced Crew',
                'author_name' => 'Rajesh V.',
                'country' => 'Mount Kailash Pilgrimage (9 Days)',
                'date_label' => 'August 2026',
                'quote' => 'Our driver and guide were calm, attentive, and carried pulse oximeters and emergency oxygen throughout the Ngari circuit. Truly transparent pricing.',
                'rating' => 5,
            ],
            [
                'type' => 'tripadvisor',
                'title' => 'Quiet Monasteries & Authentic Nyingchi Forest Trails',
                'author_name' => 'Emma W.',
                'country' => 'Nyingchi Forest & Lake Trails (5 Days)',
                'date_label' => 'July 2026',
                'quote' => 'Loved escaping the crowds at Basongcuo Lake and Yarlung Valley. Zero shopping stops and warm local hospitality.',
                'rating' => 5,
            ],
            [
                'type' => 'tripadvisor',
                'title' => 'Smooth Kathmandu–Lhasa Overland Border Crossing',
                'author_name' => 'Oliver M.',
                'country' => 'Trans-Himalayan Overland (8 Days)',
                'date_label' => 'November 2026',
                'quote' => 'Both our Nepal and Tibetan crews coordinated the Gyirong border crossing effortlessly. Highly recommended for overland travelers.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $index => $row) {
            Testimonial::updateOrCreate(
                [
                    'type' => $row['type'],
                    'title' => $row['title'],
                    'author_name' => $row['author_name'],
                ],
                $row + [
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
