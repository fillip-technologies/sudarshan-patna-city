<?php

/*
|--------------------------------------------------------------------------
| Academics pages: Sudarshan Central School, Patna City
|--------------------------------------------------------------------------
| Added 2026-12-16. Content from SCHOOL_DETAILS.md (Sections 7, 8, 9, 10, 12).
| Used by the Academics pages (resources/views/pages/academics/*), the
| Academics sidebar, and the header / phone menus.
|
| No dates or excursion destinations have been received from the school yet,
| so none are shown. Add them here when the school sends them.
| Fee amounts: school's fee list for session 2027-28, added 2026-12-24.
|
| Each page:
|   slug     URL of its page (/slug)
|   title    name shown in menus and on the page
|   tagline  short line under the title
|   icon     Font Awesome icon
|   page     photo for the page hero (public/...)
|   summary  1-2 lines, used as the meta description
|   blocks   page content blocks (types: see components/shared/content-blocks)
*/

return [

    [
        'slug' => 'activity-calendar',
        'title' => 'Activity Calendar',
        'tagline' => 'Celebrations, Competitions & Special Days Through the Year',
        'icon' => 'fa-calendar-days',
        'page' => 'sudharsan-city-image/independence-day-dance.jpg',
        'summary' => 'The activities, celebrations and special days students take part in through the school year at Sudarshan Central School, Patna City.',
        'blocks' => [
            ['lead', 'At Sudarshan Central School, we believe that true education happens both inside and outside the classroom. Our year is filled with activities that help students discover their talents and develop confidence.'],
            ['p', 'We celebrate national festivals, cultural occasions and special days to help students understand Indian traditions, culture, unity and social responsibility.'],

            ['h', 'Celebrations Through the Year'],
            ['timeline', [
                ['June', 'International Yoga Day', 'Yoga and physical fitness activities for every class.'],
                ['Summer', 'Mango Day & Pool Party', 'Fun theme days for our youngest learners.'],
                ['August', 'Independence Day', 'Flag hoisting, patriotic songs, dance and cultural performances.'],
                ['August', 'Raksha Bandhan', 'Students celebrate the festival and thank community and safety personnel.'],
                ['August', 'World Photography Day', 'Photography activities and awards for students.'],
                ['Aug / Sep', 'Janmashtami', 'Festival celebration with costumes and cultural activities.'],
                ['Sep / Oct', 'Navratri & Dandiya', 'Dandiya celebration with students and teachers.'],
                ['Oct / Nov', 'Diwali & Chhath Puja', 'Festival celebrations and rangoli competitions.'],
                ['January', 'Republic Day', 'Flag hoisting and programmes on our Constitution and nation.'],
            ]],
            ['note', 'Festival months follow the Indian calendar and change slightly each year. Exact dates for every event are announced on our Notices page.'],

            ['h', 'School Events & Competitions'],
            ['list', [
                'Annual Sports Gala',
                'Science Exhibition',
                'Cultural Celebrations',
                'Dance and Music Activities',
                'Art and Drawing Competitions',
                'Yoga and Karate',
                'Public Speaking and Speech Competitions',
                'Educational and Social Awareness Activities',
                'Special Days and Theme-Based Activities',
                'Chess, Carrom and Badminton Competitions',
            ]],
            ['quote', 'We believe that every child is a winner when they participate, learn and give their best.'],
            ['links', [
                ['See Notices', '/notices', 'fa-bullhorn'],
                ['Recent Events', '/events', 'fa-calendar-check'],
                ['Photo Gallery', '/gallery-view', 'fa-images'],
            ]],
        ],
    ],

    [
        'slug' => 'education-policy',
        'title' => 'Education Policy',
        'tagline' => 'A Strong Academic Foundation for a Successful Future',
        'icon' => 'fa-book-open-reader',
        'page' => 'sudharsan-city-image/biology-model-class-2.jpg',
        'summary' => 'Our approach to teaching and learning at Sudarshan Central School, Patna City: concept-based learning, regular assessment and individual attention.',
        'blocks' => [
            ['lead', 'We believe that a strong academic foundation is the key to a successful future. Education is not just about achieving academic success; it is about preparing children for life.'],
            ['p', 'Our academic approach focuses on conceptual understanding, regular assessments, interactive classroom teaching and individual attention. We encourage students to ask questions, think independently, participate actively and develop a lifelong love for learning.'],

            ['h', 'Our Academic Focus'],
            ['cards', [
                ['Concept-Based Learning', 'Students learn the "why" behind every topic, so knowledge is understood and not just memorised.'],
                ['Regular Tests & Assessments', 'Regular class tests and assessments help us follow each child\'s progress and support them early.'],
                ['Activity-Based Teaching', 'Interactive lessons, models, practicals and activities make learning enjoyable and meaningful.'],
                ['Language & Communication', 'Reading, speaking and writing activities build clear communication and confidence.'],
                ['Science & Mathematics', 'Practical science activities and strong maths basics develop critical-thinking abilities.'],
                ['Computer Education', 'Computer and information technology education prepares students for a digital world.'],
                ['Personality Development', 'Public speaking, assemblies and activities build confidence, discipline and leadership.'],
                ['Individual Attention', 'Every child is unique, so our teachers guide and support each student at their own pace.'],
            ]],

            ['h', 'Values in Education'],
            ['p', 'Along with academics, we promote discipline, honesty, respect and responsibility. Morning assembly and value-based activities help students develop good habits and strong moral character.'],
            ['chips', ['Discipline', 'Excellence', 'Integrity', 'Respect', 'Creativity', 'Compassion', 'Teamwork']],

            ['h', 'Parent-School Partnership'],
            ['p', 'The successful development of a child requires a strong partnership between parents and the school. Through regular parent-teacher meetings, academic discussions and communication, we keep parents informed about their children\'s progress and overall development.'],
            ['quote', 'Learn Today, Lead Tomorrow!'],
        ],
    ],

    [
        'slug' => 'educational-excursions',
        'title' => 'Educational Excursions',
        'tagline' => 'Learning Beyond the Classroom Walls',
        'icon' => 'fa-compass',
        'page' => 'sudharsan-city-image/raksha-bandhan-police-group.jpg',
        'summary' => 'Educational outings and social awareness activities that help students at Sudarshan Central School, Patna City learn from the world around them.',
        'blocks' => [
            ['lead', 'At Sudarshan Central School, we believe that true education happens both inside and outside the classroom. Educational excursions let students see, ask and experience what they learn in their lessons.'],
            ['p', 'Excursions and outreach activities connect classroom topics with real life. They build curiosity, observation and teamwork, and help students become aware and responsible members of society.'],

            ['h', 'What Students Gain'],
            ['cards', [
                ['Learning by Experience', 'Seeing places, people and processes first-hand makes lessons easier to understand and remember.'],
                ['Curiosity & Questions', 'Students are encouraged to observe carefully, ask questions and share what they discovered.'],
                ['Social Awareness', 'Community interactions and awareness activities develop respect, kindness and responsible citizenship.'],
                ['Teamwork & Confidence', 'Travelling and learning together builds discipline, cooperation and self-confidence.'],
            ]],

            ['split', 'Community Interaction', 'Our students take part in educational and social awareness activities, including interactions with local safety and civic personnel, to understand the people who serve our community.', 'sudharsan-city-image/raksha-bandhan-police-1.jpg'],

            ['h', 'Safety First'],
            ['list', [
                'Every excursion is planned to suit the age of the students.',
                'Students always travel with teachers and school staff.',
                'Parents are informed about each excursion in advance.',
                'Discipline and safety rules are explained before every trip.',
            ]],
            ['note', 'Details of each excursion, including the place and date, are shared with parents through the class teacher and the Notices page.'],
            ['links', [
                ['See Notices', '/notices', 'fa-bullhorn'],
                ['Recent Events', '/events', 'fa-calendar-check'],
            ]],
        ],
    ],

    [
        'slug' => 'fee-structure',
        'title' => 'Fee Structure',
        'tagline' => 'Clear, Simple Fee Information for Parents',
        'icon' => 'fa-receipt',
        'page' => 'sudharsan-city-image/school-assembly-group.jpg',
        'summary' => 'Class-wise fee structure of Sudarshan Central School, Patna City, for session 2027-28: admission, registration, tuition, term and exam fees.',
        'blocks' => [
            ['lead', 'Sudarshan Central School, Patna City, is committed to providing quality education for every child. The class-wise fee for session 2027-28 is given below.'],

            ['h', 'Fee Structure: Session 2027-28'],
            // Amounts in rupees; null = blank in the school's list (shown as a dash)
            ['fees',
                ['Class', 'Admission', 'Registration', 'Magazine & I-Card', 'Tuition Fee', 'Term', 'Exam'],
                [
                    ['PG', null, 1100, 300, 1300, null, 1500],
                    ['Nursery', 5000, 1100, 300, 1400, null, 1500],
                    ['LKG', 5000, 1100, 300, 1450, 3000, 1500],
                    ['UKG', 5000, 1100, 300, 1450, 3000, 1500],
                    ['I', 5000, 1100, 300, 1550, 3500, 1500],
                    ['II', 8000, 1100, 600, 1650, 3500, 1500],
                    ['III', 8000, 1100, 600, 1700, 3500, 1500],
                    ['IV', 9000, 1100, 600, 1750, 4000, 1500],
                    ['V', 9000, 1100, 600, 1800, 4500, 1500],
                    ['VI', 9500, 1100, 600, 1850, 4500, 1500],
                    ['VII', 11000, 1100, 600, 1950, 4500, 1500],
                    ['VIII', 12000, 1100, 600, 2150, 4500, 1500],
                ],
            ],
            ['note', 'All amounts are in Indian Rupees (₹). For any question about the fee for your child\'s class, please contact the school office.'],

            ['contact', 'Questions About Fees?', 'Call or email the school office, or visit us at Guzri Bazar, Patna City.'],

            ['h', 'Helpful Information for Parents'],
            ['list', [
                'Fees depend on the class your child is joining.',
                'Please keep the fee receipt for every payment you make.',
                'Pay fees on time so your child\'s studies continue without interruption.',
                'For any question about fees, contact the school office.',
            ]],
            ['links', [
                ['Admission Overview', '/admission-overview', 'fa-clipboard-list'],
                ['Online Registration', '/online-registration', 'fa-user-plus'],
                ['Contact Us', '/contact', 'fa-phone'],
            ]],
        ],
    ],

];
