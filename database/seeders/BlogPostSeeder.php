<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->posts() as $post) {
            $image = 'blogs/'.$post['image'];
            Storage::disk('public')->put($image, file_get_contents(public_path('frontend/images/blog/'.$post['image'])));

            BlogPost::firstOrCreate(
                ['slug' => $post['slug']],
                ['image' => $image, 'is_active' => true] + $post,
            );
        }
    }

    /**
     * @return list<array{slug: string, title: string, image: string, summary: string, body: string}>
     */
    private function posts(): array
    {
        return [
            [
                'slug' => 'how-to-find-your-eu-shoe-size-at-home',
                'title' => 'How to Find Your EU Shoe Size at Home',
                'image' => 'size-guide.jpg',
                'summary' => 'A sheet of paper, a pencil and five minutes: measure your feet properly before you order your next pair.',
                'body' => <<<'HTML'
<p>Most shoe discomfort starts with the wrong size. You can measure yours at home with a sheet of paper, a pencil and a ruler.</p>
<h2>Measure in four steps</h2>
<ol>
<li>Place the paper on a hard floor, against a wall.</li>
<li>Stand on it with your heel touching the wall and your weight on both feet.</li>
<li>Mark the tip of your longest toe, holding the pencil upright.</li>
<li>Measure from the paper's wall edge to the mark. Repeat for the other foot and keep the longer number.</li>
</ol>
<h2>Tips for a better fit</h2>
<ul>
<li>Measure in the evening, when feet are at their largest.</li>
<li>Between two sizes? Go up for pointed toes.</li>
<li>Compare your number with the size chart on the product page, because lasts differ from style to style.</li>
</ul>
<blockquote>A good pair should hold your heel without squeezing your toes.</blockquote>
<p>Our styles come in EU 36 to 41, with easy size exchange if the first pair is not quite right.</p>
HTML,
            ],
            [
                'slug' => 'five-easy-ways-to-style-slingback-heels',
                'title' => 'Five Easy Ways to Style Slingback Heels',
                'image' => 'slingback-styling.jpg',
                'summary' => 'From office mornings to wedding evenings, one pair of slingbacks can do much more than you think.',
                'body' => <<<'HTML'
<p>Slingbacks sit between a closed pump and a sandal: polished enough for work, light enough for warm weather.</p>
<h2>1. With tailored trousers</h2>
<p>A cropped, straight trouser shows the ankle strap and lengthens the leg.</p>
<h2>2. With a saree</h2>
<p>A low, shaped heel gives lift without making pleats hard to manage. Deep burgundy works with both jewel tones and neutrals.</p>
<h2>3. With a salwar kameez</h2>
<p>Pick a nude or tonal pair so the embroidery stays the focus.</p>
<h2>4. With denim</h2>
<p>Straight jeans, a crisp white shirt and a glossy slingback make an easy weekend look.</p>
<h2>5. With a midi dress</h2>
<p>The open heel keeps a longer hemline from feeling heavy.</p>
<blockquote>When the outfit is simple, let the shoe carry the colour.</blockquote>
HTML,
            ],
            [
                'slug' => 'how-to-care-for-patent-shoes-in-monsoon',
                'title' => 'How to Care for Patent Shoes in Monsoon',
                'image' => 'patent-care.jpg',
                'summary' => 'Rain, humidity and mud are hard on a glossy finish. A few small habits keep your pair looking new.',
                'body' => <<<'HTML'
<p>Patent surfaces shed water well, but the stitching, lining and sole edges still need care.</p>
<h2>After wearing</h2>
<ul>
<li>Wipe with a soft, slightly damp cloth, then dry with a second one.</li>
<li>Let wet shoes dry in the shade. Direct sun and heaters can crack the finish.</li>
<li>Stuff the toes with plain paper to soak up moisture and hold the shape.</li>
</ul>
<h2>When storing</h2>
<ul>
<li>Keep each pair apart, since glossy surfaces can transfer colour when pressed together.</li>
<li>Use a cloth bag or a box with some air, not a sealed plastic bag.</li>
<li>Add a silica sachet during humid months.</li>
</ul>
<blockquote>Two minutes of wiping today saves a pair next season.</blockquote>
HTML,
            ],
            [
                'slug' => 'choosing-festive-heels-you-can-wear-all-night',
                'title' => 'Choosing Festive Heels You Can Wear All Night',
                'image' => 'festive-heels.jpg',
                'summary' => 'Holud, wedding or Eid dinner: what to check so your feet last as long as the celebration.',
                'body' => <<<'HTML'
<p>Festive evenings are long. The right heel looks elegant in the first photo and still feels fine at the last one.</p>
<h2>Check the heel height</h2>
<p>A low to mid heel is the easiest to stand and dance in. A wider base adds balance on grass and uneven floors.</p>
<h2>Check the cushioning</h2>
<p>Press the footbed with your thumb. A soft layer under the ball of the foot makes a clear difference after a few hours.</p>
<h2>Check the back strap</h2>
<p>An adjustable strap keeps the heel in place without rubbing.</p>
<h2>Wear them once at home</h2>
<p>Walk indoors for half an hour a few days before the event. If anything pinches, there is still time to change the size.</p>
<blockquote>Comfort is what lets elegance last.</blockquote>
HTML,
            ],
        ];
    }
}
