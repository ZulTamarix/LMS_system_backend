<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User\User;
use App\Models\Course\Course;
use App\Models\Course\File;
use App\Models\Course\Assessment;
use App\Models\Course\Category;
use App\Models\Course\Question;
use App\Models\Enrollment\Enrollment;
use App\Models\Enrollment\Material;
use App\Models\Enrollment\Payment;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::insert([
            ['usr_role' => 'admin', 'usr_name' => 'John Doe',    'usr_phoneNo' => '0123456789', 'usr_email' => 'admin',             'usr_company' => 'ABC Technologies Sdn Bhd',    'usr_username' => 'johndoe',    'usr_password' => bcrypt('abc123'), 'usr_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['usr_role' => 'user',  'usr_name' => 'Jane Smith',  'usr_phoneNo' => '0134567890', 'usr_email' => 'learner',           'usr_company' => 'XYZ Solutions Sdn Bhd',       'usr_username' => 'janesmith',  'usr_password' => bcrypt('abc123'), 'usr_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['usr_role' => 'user',  'usr_name' => 'Michael Tan', 'usr_phoneNo' => '0145678901', 'usr_email' => 'learner_2',         'usr_company' => 'TechPro Sdn Bhd',             'usr_username' => 'michaeltan', 'usr_password' => bcrypt('abc123'), 'usr_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['usr_role' => 'user',  'usr_name' => 'Zulhazmi',    'usr_phoneNo' => '0145678901', 'usr_email' => 'developer',         'usr_company' => 'TechPro Sdn Bhd',             'usr_username' => 'michaeltan', 'usr_password' => bcrypt('abc123'), 'usr_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ]);
        // Category::insert([
        //     ['cat_name' => 'programming', 'created_at' => now(), 'updated_at' => now()],
        //     ['cat_name' => 'technology', 'created_at' => now(), 'updated_at' => now()],
        //     ['cat_name' => 'science', 'created_at' => now(), 'updated_at' => now()],
        // ]);
        // Course::insert([
        //     ['crs_title' => 'Web Development Fundamentals', 'crs_code' => 'WE183101',      'crs_cat_id' => 1, 'crs_thumbnail' => 'Thumbnail/thumbnail_sample_1.jpg', 'crs_type' => 'paid', 'crs_price' => 199.00, 'crs_duration' => 30, 'crs_status' => 'active',   'crs_isAssessment' => 1,  'crs_description' => "Learn the fundamentals of HTML, CSS and JavaScript.\nExplore how websites are structured and developed.\nUnderstand responsive design and modern web practices.\nBuild your own interactive website from scratch.", 'created_at' => now(), 'updated_at' => now()],
        //     ['crs_title' => 'Introduction to Laravel',      'crs_code' => 'LA265013',      'crs_cat_id' => 1, 'crs_thumbnail' => 'Thumbnail/thumbnail_sample_2.jpg', 'crs_type' => 'paid', 'crs_price' => 299.00, 'crs_duration' => 45, 'crs_status' => 'active',   'crs_isAssessment' => 1,  'crs_description' => "Get started with the Laravel PHP framework.\nLearn routing, controllers and model relationships.\nExplore database migrations and Eloquent ORM.\nBuild secure and scalable web applications.", 'created_at' => now(), 'updated_at' => now()],
        //     ['crs_title' => 'Basic of Godot',               'crs_code' => 'FR871234',      'crs_cat_id' => 1, 'crs_thumbnail' => 'Thumbnail/thumbnail_sample_3.jpg', 'crs_type' => 'free', 'crs_price' => 0,      'crs_duration' => 20, 'crs_status' => 'active',   'crs_isAssessment' => 1,  'crs_description' => "Discover the basics of the Godot game engine.\nLearn about scenes, nodes and game objects.\nCreate player movement and basic game mechanics.\nDevelop your first simple 2D platformer game.", 'created_at' => now(), 'updated_at' => now()],
        //     ['crs_title' => 'UI/UX Design Essentials',      'crs_code' => 'DS019642',      'crs_cat_id' => 3, 'crs_thumbnail' => 'Thumbnail/thumbnail_sample_4.jpg', 'crs_type' => 'paid', 'crs_price' => 150.00, 'crs_duration' => 20, 'crs_status' => 'active',   'crs_isAssessment' => 0, 'crs_description' => "Learn the fundamentals of user interface design.\nUnderstand user experience and design principles.\nExplore wireframing and interactive prototyping.\nCreate user-friendly and visually appealing designs.", 'created_at' => now(), 'updated_at' => now()],
        // ]);
        // File::insert([
        //     ['fil_crs_id' => 1, 'fil_file' => 'File/pdf_sample_1.pdf',   'fil_order' => 1,    'fil_title' => 'React Fundamentals',        'fil_description' => 'Introduction to React, including components, props, state management and JSX basics.',    'fil_type' => 'pdf',    'fil_size' => 25271,    'fil_duration' => 0,    'fil_isRequired' => 1, 'fil_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        //     ['fil_crs_id' => 1, 'fil_file' => 'File/pdf_sample_1.pdf',   'fil_order' => 2,    'fil_title' => 'React Fundamentals',        'fil_description' => 'Introduction to React, including components, props, state management and JSX basics.',    'fil_type' => 'pdf',    'fil_size' => 25271,    'fil_duration' => 0,    'fil_isRequired' => 1, 'fil_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        //     ['fil_crs_id' => 1, 'fil_file' => 'File/video_sample_2.mp4', 'fil_order' => 3,    'fil_title' => 'Understanding React Hooks', 'fil_description' => 'Learn how to use useState, useEffect and other React hooks through practical examples.',  'fil_type' => 'video',  'fil_size' => 17867191, 'fil_duration' => 492,  'fil_isRequired' => 1, 'fil_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        //     ['fil_crs_id' => 2, 'fil_file' => 'File/video_sample_1.mp4', 'fil_order' => 4,    'fil_title' => 'Understanding React Hooks', 'fil_description' => 'Learn how to use useState, useEffect and other React hooks through practical examples.',  'fil_type' => 'video',  'fil_size' => 17867191, 'fil_duration' => 492,  'fil_isRequired' => 1, 'fil_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        //     ['fil_crs_id' => 2, 'fil_file' => 'File/pdf_sample_1.pdf',   'fil_order' => 1,    'fil_title' => 'React Fundamentals',        'fil_description' => 'Introduction to React, including components, props, state management and JSX basics.',    'fil_type' => 'pdf',    'fil_size' => 25271,    'fil_duration' => 0,    'fil_isRequired' => 1, 'fil_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        //     ['fil_crs_id' => 3, 'fil_file' => 'File/video_sample_1.mp4', 'fil_order' => 1,    'fil_title' => 'React Fundamentals',        'fil_description' => 'Introduction to React, including components, props, state management and JSX basics.',    'fil_type' => 'video',  'fil_size' => 25271,    'fil_duration' => 0,    'fil_isRequired' => 1, 'fil_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        //     ['fil_crs_id' => 4, 'fil_file' => 'File/video_sample_1.mp4', 'fil_order' => 1,    'fil_title' => 'React Fundamentals',        'fil_description' => 'Introduction to React, including components, props, state management and JSX basics.',    'fil_type' => 'video',  'fil_size' => 25271,    'fil_duration' => 0,    'fil_isRequired' => 1, 'fil_status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        // ]);
        // Assessment::insert([
        //     ['asm_crs_id' => 1, 'asm_title' => 'Web Development - Quiz 1',              'asm_question_total' => '5', 'asm_question_required' => '4', 'asm_timeLimit' => '30', 'asm_status' => 'active',     'asm_price_retake' => '100', 'created_at' => now(), 'updated_at' => now()],
        //     ['asm_crs_id' => 1, 'asm_title' => 'Web Development - Final Assessment',    'asm_question_total' => '3', 'asm_question_required' => '2', 'asm_timeLimit' => '60', 'asm_status' => 'inactive',   'asm_price_retake' => '80',  'created_at' => now(), 'updated_at' => now()],
        //     ['asm_crs_id' => 2, 'asm_title' => 'Laravel Fundamentals - Quiz 1',         'asm_question_total' => '1', 'asm_question_required' => '1', 'asm_timeLimit' => '45', 'asm_status' => 'active',     'asm_price_retake' => '30',  'created_at' => now(), 'updated_at' => now()],
        //     ['asm_crs_id' => 3, 'asm_title' => 'Godot Fundamentals - Quiz 1',           'asm_question_total' => '3', 'asm_question_required' => '2', 'asm_timeLimit' => '30', 'asm_status' => 'active',     'asm_price_retake' => '60',  'created_at' => now(), 'updated_at' => now()],
        //     ['asm_crs_id' => 3, 'asm_title' => 'Godot - Final Assessment',              'asm_question_total' => '4', 'asm_question_required' => '3', 'asm_timeLimit' => '45', 'asm_status' => 'inactive',   'asm_price_retake' => '80',  'created_at' => now(), 'updated_at' => now()],
        // ]);
        // Question::insert([
        //     // Assessment ID 1 (5 questions)
        //     ['qst_asm_id' => 1, 'qst_order' => '1', 'qst_question' => 'What does HTML stand for?', 'qst_option_A' => 'Hyper Text Markup Language', 'qst_option_B' => 'High Text Machine Language', 'qst_option_C' => 'Hyper Transfer Markup Language', 'qst_option_D' => 'Home Tool Markup Language', 'qst_answer' => 'A', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 1, 'qst_order' => '2', 'qst_question' => 'Which language is used to style web pages?', 'qst_option_A' => 'JavaScript', 'qst_option_B' => 'CSS', 'qst_option_C' => 'PHP', 'qst_option_D' => 'Python', 'qst_answer' => 'B', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 1, 'qst_order' => '3', 'qst_question' => 'Which HTML tag is used to create a hyperlink?', 'qst_option_A' => '<link>', 'qst_option_B' => '<href>', 'qst_option_C' => '<a>', 'qst_option_D' => '<url>', 'qst_answer' => 'C', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 1, 'qst_order' => '4', 'qst_question' => 'Which language makes web pages interactive?', 'qst_option_A' => 'CSS', 'qst_option_B' => 'HTML', 'qst_option_C' => 'SQL', 'qst_option_D' => 'JavaScript', 'qst_answer' => 'D', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 1, 'qst_order' => '5', 'qst_question' => 'Which HTML tag is used for the largest heading?', 'qst_option_A' => '<h1>', 'qst_option_B' => '<h6>', 'qst_option_C' => '<head>', 'qst_option_D' => '<header>', 'qst_answer' => 'A', 'created_at' => now(), 'updated_at' => now()],

        //     // Assessment ID 2 (3 questions)
        //     ['qst_asm_id' => 2, 'qst_order' => '1', 'qst_question' => 'Which command starts a Laravel development server?', 'qst_option_A' => 'php artisan start', 'qst_option_B' => 'php artisan serve', 'qst_option_C' => 'php artisan run', 'qst_option_D' => 'php artisan launch', 'qst_answer' => 'B', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 2, 'qst_order' => '2', 'qst_question' => 'Which file contains Laravel environment variables?', 'qst_option_A' => 'config.php', 'qst_option_B' => 'web.php', 'qst_option_C' => '.env', 'qst_option_D' => 'artisan.php', 'qst_answer' => 'C', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 2, 'qst_order' => '3', 'qst_question' => 'Which Artisan command creates a model?', 'qst_option_A' => 'php artisan make:model', 'qst_option_B' => 'php artisan create:model', 'qst_option_C' => 'php artisan model:new', 'qst_option_D' => 'php artisan generate:model', 'qst_answer' => 'A', 'created_at' => now(), 'updated_at' => now()],
       
        //     // Assessment ID 4 (3 questions)
        //     ['qst_asm_id' => 4, 'qst_order' => '1', 'qst_question' => 'What is Godot?', 'qst_option_A' => 'A game engine', 'qst_option_B' => 'A programming language', 'qst_option_C' => 'A database', 'qst_option_D' => 'An operating system', 'qst_answer' => 'A', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 4, 'qst_order' => '2', 'qst_question' => 'Which programming language is commonly used in Godot?', 'qst_option_A' => 'Java', 'qst_option_B' => 'GDScript', 'qst_option_C' => 'PHP', 'qst_option_D' => 'SQL', 'qst_answer' => 'B', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 4, 'qst_order' => '3', 'qst_question' => 'What is a Scene in Godot?', 'qst_option_A' => 'A database table', 'qst_option_B' => 'A script function', 'qst_option_C' => 'A collection of nodes', 'qst_option_D' => 'A texture file', 'qst_answer' => 'C', 'created_at' => now(), 'updated_at' => now()],

        //     // Assessment ID 5 (4 questions)
        //     ['qst_asm_id' => 5, 'qst_order' => '1', 'qst_question' => 'Which node is commonly used to control a 2D character?', 'qst_option_A' => 'Sprite2D', 'qst_option_B' => 'Camera2D', 'qst_option_C' => 'Area2D', 'qst_option_D' => 'CharacterBody2D', 'qst_answer' => 'D', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 5, 'qst_order' => '2', 'qst_question' => 'Which function runs every physics frame?', 'qst_option_A' => '_physics_process()', 'qst_option_B' => '_ready()', 'qst_option_C' => '_input()', 'qst_option_D' => '_process()', 'qst_answer' => 'A', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 5, 'qst_order' => '3', 'qst_question' => 'Which node is used to detect collisions in a 2D area?', 'qst_option_A' => 'Node2D', 'qst_option_B' => 'Area2D', 'qst_option_C' => 'CanvasLayer', 'qst_option_D' => 'Timer', 'qst_answer' => 'B', 'created_at' => now(), 'updated_at' => now()],
        //     ['qst_asm_id' => 5, 'qst_order' => '4', 'qst_question' => 'Which keyword declares a variable in GDScript?', 'qst_option_A' => 'var', 'qst_option_B' => 'let', 'qst_option_C' => 'define', 'qst_option_D' => 'variable', 'qst_answer' => 'A', 'created_at' => now(), 'updated_at' => now()],
        // ]);
        // Enrollment::insert([
        //     ['erl_usr_id' => 2, 'erl_crs_id' => 1, 'erl_progress' => 0, 'erl_status' => 'pending',  'created_at' => now(), 'updated_at' => now()],
        //     ['erl_usr_id' => 2, 'erl_crs_id' => 2, 'erl_progress' => 0, 'erl_status' => 'pending',  'created_at' => now(), 'updated_at' => now()],
        //     ['erl_usr_id' => 2, 'erl_crs_id' => 3, 'erl_progress' => 0, 'erl_status' => 'phase_1',  'created_at' => now(), 'updated_at' => now()],
        //     ['erl_usr_id' => 3, 'erl_crs_id' => 2, 'erl_progress' => 0, 'erl_status' => 'pending',  'created_at' => now(), 'updated_at' => now()],
        // ]);
        
        // Material::insert([
            // ['mat_erl_id' => 3, 'mat_fil_id' => 6, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],

            // ['mat_erl_id' => 1, 'mat_fil_id' => 1, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            // ['mat_erl_id' => 1, 'mat_fil_id' => 2, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            // ['mat_erl_id' => 1, 'mat_fil_id' => 3, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
           
            // ['mat_erl_id' => 2, 'mat_fil_id' => 4, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            // ['mat_erl_id' => 2, 'mat_fil_id' => 5, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],

            // ['mat_erl_id' => 3, 'mat_fil_id' => 1, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            // ['mat_erl_id' => 3, 'mat_fil_id' => 2, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            // ['mat_erl_id' => 3, 'mat_fil_id' => 3, 'mat_status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
        // ]);


    }
}
