<?php

namespace App\Database\Seeds;

use App\Libraries\Blocks;
use App\Models\EntryModel;
use App\Models\MediaModel;
use App\Models\PageModel;
use App\Models\SettingModel;
use CodeIgniter\Database\Seeder;

/**
 * First content for the site, taken from the trust deed (registered 2 February 2022)
 * and the annual reports for 2023-24, 2024-25 and 2025-26. Everything here can be edited in the admin.
 */
class TrustSeeder extends Seeder
{
    public function run()
    {
        if (model(PageModel::class)->countAllResults()) {
            return;
        }
        $this->settings();
        $this->programmes();
        $this->reports();
        $this->trustees();
        $this->pages();
    }

    private function settings(): void
    {
        model(SettingModel::class)->put([
            'name'          => 'Dhamma Foundation',
            'name_rest'     => 'Educational and Social Welfare Trust',
            'address'       => "Maurya Bhawan, Village and Post Bherwaniya\nDistrict Siwan, Bihar 841507",
            'email'         => 'dhammafest@gmail.com',
            'map_query'     => 'Bherwaniya, Siwan, Bihar 841507',
            'footer_text'   => 'A public charitable trust, open to all irrespective of caste, creed or religion.',
            'wall'          => 'firozi',
            'registrations' => json_encode([
                ['label' => 'Trust deed', 'number' => 'Deed No. 18 of 2022, registered at Siwan Sadar on 2 February 2022'],
                ['label' => 'Income Tax, section 12A', 'number' => ''],
                ['label' => 'Income Tax, section 80G', 'number' => ''],
                ['label' => 'CSR-1', 'number' => ''],
                ['label' => 'NITI Aayog', 'number' => ''],
            ], JSON_UNESCAPED_UNICODE),
            'menu' => json_encode([
                ['label' => 'About', 'url' => '/about'], ['label' => 'Programmes', 'url' => '/programmes'], ['label' => 'Annual reports', 'url' => '/reports'],
                ['label' => 'News', 'url' => '/news'], ['label' => 'Gallery', 'url' => '/gallery'], ['label' => 'Volunteer', 'url' => '/volunteer'],
                ['label' => 'Contact', 'url' => '/contact'], ['label' => 'Donate', 'url' => '/donate'],
            ]),
        ]);
    }

    private function entry(string $type, string $slug, string $title, int $sort, array $data, ?string $date = null): void
    {
        $data = Blocks::cleanFields(config('ContentTypes')->types[$type]['fields'], $data);
        model(EntryModel::class)->insert([
            'type' => $type, 'slug' => $slug, 'title' => $title, 'status' => 'published', 'sort' => $sort,
            'entry_date' => $date, 'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    private function programmes(): void
    {
        $list = [
            ['literacy', 'Literacy', 'education', 'blackboard', 'Non-formal classes for children and adults, and help getting children back into school.',
                '<p>We hold non-formal classes for children, women and men from weaker sections of society. Most of the children who come to us have dropped out of school or were never enrolled. They belong to every caste and community.</p><p>We talk with parents and encourage them to send their children to school, and we help enrol children who have dropped out in government schools. We pay particular attention to girls, whose schooling is more often neglected.</p>'],
            ['skill-training', 'Skill training', 'education', 'sewing', 'Trade training for women, girls and young people, with help finding work.',
                '<p>Experienced trainers teach women, girls and young people a trade, so that they can find a job or work for themselves. Training runs in Siwan and other districts.</p><h3>Trades taught</h3><ul><li>Tailoring and cutting, embroidery and fashion designing</li><li>Computer training</li><li>Hospitality and plumbing</li><li>Food processing</li><li>Candle and agarbatti making</li><li>Darri making</li></ul><p>Some trainees now have jobs and some work for themselves. We also try to place trainees with private employers.</p>'],
            ['sc-st-training-centre', 'SC/ST training centre', 'education', 'typewriter', 'Vocational training for girls and young people from SC and ST communities.',
                '<p>Our training centre for Scheduled Caste and Scheduled Tribe communities gives adolescent girls and young people vocational skills.</p><h3>Skills taught</h3><ul><li>Beautician work</li><li>Shorthand and typing</li><li>Mobile repairing and electrical work</li><li>Agriculture</li><li>Stitching, embroidery and tailoring</li><li>Handicraft, and making paper and file folders</li></ul><p>We speak up for the needs and rights of these communities at seminars and workshops in various districts of Bihar, and explain the government schemes that are open to them.</p>'],
            ['self-help-groups', 'Self-help groups', 'education', 'women', 'Forming savings groups and linking them to bank finance and government schemes.',
                '<p>Self-help groups are useful to rural women, petty traders and artisans. Our staff visit villages, explain how a group works and help people form one.</p><p>We then support the groups in getting bank finance and using government schemes. Groups in Siwan district are working at greater capacity and their earnings have increased.</p>'],
            ['de-addiction-centre', 'De-addiction centre', 'health', 'bottle', 'Free treatment for addiction, and awareness camps in villages and schools.',
                '<p>We run a drug de-addiction treatment centre in Siwan district. People admitted to the centre are treated free of cost.</p><p>Our volunteers also hold awareness camps in villages, market places, schools and panchayats. With posters and banners, they explain the harm done by alcohol, drugs, tobacco, bidis and cigarettes.</p><p><a href="/contact">Contact us</a> to ask about treatment for yourself or a family member.</p>'],
            ['health-camps', 'Health camps', 'health', 'doctor', 'Camps on family planning, AIDS, TB, cancer and eye care, with expert guidance.',
                '<p>We organise health and family welfare camps in the villages of Siwan district. They cover family planning and awareness of AIDS, TB, cancer and eye health.</p><p>The camps give particular attention to people at higher risk, among them garment factory workers, young people, and truck and auto-rickshaw drivers. Experts explain how to prevent disease and where suitable treatment can be found.</p>'],
            ['old-age-care', 'Old age care', 'health', 'elder', 'An old age home, a day-care centre and monthly village visits.',
                '<p>Residents of our old age home receive free health check-ups, medicines, clothes, meals and tea, newspapers and magazines, and outings.</p><p>Older people who prefer to live at home can use the day-care centre. Every month our staff also visit rural areas, where they hold help camps, listen to the problems of older people in need, and arrange medical and other support.</p>'],
            ['sanitation', 'Sanitation', 'health', 'handpump', 'Handwashing and toilet use, taught through folk songs and nukkad natak.',
                '<p>We take sanitation awareness to schools and market places in Siwan through folk songs and nukkad natak (street plays).</p><p>People learn why to wash their hands before eating and after using the toilet, and why to use latrines in rural areas. We also encourage the use of masks and sanitiser while travelling.</p>'],
            ['womens-rights', "Women's rights", 'awareness', 'raised', 'Camps on the laws that protect women and girls, for women and men.',
                '<p>We hold awareness camps in the blocks and villages of Siwan district on the laws made for women and girls.</p><p>The camps discuss local issues openly: child marriage, dowry, domestic violence, trafficking, child labour and equal wages. We speak with men as well as women, about respect for women and stopping crime against them.</p>'],
            ['consumer-rights', 'Consumer rights', 'awareness', 'scales', 'Knowing your rights, asking for a bill and taking a complaint to consumer court.',
                '<p>We explain consumer rights and remedies in the blocks of Siwan district through meetings, workshops, wall writing, puppet shows, leaflets and posters.</p><p>People learn to take a bill for every purchase, what GST is, and how taxes pay for the development of society. People have also gone on to file complaints in consumer court.</p>'],
            ['road-safety', 'Road safety', 'awareness', 'signal', 'Helmets, seat belts and traffic lights, explained in schools and markets.',
                '<p>Road accidents kill and disable very large numbers of people. We hold road safety camps in schools and market places in Siwan district so that people can protect their own lives and the lives of others.</p><p>The camps cover safe driving, wearing a helmet, using a seat belt and following traffic lights.</p>'],
            ['environment', 'Environment', 'awareness', 'tree', 'Free plants for villages and schools, and awareness about polythene.',
                '<p>We hold environment awareness programmes in schools and colleges, on tree cutting, the growing number of vehicles and the spread of towns into rural areas.</p><p>We give out plants free of cost in villages and schools to encourage planting, and ask people to stop using polythene bags.</p>'],
            ['street-plays', 'Street plays', 'culture', 'dholak', 'Village performances on alcohol, dowry, superstition and the environment.',
                '<p>A play in the village square reaches people that a leaflet does not. Our cultural troupes perform street plays in the villages of Siwan district.</p><p>The plays take up alcoholism, dowry, superstition, the environment and family planning. We also organise a cultural show with our members and local people.</p>'],
            ['folk-dance', 'Folk dance', 'culture', 'dancer', 'Competitions that keep folk dance alive in schools and communities.',
                '<p>As entertainment changes, folk dance, nukkad natak and traditional games are being lost. We promote folk dance and organise competitions in schools and communities.</p>'],
        ];

        foreach ($list as $i => [$slug, $title, $group, $motif, $summary, $body]) {
            $this->entry('programme', $slug, $title, $i + 1, compact('group', 'motif', 'summary', 'body'));
        }
    }

    private function reports(): void
    {
        $f = [
            'taught' => ['Children, women and men taught in non-formal classes', 'literacy'], 'enrolled' => ['Out-of-school children enrolled in government schools', 'literacy'],
            'trained' => ['Women, girls and young people trained in a trade', 'skill-training'], 'treated' => ['People admitted for free de-addiction treatment', 'de-addiction-centre'],
            'shg' => ['Women and others in self-help groups', 'self-help-groups'], 'plants' => ['Plants given out in villages and schools', 'environment'],
            'health' => ['People helped at health camps', 'health-camps'], 'drugs' => ['People reached by awareness camps on drugs and alcohol', 'de-addiction-centre'],
            'home' => ['Older people living in the old age home', 'old-age-care'], 'day' => ['Older people using the day-care centre', 'old-age-care'],
            'camps' => ["Camps held on women's rights", 'womens-rights'], 'women' => ["People reached by camps on women's rights", 'womens-rights'],
            'plays' => ['Villages where street plays were performed', 'street-plays'], 'consumer' => ['People reached on consumer rights', 'consumer-rights'],
            'court' => ['Complaints filed in consumer court', 'consumer-rights'], 'roads' => ['Students taught road safety', 'road-safety'],
            'roadp' => ['Other people taught road safety', 'road-safety'], 'clean' => ['People reached on sanitation', 'sanitation'],
        ];
        $years = [
            ['2023-24', '2023–24', '2024-03-31', 'Six areas of work: skill training, the de-addiction centre, SC/ST welfare, women’s rights, old age care and health camps.',
                ['trained' => '150', 'treated' => '35+', 'drugs' => '200+', 'health' => '100+', 'home' => '10+', 'day' => '50+', 'camps' => '2', 'women' => '100+']],
            ['2024-25', '2024–25', '2025-03-31', 'Street plays in ten villages were added to the year’s training, treatment, health and old age care.',
                ['trained' => '100', 'treated' => '15+', 'drugs' => '100+', 'health' => '100+', 'home' => '10+', 'day' => '40+', 'camps' => '3', 'women' => '100+', 'plays' => '10']],
            ['2025-26', '2025–26', '2026-03-31', 'Literacy classes, self-help groups, consumer rights, road safety, environment, sanitation and folk dance are reported for the first time.',
                ['taught' => '~200', 'enrolled' => '50+', 'trained' => '150', 'treated' => '35+', 'shg' => '200+', 'plants' => '400+', 'health' => '200+', 'drugs' => '200+', 'home' => '15+', 'day' => '50+', 'camps' => '2', 'women' => '200+', 'plays' => '20', 'consumer' => '200+', 'court' => '100+', 'roads' => '200+', 'roadp' => '100', 'clean' => '200+']],
        ];
        @mkdir(FCPATH . 'uploads/reports', 0755, true);

        foreach ($years as $i => [$slug, $title, $date, $summary, $numbers]) {
            $file = "uploads/reports/annual-report-{$slug}.pdf";
            $from = __DIR__ . "/files/annual-report-{$slug}.pdf";

            if (copy($from, FCPATH . $file)) {
                model(MediaModel::class)->insert(['path' => $file, 'name' => "Annual report {$title}.pdf", 'mime' => 'application/pdf', 'size' => filesize($from)]);
            }
            $figures = [];

            foreach ($numbers as $key => $number) {
                $figures[] = ['number' => $number, 'label' => $f[$key][0], 'programme' => $f[$key][1]];
            }
            $this->entry('report', $slug, $title, $i, compact('summary', 'file', 'figures'), $date);
        }
    }

    private function trustees(): void
    {
        foreach ([['Ravindra Kumar Prasad', 'President, founder and managing trustee'], ['Neelima Kushwaha', 'Secretary and trustee'], ['Rohit Kumar', 'Treasurer and trustee'], ['Ramopadhyay Prasad', 'Trustee'], ['Kiran Kumari', 'Trustee']] as $i => [$name, $role]) {
            $this->entry('trustee', url_title($name, '-', true), $name, $i + 1, compact('role'));
        }
    }

    private function pages(): void
    {
        $pages = [
            ['home', 'Home', 'A public trust in Siwan, Bihar, running literacy classes, skill training, health camps, old age care and a free de-addiction centre.', [
                ['hero', ['title' => 'Education, skills and care, carried from village to village', 'tagline' => 'शिक्षा, हुनर और सेहत, गाँव-गाँव तक', 'text' => 'We are a public trust based in Bherwaniya, Siwan. Pick a drawing on the wall to see what we do.', 'frieze' => true,
                    'buttons' => [['label' => 'Donate', 'url' => '/donate', 'style' => 'solid'], ['label' => 'Volunteer with us', 'url' => '/volunteer', 'style' => 'line']]]],
                ['text', ['heading' => 'Why we started', 'body' => '<p>In the villages where we work, too many families go without good schooling, health care, clean water, sanitation or a skill that pays. Government programmes exist, but the benefit does not always reach the people they are meant for.</p><p>We work alongside those programmes, in rural and urban areas across Bihar, with women, children, older people, people with disabilities, and SC, ST, OBC and minority communities. Our aim is to end poverty, and to make good education and health care available to people in need.</p>', 'buttons' => [['label' => 'About the trust', 'url' => '/about', 'style' => 'line']]]],
                ['figures', ['heading' => "What 2025\u{2060}–\u{2060}26 came to", 'text' => 'Taken from our latest annual report. A plus sign means “more than”, and ~ means “nearly”.', 'limit' => 7, 'buttons' => [['label' => 'See every figure', 'url' => '/reports/2025-26', 'style' => 'line']]]],
                ['media', ['heading' => 'Getting children back to school', 'body' => '<p>Most children in our non-formal classes have dropped out or were never enrolled. We teach them, talk with their parents, and help them join a government school. Girls come first, because their schooling is the first to be neglected.</p>', 'motif' => 'blackboard', 'side' => 'left', 'buttons' => [['label' => 'How the classes work', 'url' => '/programmes/literacy', 'style' => 'line']]]],
                ['slogan', ['text' => 'The benefits of the trust shall be open to all, irrespective of caste, creed or religion.', 'source' => 'Trust deed, clause 17', 'colour' => 'dado']],
                ['news', ['heading' => 'News and events', 'limit' => 3]],
                ['action', ['heading' => 'Help the next village', 'text' => 'Give money, give time, or tell us about a village that needs a camp.', 'colour' => 'stripe', 'buttons' => [['label' => 'Donate', 'url' => '/donate', 'style' => 'solid'], ['label' => 'Contact us', 'url' => '/contact', 'style' => 'line']]]],
            ]],
            ['about', 'About', 'Who runs Dhamma Foundation, what the trust deed commits us to, and how the money is governed.', [
                ['title', ['title' => 'About the trust', 'text' => 'Registered in Siwan in 2022, and working in the villages of Bihar since 2023.', 'motif' => 'wheel']],
                ['text', ['heading' => 'What we are here to do', 'body' => '<p>Dhamma Foundation Educational and Social Welfare Trust is a public charitable trust. Ravindra Kumar Prasad founded it to promote educational, medical, social and charitable work.</p><p>We started because people in our area were falling behind in education, sanitation, skills, health, drinking water and farming, and were missing out on government programmes meant for them. We work for women, children, young people, older people, people with disabilities, and SC, ST, OBC and minority communities.</p>']],
                ['facts', ['heading' => 'The trust at a glance', 'colour' => 'tint', 'items' => [
                    ['label' => 'Registered', 'text' => '2 February 2022, District Registry Office, Siwan Sadar (Deed No. 18)'], ['label' => 'Head office', 'text' => 'Maurya Bhawan, Bherwaniya, Siwan, Bihar 841507'],
                    ['label' => 'Works in', 'text' => 'Siwan and other districts of Bihar. The deed allows the trust to work anywhere in India.'], ['label' => 'Board', 'text' => 'Three to five trustees'],
                ]]],
                ['trustees', ['heading' => 'Board of trustees', 'text' => 'The founder is the managing trustee, and that office is honorary.']],
                ['questions', ['heading' => 'What the deed says about education', 'colour' => 'tint', 'items' => [
                    ['question' => 'Schools and colleges', 'answer' => 'To set up, support and maintain schools, colleges, polytechnics, and management, science, pharmacy, medical, dental, paramedical, nursing and engineering institutions, along with job-oriented courses.'],
                    ['question' => 'Scholarships and fellowships', 'answer' => 'To award scholarships and fellowships for study and research, and to help deserving poor students pay for primary, secondary or higher education.'],
                    ['question' => 'Hostels', 'answer' => 'To run hostels and boarding houses, with free board and lodging for poor and deserving students, whatever their religion or caste.'],
                    ['question' => 'Libraries and reading rooms', 'answer' => 'To set up, run and support free public libraries and reading rooms.'],
                ]]],
                ['columns', ['heading' => 'How the money is governed', 'items' => [
                    ['title' => 'Audited every year', 'text' => 'The deed requires the accounts to be closed on 31 March and audited each year by a chartered accountant.'],
                    ['title' => 'No profit to trustees', 'text' => 'Income can be used only for the trust’s objects. No part of it may be paid to trustees as profit, interest or dividend.'],
                    ['title' => 'Any surplus goes back in', 'text' => 'If an activity leaves a surplus, it is reinvested in the trust’s work.'],
                ]]],
                ['registrations', ['heading' => 'Registrations', 'text' => 'Write to us if you need a copy of any certificate.']],
            ]],
            ['programmes', 'Programmes', 'Fourteen programmes in education, health, rights awareness and culture across Siwan district.', [
                ['title', ['title' => 'Programmes', 'text' => 'Fourteen kinds of work, most of it in the villages of Siwan district.', 'motif' => 'women']],
                ['programmes', []],
                ['action', ['heading' => 'Need a camp in your village or school?', 'text' => 'Tell us where you are and what would help.', 'buttons' => [['label' => 'Contact us', 'url' => '/contact', 'style' => 'solid']], 'colour' => 'stripe']],
            ]],
            ['reports', 'Annual reports', 'Annual reports of Dhamma Foundation, with each year’s figures side by side.', [
                ['title', ['title' => 'Annual reports', 'text' => 'What we did each year, and how many people it reached.', 'motif' => 'books']],
                ['compare', ['heading' => 'Year by year', 'text' => 'A plus sign means “more than”, and ~ means “nearly”. A dash means that year’s report does not give the figure.']],
                ['reports', ['heading' => 'Read the reports', 'text' => 'Each report covers one financial year, from April to March.']],
            ]],
            ['news', 'News', 'News and events from Dhamma Foundation.', [['title', ['title' => 'News and events', 'motif' => 'dholak']], ['news', ['limit' => 0]]]],
            ['gallery', 'Gallery', 'Photos from our programmes.', [['title', ['title' => 'Gallery', 'text' => 'Photos from our programmes.', 'motif' => 'dancer']], ['albums', ['limit' => 0]]]],
            ['volunteer', 'Volunteer', 'Give your time to classes, camps, street plays and village visits in Siwan.', [
                ['title', ['title' => 'Volunteer with us', 'text' => 'Our volunteers go into the villages, and much of our awareness work depends on them.', 'motif' => 'dholak']],
                ['columns', ['heading' => 'Where you can help', 'items' => [
                    ['title' => 'Teach', 'text' => 'Take a non-formal class, or share a trade you know with our trainees.', 'motif' => 'blackboard'], ['title' => 'Join a camp', 'text' => 'Help at health, sanitation, road safety or de-addiction awareness camps.', 'motif' => 'doctor'], ['title' => 'Perform', 'text' => 'Act, sing or play in the street plays we take from village to village.', 'motif' => 'dancer'],
                ]]],
                ['form', ['heading' => 'Tell us about yourself', 'text' => 'We will write or call to talk about what suits you.', 'kind' => 'volunteer']],
            ]],
            ['donate', 'Donate', 'Support classes, treatment and care in Siwan district.', [
                ['title', ['title' => 'Donate', 'text' => 'Your gift pays for classes, camps, treatment and care for people who cannot pay for them.', 'motif' => 'tree']],
                ['bank', ['heading' => 'Ways to give', 'text' => 'After you give, send us your name, address and PAN so that we can issue a receipt.']],
                ['form', ['heading' => 'Tell us you would like to give', 'text' => 'Leave your details and we will reply with how to pay and how you will get your receipt.', 'kind' => 'donation']],
                ['questions', ['heading' => 'Before you give', 'items' => [
                    ['question' => 'Can I choose the programme my gift supports?', 'answer' => 'Tell us in the form which programme you want to support, and we will discuss it with you.'],
                    ['question' => 'Who checks the accounts?', 'answer' => 'The trust deed requires a chartered accountant to audit the accounts every year.'],
                    ['question' => 'Is the trust registered under 80G?', 'answer' => 'Yes. Ask us for the certificate before you give if you plan to claim a deduction.'],
                ]]],
            ]],
            ['contact', 'Contact', 'Write to Dhamma Foundation in Bherwaniya, Siwan, Bihar.', [
                ['title', ['title' => 'Contact', 'text' => 'Ask about a programme, request a camp, or seek help for someone you know.', 'motif' => 'raised']],
                ['form', ['heading' => 'Write to us', 'kind' => 'contact']],
                ['contact', ['heading' => 'Find us', 'map' => true]],
            ]],
        ];

        foreach ($pages as [$slug, $title, $description, $blocks]) {
            $json = json_encode(Blocks::clean(array_map(static fn ($b) => ['type' => $b[0], 'data' => $b[1]], $blocks)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            model(PageModel::class)->insert(['slug' => $slug, 'title' => $title, 'description' => $description, 'draft' => $json, 'live' => $json, 'version' => 1, 'published_at' => date('Y-m-d H:i:s')]);
        }
    }
}
