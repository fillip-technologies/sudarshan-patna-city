<?php

/*
|--------------------------------------------------------------------------
| School facilities: Sudarshan Central School, Patna City
|--------------------------------------------------------------------------
| Aligned with SCHOOL_DETAILS.md (Sections 6, 7, 8, 9, 10 & C).
| Used by the homepage Facilities section, every facility page, the
| facilities sidebar, and the header/footer menus.
|
| Each facility:
|   slug      URL of its page (/slug)
|   title     name shown on cards, menus and the page
|   tagline   short line under the title
|   icon      Font Awesome icon
|   home      photo for the homepage card
|   home_pos  optional: object-position for the homepage card (x% y%)
|   page      photo for the facility page hero
|   summary   1-2 lines for the homepage card
|   hidden    optional: true to hide unconfirmed items from homepage/menus
|   blocks    page content blocks
*/

return [

    [
        'slug' => 'our-campus',
        'title' => 'Our Campus',
        'tagline' => 'A Child-Friendly, Comfortable & Engaging Learning Space',
        'icon' => 'fa-school',
        'home' => 'sudharsan-city-image/campus-playground.jpg',
        'page' => 'sudharsan-city-image/school-assembly-group.jpg',
        'summary' => 'Spacious, well-maintained classrooms and safe, hygienic surroundings built for joyful learning.',
        'blocks' => [
            ['lead', 'Located at Guzri Bazar, Patna City, Sudarshan Central School strives to provide a comfortable, supportive and engaging learning environment where every child feels welcomed and inspired.'],
            ['p', 'Our campus features spacious and well-maintained classrooms, dedicated teaching and learning resources, open activity spaces, and safe, hygienic surroundings. Each day begins with our morning assembly and value-based activities that nurture discipline, positivity and togetherness.'],
            ['chips', ['Spacious Classrooms', 'Child-Friendly Environment', 'Dedicated Learning Resources', 'Safe & Hygienic Surroundings', 'Morning Assembly']],
        ],
    ],

    [
        'slug' => 'safety-security',
        'title' => 'Safety & Security',
        'tagline' => 'Safe, Hygienic & Caring School Surroundings',
        'icon' => 'fa-shield-halved',
        'home' => 'sudharsan-city-image/raksha-bandhan-police-group.jpg',
        'home_pos' => '50% 45%',
        'page' => 'sudharsan-city-image/school-assembly-group.jpg',
        'summary' => 'Safe and hygienic school surroundings with caring supervision and social safety awareness.',
        'blocks' => [
            ['lead', 'At Sudarshan Central School, Guzri Bazar, Patna City, we prioritise safe and hygienic school surroundings so every child can learn, participate and grow with confidence.'],
            ['p', 'Our teaching staff and school team maintain a friendly, disciplined and attentive atmosphere across classrooms and campus spaces, ensuring every student feels valued, supported and protected throughout the school day.'],
            ['p', 'Alongside everyday campus care, students also participate in educational and social awareness activities—including community interactions with local safety and civic personnel—to build awareness and responsible citizenship.'],
            ['quote', 'Safe Campus. Hygienic Surroundings. Caring Guidance. Reassured Parents.'],
        ],
    ],

    [
        'slug' => 'laboratory',
        'title' => 'Laboratory',
        'tagline' => 'Science & Practical Learning Activities',
        'icon' => 'fa-flask',
        'home' => 'sudharsan-city-image/science-lab-practical-2.jpg',
        'page' => 'sudharsan-city-image/science-lab-practical-1.jpg',
        'summary' => 'Hands-on science and practical learning activities that build curiosity and conceptual clarity.',
        'blocks' => [
            ['lead', 'We believe that a strong academic foundation comes from conceptual understanding and hands-on exploration. Science and practical learning activities at Sudarshan Central School encourage students to ask questions, observe and learn by doing.'],
            ['p', 'Guided by dedicated teachers, students explore scientific apparatus, models and practical demonstrations in class and present their own innovative ideas at our annual Science Exhibition.'],
            ['cards', [
                ['Practical Demonstrations', 'Guided experiments and laboratory activities that connect classroom concepts with real-world observation.'],
                ['Science Models & Apparatus', 'Hands-on learning with biological models and scientific instruments to strengthen understanding.'],
                ['Science Exhibition', 'Opportunities for students to build projects, ask questions and present scientific ideas with confidence.'],
            ]],
        ],
    ],

    [
        'slug' => 'library',
        'title' => 'Library',
        'tagline' => 'Library & Reading Activities for Lifelong Learning',
        'icon' => 'fa-book-open',
        'home' => 'facilities/library-students.jpg',
        'page' => 'facilities/library-students-wide.jpg',
        'summary' => 'Reading activities and dedicated learning resources that inspire curiosity and imagination.',
        'blocks' => [
            ['lead', 'Library and reading activities at Sudarshan Central School help students build strong language skills, curiosity and a lifelong love for learning beyond textbooks.'],
            ['p', 'With dedicated teaching and learning resources suited to different age groups, students are encouraged to read regularly, expand their vocabulary and develop independent thinking.'],
            ['cards', [
                ['Early Readers', 'Picture books, rhymes and storybooks that spark imagination and early reading habits.'],
                ['Growing Explorers', 'Moral stories, general knowledge books and reading activities to strengthen comprehension.'],
                ['Senior Learners', 'Reference materials and informative books supporting conceptual understanding and independent study.'],
            ]],
            ['quote', 'Every book opens a window to curiosity, knowledge and lifelong learning.'],
        ],
    ],

    [
        'slug' => 'computer-lab',
        'title' => 'Computer Lab',
        'tagline' => 'Computer & Information Technology Education',
        'icon' => 'fa-computer',
        'home' => 'facilities/computer-lab-2.jpg',
        'page' => 'facilities/computer-lab.png',
        'summary' => 'Computer and IT education equipping students with practical digital skills and confidence.',
        'hidden' => true,
        'blocks' => [
            ['lead', 'Computer and information technology education is an important part of our academic focus at Sudarshan Central School, Patna City.'],
            ['p', 'Through guided computer sessions and practical learning activities, students develop computer fundamentals, typing, digital skills and responsible use of technology—preparing them to face future challenges with confidence.'],
            ['chips', ['Computer Education', 'Information Technology', 'Practical Digital Skills', 'Logical Thinking', 'Future Readiness']],
        ],
    ],

    [
        'slug' => 'sports',
        'title' => 'Sports',
        'tagline' => 'Indoor & Outdoor Games for Fitness, Teamwork & Discipline',
        'icon' => 'fa-basketball',
        'home' => 'sudharsan-city-image/sports-badminton.jpg',
        'page' => 'sudharsan-city-image/campus-playground.jpg',
        'summary' => 'Badminton, chess, carrom, karate, physical fitness activities and our Annual Sports Gala.',
        'blocks' => [
            ['chips', ['Badminton', 'Chess', 'Carrom', 'Karate', 'Physical Fitness', 'Annual Sports Gala']],
            ['lead', 'Sports play an important role in developing teamwork, discipline, confidence and a healthy lifestyle. We motivate our students to participate in a variety of indoor and outdoor games and sports competitions.'],
            ['cards', [
                ['Badminton', 'Builds agility, coordination, quick reflexes and active outdoor fitness.'],
                ['Chess', 'Sharpens concentration, logical thinking, patience and strategic decision-making.'],
                ['Carrom', 'Encourages focus, precision and friendly indoor competition among students.'],
                ['Physical Fitness & Yoga', 'Regular fitness exercises and yoga activities to promote strength, flexibility and well-being.'],
                ['Karate', 'Martial arts training that builds self-discipline, balance, confidence and personal fitness.'],
                ['Annual Sports Gala', 'Fun games and spirited sports competitions where every student participates and gives their best.'],
            ]],
            ['quote', 'We believe that every child is a winner when they participate, learn and give their best.'],
        ],
    ],

    [
        'slug' => 'music-dance',
        'title' => 'Music & Dance',
        'tagline' => 'Cultural Celebrations, Dance & Music Activities',
        'icon' => 'fa-music',
        'home' => 'sudharsan-city-image/cultural-dance-performance.jpg',
        'page' => 'sudharsan-city-image/independence-day-dance.jpg',
        'summary' => 'Dance, music and cultural celebrations that nurture creativity, tradition and stage confidence.',
        'blocks' => [
            ['lead', 'At Sudarshan Central School, cultural and creative activities help students discover their talents, celebrate Indian traditions and express themselves with joy and confidence.'],
            ['p', 'Through regular dance and music activities, national festivals, cultural programmes and special-day celebrations, students learn teamwork, rhythm and an appreciation for cultural unity and heritage.'],
            ['list', [
                'Dance and music activities across school events and celebrations.',
                'Cultural programmes for national festivals and special occasions.',
                'Festival celebrations such as Dandiya, Diwali, Janmashtami and Chhath Puja awareness.',
                'Stage performances that build confidence and creative expression.',
            ]],
            ['quote', 'Every child carries a unique talent—and cultural expression gives them a stage to shine.'],
        ],
    ],

    [
        'slug' => 'karate',
        'title' => 'Karate',
        'tagline' => 'Karate, Yoga & Physical Fitness Activities',
        'icon' => 'fa-hand-fist',
        'home' => 'facilities/karate.jpg',
        'page' => 'facilities/karate-1.jpg',
        'summary' => 'Karate and physical fitness training that build strength, discipline and self-confidence.',
        'hidden' => true,
        'blocks' => [
            ['lead', 'Karate and physical fitness activities at Sudarshan Central School help students develop physical strength, self-discipline, focus and confidence.'],
            ['p', 'Through structured practice alongside yoga and fitness routines, students improve balance, coordination and self-control while learning respect, perseverance and a positive attitude.'],
            ['chips', ['Karate', 'Yoga', 'Physical Fitness', 'Self-Discipline', 'Concentration', 'Confidence']],
            ['quote', 'Empowering young learners with physical vitality, mental focus and disciplined character.'],
        ],
    ],

    [
        'slug' => 'skills-development',
        'title' => 'Skills Development',
        'tagline' => 'Personality Development, Communication & Creativity',
        'icon' => 'fa-lightbulb',
        'home' => 'sudharsan-city-image/rangoli-competition-1.jpg',
        'page' => 'sudharsan-city-image/rangoli-competition-2.jpg',
        'summary' => 'Communication skills, public speaking, art & drawing competitions and personality development.',
        'blocks' => [
            ['lead', 'Education is not just about textbooks—it is about preparing children for life. Our skill-building activities focus on communication, confidence, creativity and personality development.'],
            ['cards', [
                ['Communication & Language Development', 'Building clarity, vocabulary and confident everyday communication in class and beyond.'],
                ['Public Speaking & Speech Competitions', 'Encouraging students to speak on stage, express ideas clearly and overcome hesitation.'],
                ['Art & Drawing Competitions', 'Drawing, painting and rangoli competitions that inspire creativity and visual expression.'],
                ['Personality Development', 'Developing good values, leadership, teamwork, kindness and responsible habits.'],
            ]],
            ['split', 'Creative Expression & Recognition', 'Students regularly showcase their talent through drawing, rangoli and thematic competitions, building confidence and pride in their work.', 'sudharsan-city-image/certificate-distribution.jpg'],
        ],
    ],

    [
        'slug' => 'classroom-activity',
        'title' => 'Classroom Activity',
        'tagline' => 'Activity-Based Teaching & Beyond-Classroom Learning',
        'icon' => 'fa-palette',
        'home' => 'sudharsan-city-image/science-exhibition.jpg',
        'page' => 'sudharsan-city-image/biology-model-class-2.jpg',
        'summary' => 'Activity-based teaching, science exhibitions, theme days and interactive classroom learning.',
        'blocks' => [
            ['lead', 'At Sudarshan Central School, we encourage interactive classroom teaching, conceptual understanding and activity-based learning so that every lesson becomes meaningful and enjoyable.'],
            ['cards', [
                ['Activity-Based Teaching', 'Hands-on classroom exercises that help students learn by participating and asking questions.'],
                ['Science Exhibition', 'Student-built models and demonstrations encouraging curiosity and independent thinking.'],
                ['Special Days & Theme Activities', 'Engaging theme-based celebrations and awareness days for holistic growth.'],
                ['Morning Assembly & Values', 'Daily assemblies fostering discipline, honesty, respect, teamwork and moral values.'],
                ['Art & Creative Crafts', 'Drawing, rangoli and creative projects that build imagination and fine motor skills.'],
                ['Educational Awareness', 'Social and environmental awareness activities nurturing compassionate, responsible citizens.'],
            ]],
        ],
    ],

    // Unconfirmed facilities (SCHOOL_DETAILS.md line 200): hidden from homepage & menus until confirmed by the school
    [
        'slug' => 'transportation',
        'title' => 'Transportation',
        'tagline' => 'School Transportation Information',
        'icon' => 'fa-van-shuttle',
        'home' => 'facilities/transportaion.jpg',
        'home_pos' => '12% 50%',
        'page' => 'facilities/transportation-1.jpg',
        'summary' => 'Information on student commuting support.',
        'hidden' => true,
        'blocks' => [
            ['lead', 'Details regarding transportation for Sudarshan Central School, Patna City, can be confirmed directly with the school office at Guzri Bazar, Patna City (+91 9204759418).'],
        ],
    ],

    [
        'slug' => 'smart-classes',
        'title' => 'Smart Classes',
        'tagline' => 'Interactive Classroom Learning',
        'icon' => 'fa-chalkboard-user',
        'home' => 'facilities/smart-class.jpg',
        'page' => 'facilities/smart-class-1.jpg',
        'summary' => 'Interactive classroom learning supporting conceptual understanding.',
        'hidden' => true,
        'blocks' => [
            ['lead', 'Our classrooms focus on conceptual understanding, interactive classroom teaching, and individual attention for every student.'],
        ],
    ],

    [
        'slug' => 'needle-work',
        'title' => 'Needle Work & Embroidery',
        'tagline' => 'Creative & Practical Craft Skills',
        'icon' => 'fa-scissors',
        'home' => 'facilities/needle.jpg',
        'page' => 'facilities/needle-1.jpg',
        'summary' => 'Creative handwork and practical craft activities.',
        'hidden' => true,
        'blocks' => [
            ['lead', 'Creative and practical craft activities at Sudarshan Central School encourage patience, focus and fine motor skills.'],
        ],
    ],

];
