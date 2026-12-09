<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Project;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Ummar Shiddiq',
                'headline' => 'Mahasiswa Teknik Informatika',
                'bio' => 'Saya adalah mahasiswa Teknik Informatika yang tertarik pada bahasa pemrograman, teknologi digital, analisis data, database, dan desain. Karena, modelnya sangat canggih dan menarik. Tujuannya untuk meningkatkan problem solving, skill, dan menggali potensi diri. Keahlian pada diri saya itu programmer, database/data analyst, dan desainer',
                'email' => 'sh1dd1q.ummar@gmail.com',
                'phone' => '0812-1911-2538',
                'location' => 'Jakarta, Indonesia',
                'university' => 'Universitas Paramadina Cipayung',
                'major' => 'Teknik Informatika',
                'photo_url' => https://lh3.google.com/saves/AA8Ys26AZ5weLNVP-i3WK8DyXmM7Ty_GHpvP_J_DHGochanQvVVZzB632-i-I333bpLpX3sxfxdF8DlWRibCMbkHNOnmdNvqlxpVmbzcSWmtiNA8oJBuc9RRhDHepbGA-rIgdq9d9Rklb8XMyO7m-nFLcURCArCJ_GN_QPoytTKWyUv9jRo22Pj4pkXr6w=s2048-w922-h2048-n-k?authuser=0,
                'github_url' => 'https://github.com/ummarshiddiq/Laravel-Portofolio-Ummar'
            ]
        );

        Education::updateOrCreate(
            [
                'institution' => 'Universitas Paramadina Cipayung',
                'program' => 'S1 Teknik Informatika'
            ],
            [
                'start_year' => 2024,
                'end_year' => Sekarang,
                'description' => 'Sedang menempuh pendidikan S1 Teknik Informatika.'
            ]
        );

        $skills = [
            ['name' => 'HTML & CSS', 'category' => 'Web Development', 'level' => 75],
            ['name' => 'PHP', 'category' => 'Programming/Web Development', 'level' => 65],
            ['name' => 'Laravel', 'category' => 'Web Development', 'level' => 60],
            ['name' => 'JavaScript', 'category' => 'Programming/Web Programming', 'level' => 60],
            ['name' => 'Python', 'category' => 'Programming', 'level' => 70],
            ['name' => 'MySQL', 'category' => 'Database', 'level' => 65],
            ['name' => 'MongoDB', 'category' => 'Database', 'level' => 55],
            ['name' => 'Data Science', 'category' => 'Data', 'level' => 55],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                $skill
            );
        }

        $projects = [
            [
                'title' => 'Website Portofolio Personal',
                'description' => 'Website portofolio pribadi dengan Laravel dan database MySQL.',
                'technology' => 'Laravel, PHP, MySQL, dan CSS',
                'is_featured' => true
            ],
            [
                'title' => 'ApotekCare',
                'description' => 'Aplikasi pengelolaan data obat dan informasi apotek.',
                'technology' => 'Node.js, Express, dan MongoDB',
                'is_featured' => true
            ],
            [
                'title' => 'REST API Perpustakaan',
                'description' => 'Aplikasi REST API untuk pengelolaan data buku dan peminjaman.',
                'technology' => 'Node.js, Express, dan REST API',
                'is_featured' => true
            ],
            [
                'title' => 'Sentiment Lexicon Bahasa Indonesia',
                'description' => 'Pengembangan analisis sentimen untuk fenomena viral dan tren media sosial.',
                'technology' => 'Python',
                'is_featured' => true
            ]
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['title' => $project['title']],
                $project
            );
        }
    }
}