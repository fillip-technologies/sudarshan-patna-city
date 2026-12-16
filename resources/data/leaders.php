<?php

/*
 | Leadership messages: used by the homepage section (components/home/authority.blade.php)
 | and the full pages /manager-message and /principal-message (components/about/leader-message.blade.php).
 | Photos: public/home/manager.jpg, public/home/principal.jpg. `focus` = which part of the photo stays in view.
 | `title` + `tagline` = homepage message section (components/home/authority.blade.php).
 */

return [
    // Founder: full page /founder-message only (the homepage has its own Founder's Message section,
    // components/home/founder-message.blade.php, with the same text). Not shown in the homepage Manager/Principal section.
    'founder' => [
        'slug' => 'founder-message',
        'label' => "Founder's Message",
        'name' => 'Acharya Shri Sudarshan Ji Maharaj',
        'role' => 'Founder, Sudarshan Central School',
        'photo' => 'home/founder-image.jpg',
        'show_photo' => true,
        'focus' => '50% 20%',
        'intro' => 'Sudarshan Central School, Patna City, was established on 1st January 2001.',
        'heading' => 'Acharya Shri Sudarshan Ji Maharaj',
        'greeting' => null,
        'paragraphs' => [
            'Education is the foundation of a progressive and enlightened society. Established on 1st January 2001, Sudarshan Central School, Patna City, was founded with a vision to provide quality education to every child, irrespective of academic abilities or background.',
            'The institution believes that every child deserves equal opportunities to learn, grow, and achieve their fullest potential. With a commitment to knowledge, values, discipline, and holistic development, Sudarshan Central School continues to nurture young minds and shape a brighter future.',
        ],
        'quote' => null,
        'closing' => null,
        'signoff' => [null, 'Acharya Shri Sudarshan Ji Maharaj', 'Founder'],
    ],

    'managing-trustee' => [
        'slug' => 'managing-trustee-message',
        'label' => "Managing Trustee's Message",
        'name' => 'Dr. Coomar Arunodaya',
        'role' => 'Managing Trustee, Acharya Sudarshan Foundation',
        'photo' => 'home/truste-1.jpg',
        'show_photo' => true,
        'focus' => '50% 12%',
        'intro' => 'Guiding Acharya Sudarshan Foundation with a steadfast commitment to accessible, value-based education and student empowerment.',
        'heading' => 'Rooted in Values, Committed to Every Child’s Future',
        'greeting' => 'Dear Parents, Students, and Well-Wishers,',
        'paragraphs' => [
            'Since the founding of Sudarshan Central School, Patna City, on 1st January 2001, Acharya Sudarshan Foundation has worked with a clear purpose: to build an institution where quality education is accessible, meaningful, and firmly anchored in moral values and discipline.',
            'Inspired by the noble ideals of Acharya Shri Sudarshan Ji Maharaj, our trust believes that every child possesses unique abilities waiting to be nurtured. True education goes beyond textbook instruction—it cultivates curiosity, builds strength of character, and teaches young minds to think with clarity and act with compassion.',
            'As Managing Trustee, it is our constant endeavour to ensure a safe, supportive, and forward-looking campus where dedicated teachers guide students across academics, science, sports, and cultural expression.',
            'With the enduring trust of parents and the commitment of our entire school family, we remain devoted to shaping confident, responsible citizens who uphold our motto, "Learn Today, Lead Tomorrow!" and carry light into society.',
        ],
        'quote' => 'True education empowers young minds not only to achieve academic distinction, but to lead with wisdom, integrity, and compassion.',
        'closing' => 'Together, let us continue building a brighter future rooted in knowledge and enduring values.',
        'signoff' => ['Warm Regards,', 'Dr. Coomar Arunodaya', 'Managing Trustee, Acharya Sudarshan Foundation'],
    ],

    'manager' => [
        'slug' => 'manager-message',
        'label' => "From the Manager's Desk",
        'name' => 'Mr. Uday Shankar',
        'role' => 'Manager, Acharya Sudarshan Foundation',
        'photo' => 'home/manager.jpg',
        'show_photo' => true,
        'focus' => '50% 15%',
        'intro' => 'Dedicated to strong school governance, modern learning resources, and a nurturing campus for every student.',
        'heading' => '25 Years of Excellence – Inspiring Minds, Shaping Futures',
        'greeting' => 'Dear Parents, Teachers, and Students,',
        'paragraphs' => [
            'At Sudarshan Central School, Patna City, we take immense pride in our journey since 2001—a journey defined by steady growth, academic dedication, and an unwavering belief that no child should ever be left behind.',
            'Our responsibility as management is to create the strongest possible foundation for teaching and learning. From well-maintained classrooms, laboratories, and library resources to sports, karate, and cultural platforms, we continually invest in an environment where curiosity thrives and talents are discovered.',
            'We recognise that modern education must prepare students for a rapidly changing world while keeping them grounded in respect, honesty, and self-discipline. That is why we support innovative, student-centred teaching practices alongside strong value-based guidance.',
            'To our teachers, I express deep appreciation for your daily commitment and mentorship. To our parents, thank you for entrusting us with your children’s formative years and walking alongside us as true partners in their progress.',
        ],
        'quote' => 'Our vision is simple yet powerful: to educate every child, discover every talent, nurture every dream, and empower every student to shine.',
        'closing' => 'With collective dedication, we look ahead to many more years of excellence, growth, and student achievement.',
        'signoff' => ['Warm Regards,', 'Mr. Uday Shankar', 'Manager, Acharya Sudarshan Foundation'],
        'preview' => 1,
        'title' => 'The Manager - Message',
        'tagline' => 'To educate every child, discover every talent, and nurture every dream.',
    ],

    'principal' => [
        'slug' => 'principal-message',
        'label' => "From the Principal's Desk",
        'name' => 'Mr. Gautam Kumar',
        'role' => 'Principal, Sudarshan Central School',
        'photo' => 'home/gautam-kumar.jpeg',
        'show_photo' => true,
        'focus' => '50% 20%',
        'intro' => 'Leading academic excellence, joyful classroom learning, and holistic character development at Sudarshan Central School, Patna City.',
        'heading' => 'Education for Excellence, Values for Life',
        'greeting' => 'Dear Parents and Students,',
        'paragraphs' => [
            'Welcome to Sudarshan Central School, Patna City. Education is not merely the pursuit of marks; it is a transformative journey of discovering one’s strengths, cultivating curiosity, and developing the confidence to face life with integrity and purpose.',
            'In our classrooms and across our campus, our focus is on concept-based learning, effective communication, and individual attention so that every child feels encouraged to ask questions, think independently, and participate enthusiastically in both academics and co-curricular life.',
            'Guided by the ideals of Acharya Shri Sudarshan Ji Maharaj, our dedicated faculty blends structured academic rigour with sports, science exhibitions, creative arts, and value education—helping students grow into balanced, compassionate, and self-disciplined individuals.',
            'A child’s progress flourishes best when school and home work in close harmony. I warmly invite parents to remain active partners with us as we guide every learner toward a bright, confident, and meaningful future.',
        ],
        'quote' => 'When knowledge is paired with discipline, curiosity, and kindness, every child discovers the confidence to lead tomorrow.',
        'closing' => 'Wishing all our students a joyful, purposeful, and rewarding journey of learning.',
        'signoff' => ['Warm Regards,', 'Mr. Gautam Kumar', 'Principal, Sudarshan Central School'],
        'preview' => 2,
        'title' => 'The Principal - Message',
        'tagline' => 'Education is a journey of discovering abilities, building values, and learning with confidence.',
    ],
];
