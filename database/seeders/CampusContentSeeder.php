<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CampusContentSeeder extends Seeder
{
    public function run(): void
    {
       $demoUsers = User::orderBy('id')->take(3)->get();

if ($demoUsers->count() < 3) {
    $this->command->error('Three sample users are required.');
    return;
}

$demoProfiles = [
    [
        'name' => 'Aisha Bello',
        'email' => 'aisha.bello@example.test',
    ],
    [
        'name' => 'Daniel Okafor',
        'email' => 'daniel.okafor@example.test',
    ],
    [
        'name' => 'Tobi Adeyemi',
        'email' => 'tobi.adeyemi@example.test',
    ],
];

        $categoryData = [
            ['key' => 'campus-news', 'name' => 'Campus News'],
            ['key' => 'academics', 'name' => 'Academics'],
            ['key' => 'student-life', 'name' => 'Student Life'],
            ['key' => 'campus-sports', 'name' => 'Campus Sports'],
            ['key' => 'events-opportunities', 'name' => 'Events & Opportunities'],
        ];

        $articles = [
            [
                'title' => 'University Library Introduces Extended Study Hours Ahead of Examinations',
                'category' => 'academics',
                'body' => "The university library is set to extend its opening hours as students prepare for the forthcoming examination period. The adjustment is intended to provide more time and a quiet environment for independent study.\n\nStudents will be able to make greater use of the reading halls, computer facilities and available academic resources. Library staff have also encouraged students to respect the study environment and observe all library rules.\n\nStudents are advised to check the notice board for the confirmed timetable and any changes to library access arrangements.",
            ],
            [
                'title' => 'Student Union Announces Open Forum on Campus Facilities',
                'category' => 'campus-news',
                'body' => "The Student Union has announced plans for an open forum where students can discuss issues affecting everyday campus life. The proposed discussion will provide an opportunity to raise concerns about lecture halls, water supply, electricity, sanitation and other shared facilities.\n\nStudent representatives say feedback from the forum will help them understand the issues that require attention and communicate student concerns to the relevant university offices.\n\nStudents interested in participating are encouraged to prepare constructive suggestions and make their voices heard.",
            ],
            [
                'title' => 'Engineering Students Showcase Renewable Energy Projects',
                'category' => 'academics',
                'body' => "Engineering students are preparing to showcase practical projects developed as part of their academic and innovation activities. The exhibition will highlight student ideas in renewable energy, automation, electronics and sustainable technology.\n\nVisitors will have an opportunity to see prototypes, learn about the challenges involved in developing them and interact with the students behind the projects.\n\nThe activity demonstrates the value of practical learning and encourages students from different departments to explore collaborative solutions to everyday problems.",
            ],
            [
                'title' => 'Career Office Plans CV and Interview Skills Workshop',
                'category' => 'events-opportunities',
                'body' => "The university career office is preparing a career development workshop focused on CV writing, interview preparation and professional communication. The programme is designed to help students understand what employers commonly look for when reviewing applications.\n\nParticipants will learn how to present their academic experience, practical skills, volunteering activities and personal projects more effectively. The workshop will also provide guidance on preparing for common interview questions.\n\nInterested students should look out for registration information and attendance requirements from the career office.",
            ],
            [
                'title' => 'Interfaculty Football Tournament Set to Bring Students Together',
                'category' => 'campus-sports',
                'body' => "Plans are underway for an interfaculty football tournament designed to encourage sportsmanship and interaction among students. Faculties and departments are expected to organise their teams and prepare for the competition.\n\nBeyond the matches, the tournament is intended to create an opportunity for students to meet people from other academic programmes and enjoy activities outside the lecture environment.\n\nParticipants are encouraged to support fair play, teamwork and respect for fellow competitors throughout the competition.",
            ],
            [
                'title' => 'Campus Health Centre Promotes Student Wellness and Preventive Care',
                'category' => 'student-life',
                'body' => "The campus health centre is highlighting the importance of preventive healthcare and healthy daily habits among students. The awareness initiative will focus on topics such as personal hygiene, balanced nutrition, physical activity, stress management and knowing when to seek medical assistance.\n\nStudents are encouraged to take their wellbeing seriously, make use of available health services and seek professional advice when necessary.\n\nMaintaining good health can support academic concentration, personal development and a more positive university experience.",
            ],
            [
                'title' => 'Student Entrepreneurs Prepare for Campus Market Day',
                'category' => 'student-life',
                'body' => "Student entrepreneurs are preparing for a campus market day where they can display products and introduce their small businesses to the university community. Expected displays include fashion items, handmade products, snacks, digital services and creative work.\n\nThe activity will give student business owners an opportunity to interact with potential customers, receive feedback and learn from other entrepreneurs.\n\nStudents interested in participating should watch for information about registration, display spaces and event guidelines.",
            ],
            [
                'title' => 'Academic Writing Workshop to Support Research and Project Students',
                'category' => 'academics',
                'body' => "An academic writing workshop is being planned to support students working on assignments, research papers and final-year projects. The sessions will introduce practical approaches to organising ideas, developing arguments, referencing sources and presenting findings clearly.\n\nStudents will also be encouraged to understand academic integrity, avoid plagiarism and use research materials responsibly.\n\nThe workshop is particularly relevant to students preparing major academic submissions who want to improve the clarity and quality of their written work.",
            ],
            [
                'title' => 'Hostel Representatives Seek Feedback on Student Accommodation',
                'category' => 'campus-news',
                'body' => "Student hostel representatives are preparing to collect feedback about accommodation conditions and shared residential facilities. Areas of discussion may include maintenance reporting, water availability, sanitation, electricity and the proper use of common spaces.\n\nThe feedback exercise is intended to help representatives understand recurring concerns and communicate them through the appropriate university channels.\n\nResidents are encouraged to provide clear, respectful and practical suggestions that can contribute to a better living environment.",
            ],
            [
                'title' => 'Departmental Research Seminar Encourages Undergraduate Participation',
                'category' => 'academics',
                'body' => "A departmental research seminar is being planned to introduce students to ongoing academic research and encourage greater undergraduate participation. The programme is expected to feature presentations, discussions and opportunities to ask questions about research methods and emerging areas of study.\n\nTaking part in academic discussions can help students discover possible project topics, learn from experienced researchers and develop confidence in presenting their own ideas.\n\nStudents are encouraged to follow departmental announcements for the programme details.",
            ],
            [
                'title' => 'Students Invited to Career and Internship Information Session',
                'category' => 'events-opportunities',
                'body' => "Students will have an opportunity to learn more about internships, industrial placements and early-career development through a proposed information session. The discussion will cover application preparation, professional conduct, workplace expectations and ways to identify suitable opportunities.\n\nThe session will also encourage students to build useful skills before graduation through practical projects, volunteering and professional development activities.\n\nStudents are advised to prepare questions and review the official announcements for any participation requirements.",
            ],
            [
                'title' => 'Student Volunteers Plan Campus Clean-Up and Environmental Awareness Drive',
                'category' => 'student-life',
                'body' => "A group of student volunteers is planning a campus clean-up and environmental awareness activity aimed at encouraging responsible waste disposal and care for shared spaces.\n\nThe proposed activity will bring volunteers together to discuss environmental responsibility, identify areas that need attention and promote simple habits that can help keep the campus clean.\n\nStudents interested in contributing can follow the organisers' announcements for information about participation and the materials required.",
            ],
        ];

        $commentData = [
            [0, 'This will be very helpful, especially for students who need extra time to prepare for examinations.'],
            [0, 'I hope the extended hours will also include access to the computer section.'],
            [1, 'An open forum is a good idea. Students should have an opportunity to explain the challenges they experience.'],
            [1, 'It would be useful to have representatives from different departments participate.'],
            [2, 'It is encouraging to see students working on practical projects instead of focusing only on theory.'],
            [2, 'I would like to attend the exhibition and learn more about the renewable energy projects.'],
            [3, 'CV writing is something many students need help with. I hope the workshop includes practical examples.'],
            [3, 'Interview preparation sessions would also be useful for final-year students.'],
            [4, 'I am looking forward to seeing the different faculties participate in the tournament.'],
            [4, 'Sports activities help students connect outside their departments.'],
            [5, 'Student wellbeing deserves more attention. This is a useful initiative.'],
            [5, 'I hope the health centre also shares information about stress management during examinations.'],
            [6, 'A campus market day would be a great opportunity for student businesses to gain visibility.'],
            [6, 'It would be interesting to see the creative products students are making.'],
            [7, 'Academic writing and proper referencing are important skills for every student.'],
            [7, 'A practical session on avoiding plagiarism would make this workshop even more useful.'],
        ];

       DB::transaction(function () use ($categoryData, $articles, $commentData, $demoUsers, $demoProfiles) {
        // Give the sample users distinct campus identities.
foreach ($demoUsers->values() as $index => $user) {
    $user->update($demoProfiles[$index]);
}

            // Update the existing sample categories instead of deleting them.
            $existingCategories = Category::orderBy('id')->take(5)->get();
            $categories = [];

            foreach ($categoryData as $index => $data) {
                $category = $existingCategories->get($index) ?? new Category();

                $category->name = $data['name'];
                $category->slug = $data['key'];
                $category->save();

                $categories[$data['key']] = $category;
            }

            // Reuse the existing sample posts and keep their authors.
            $existingPosts = Post::orderBy('id')->take(count($articles))->get();
            $samplePostIds = [];

            foreach ($articles as $index => $article) {
                $post = $existingPosts->get($index) ?? new Post();

                $post->user_id = $demoUsers->values()->get(
    $index % $demoUsers->count()
)->id;
                $post->category_id = $categories[$article['category']]->id;
                $post->title = $article['title'];
                $post->slug = Str::slug($article['title']);
                $post->body = $article['body'];

                // Keep eight published posts and four drafts.
                $post->status = $index < 8 ? 'published' : 'draft';
                $post->published_at = $index < 8
                    ? now()->subDays($index + 1)
                    : null;

                $post->save();

                $samplePostIds[] = $post->id;
            }

            // Replace comments on the sample posts only.
            Comment::whereIn('post_id', $samplePostIds)->delete();

            foreach ($commentData as $index => $comment) {
                $author = $demoUsers->values()->get(
    $index % $demoUsers->count()
);
                Comment::create([
                    'post_id' => $samplePostIds[$comment[0]],
                    'user_id' => $author->id,
                    'body' => $comment[1],
                ]);
            }
        });

        $this->command->info('Campus sample content created successfully.');
    }
}