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

    'manager' => [
        'slug' => 'manager-message',
        'label' => "From the Manager's Desk",
        'name' => 'Mr. Uday Shankar',
        'role' => 'Manager, Acharya Sudarshan Foundation',
        'photo' => 'home/manager.jpg',
        'show_photo' => false, // Pending Patna City manager photo; matches blank slot in home/authority.blade.php
        'focus' => '60% 15%',
        'intro' => 'The management works towards supporting the institution’s educational mission and maintaining an environment conducive to learning and student development.',
        'heading' => '25 Years of Excellence – Inspiring Minds, Shaping Futures',
        'greeting' => null,
        'paragraphs' => [
            'At Sudarshan Central School, Patna City, we proudly celebrate 25 years of excellence in education, growth, and commitment. Our journey has been driven by a strong vision: to make quality education accessible to every child and to ensure that no student is left behind, regardless of their background.',
            'We believe that every child is unique and possesses extraordinary potential. Education, therefore, should go beyond textbooks and examinations. It should inspire curiosity, encourage creativity, build confidence, develop strong values, and help every student discover their hidden talents.',
            'With changing times, we continuously strive to adopt modern teaching techniques, innovative learning practices, and student-centered approaches that make learning meaningful, engaging, and effective. Our aim is not just to prepare students for examinations but to equip them with the knowledge, skills, discipline, and confidence to face real-life challenges and become responsible citizens.',
            'To our students, we promise an environment where dreams are encouraged and abilities are nurtured. To our teachers, we value your dedication as the foundation of every achievement. To our parents, we consider your trust and cooperation an essential part of our journey.',
            'As we look towards the future, our commitment remains stronger than ever – to provide equal opportunities, nurture individual talent, uphold moral values, and create lifelong learners who can make a positive difference in society.',
        ],
        'quote' => 'Our vision is simple yet powerful: To educate every child, discover every talent, nurture every dream, and empower every individual to achieve their fullest potential.',
        'closing' => 'Together, let us continue this journey of learning, excellence, and transformation.',
        'signoff' => ['Warm Regards,', 'The Manager', 'Acharya Sudarshan Foundation'],
        'preview' => 1,
        'title' => 'The Manager - Message',
        'tagline' => 'To educate every child, discover every talent, nurture every dream.',
    ],

    'principal' => [
        'slug' => 'principal-message',
        'label' => "From the Principal's Desk",
        'name' => 'Ms. Divya Sharma',
        'role' => 'Principal, Sudarshan Central School',
        'photo' => 'home/principal.jpg',
        'show_photo' => false, // Pending Patna City principal photo; matches blank slot in home/authority.blade.php
        'focus' => '68% 30%',
        'intro' => null,
        'heading' => null,
        'greeting' => 'Dear Parents and Students,',
        'paragraphs' => [
            "Education is not limited to academic achievement; it is a journey of discovering one's abilities, developing good values and learning to face life with confidence.",
            'At Sudarshan Central School, our endeavor is to create an environment where every child feels encouraged to learn, express ideas, ask questions and participate in new experiences. We believe that strong academic foundations, effective communication, creativity and discipline together help children grow into responsible individuals.',
            'Inspired by the ideals of Acharya Shri Sudarshan Ji Maharaj, we remain committed to promoting knowledge, equal learning opportunities and the holistic development of every student.',
            'I invite parents to work in partnership with us as we guide our children towards a brighter, more confident and meaningful future.',
        ],
        'quote' => null,
        'closing' => null,
        'signoff' => ['Warm regards,', 'Ms. Divya Sharma', 'Principal'],
        'preview' => 2,
        'title' => 'The Principal - Message',
        'tagline' => "Education is not limited to academic achievement; it is a journey of discovering one's abilities.",
    ],
];
