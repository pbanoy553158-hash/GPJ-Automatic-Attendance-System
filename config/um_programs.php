
<?php

/*
|--------------------------------------------------------------------------
| University of Mindanao - Main Campus Academic Programs
|--------------------------------------------------------------------------
| File: config/um_programs.php
|
| Programs and subjects are independent of student registration.
| Subjects are grouped by program and year level.
| The Schedule module reads directly from this configuration.
|
| Subject format: SUBJECT CODE - SUBJECT NAME
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| General Education Subjects
|--------------------------------------------------------------------------
*/

$generalEducation = [
    '1st Year' => [
        'GE 1 - Understanding the Self',
        'GE 2 - Readings in Philippine History',
        'GE 3 - The Contemporary World',
        'GE 4 - Mathematics in the Modern World',
        'GE 5 - Purposive Communication',
        'GE 6 - Art Appreciation',
        'GE 7 - Science, Technology and Society',
        'GE 8 - Ethics',
        'PE 1 - Physical Activities Toward Health and Fitness 1',
        'PE 2 - Physical Activities Toward Health and Fitness 2',
        'NSTP 1 - National Service Training Program 1',
        'NSTP 2 - National Service Training Program 2',
    ],

    '2nd Year' => [
        'GE 9 - The Life and Works of Rizal',
        'GE 10 - Filipino sa Iba’t Ibang Disiplina',
        'GE 11 - Living in the IT Era',
        'PE 3 - Physical Activities Toward Health and Fitness 3',
        'PE 4 - Physical Activities Toward Health and Fitness 4',
    ],

    '3rd Year' => [
        'GE 12 - Environmental Science',
        'GE 13 - Gender and Society',
        'GE 14 - Philippine Popular Culture',
        'GE 15 - Life and Career Skills',
    ],

    '4th Year' => [
        'GE 16 - Leadership and Personal Development',
        'GE 17 - Professional Ethics',
    ],
];

/*
|--------------------------------------------------------------------------
| Undergraduate Program Builder
|--------------------------------------------------------------------------
*/

$makeUndergraduate = static function (
    string $college,
    string $prefix,
    array $majorSubjects,
    bool $fifthYear = false
) use ($generalEducation): array {

    $subjects = [];

    foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $year) {
        $subjects[$year] = array_merge(
            $generalEducation[$year] ?? [],
            $majorSubjects[$year] ?? []
        );
    }

    if ($fifthYear) {
        $subjects['5th Year'] = $majorSubjects['5th Year'] ?? [];
    }

    return [
        'college' => $college,
        'subjects' => $subjects,
    ];
};

/*
|--------------------------------------------------------------------------
| Graduate Program Builder
|--------------------------------------------------------------------------
*/

$makeGraduate = static function (
    string $college,
    array $subjects
): array {
    return [
        'college' => $college,
        'subjects' => [
            'Graduate' => $subjects,
        ],
    ];
};

/*
|--------------------------------------------------------------------------
| Degree Programs
|--------------------------------------------------------------------------
*/

$programs = [

    // COLLEGE OF ACCOUNTING EDUCATION (CAE)

    'Bachelor of Science in Accountancy' => $makeUndergraduate(
        'College of Accounting Education (CAE)',
        'ACT',
        [
            '1st Year' => [
                'ACT 101 - Fundamentals of Accounting 1',
                'ACT 102 - Fundamentals of Accounting 2',
                'ACT 103 - Business Mathematics',
                'ACT 104 - Business Finance',
                'ACT 105 - Business Law',
            ],
            '2nd Year' => [
                'ACT 201 - Financial Accounting and Reporting 1',
                'ACT 202 - Conceptual Framework and Accounting Standards',
                'ACT 203 - Intermediate Accounting 1',
                'ACT 204 - Cost Accounting and Control',
                'ACT 205 - Management Science',
                'ACT 206 - Income Taxation',
            ],
            '3rd Year' => [
                'ACT 301 - Intermediate Accounting 2',
                'ACT 302 - Intermediate Accounting 3',
                'ACT 303 - Financial Management',
                'ACT 304 - Auditing and Assurance Principles',
                'ACT 305 - Accounting Information Systems',
                'ACT 306 - Business and Transfer Taxation',
                'ACT 307 - Regulatory Framework for Business Transactions',
            ],
            '4th Year' => [
                'ACT 401 - Advanced Financial Accounting and Reporting',
                'ACT 402 - Auditing and Assurance Applications',
                'ACT 403 - Advanced Management Accounting',
                'ACT 404 - Strategic Business Analysis',
                'ACT 405 - Accounting Research',
                'ACT 406 - Accounting Internship',
                'ACT 407 - Integrated Review in Accountancy',
            ],
        ]
    ),

    'Bachelor of Science in Accounting Information System' => $makeUndergraduate(
        'College of Accounting Education (CAE)',
        'AIS',
        [
            '1st Year' => [
                'AIS 101 - Fundamentals of Accounting',
                'AIS 102 - Introduction to Information Systems',
                'AIS 103 - Business Mathematics',
                'AIS 104 - Computer Applications in Business',
            ],
            '2nd Year' => [
                'AIS 201 - Financial Accounting',
                'AIS 202 - Management Accounting',
                'AIS 203 - Database Management Systems',
                'AIS 204 - Business Process Management',
                'AIS 205 - Business Law and Taxation',
                'AIS 206 - Systems Analysis and Design',
            ],
            '3rd Year' => [
                'AIS 301 - Accounting Information Systems',
                'AIS 302 - Internal Control Systems',
                'AIS 303 - Enterprise Resource Planning',
                'AIS 304 - Auditing Information Systems',
                'AIS 305 - Financial Reporting Systems',
                'AIS 306 - Business Analytics',
            ],
            '4th Year' => [
                'AIS 401 - Advanced Accounting Information Systems',
                'AIS 402 - IT Risk Management',
                'AIS 403 - Information Systems Audit',
                'AIS 404 - AIS Research Project',
                'AIS 405 - Accounting Systems Internship',
            ],
        ]
    ),

    'Bachelor of Science in Management Accounting' => $makeUndergraduate(
        'College of Accounting Education (CAE)',
        'MA',
        [
            '1st Year' => [
                'MA 101 - Fundamentals of Accounting',
                'MA 102 - Business Mathematics',
                'MA 103 - Introduction to Business',
                'MA 104 - Business Finance',
            ],
            '2nd Year' => [
                'MA 201 - Financial Accounting and Reporting',
                'MA 202 - Cost Accounting',
                'MA 203 - Management Principles',
                'MA 204 - Business Law',
                'MA 205 - Income Taxation',
                'MA 206 - Financial Management',
            ],
            '3rd Year' => [
                'MA 301 - Management Accounting',
                'MA 302 - Strategic Cost Management',
                'MA 303 - Budgeting and Forecasting',
                'MA 304 - Financial Statement Analysis',
                'MA 305 - Operations Management',
                'MA 306 - Accounting Information Systems',
            ],
            '4th Year' => [
                'MA 401 - Advanced Management Accounting',
                'MA 402 - Strategic Business Analysis',
                'MA 403 - Corporate Governance',
                'MA 404 - Management Accounting Research',
                'MA 405 - Professional Internship',
            ],
        ]
    ),

    // COLLEGE OF ARCHITECTURE AND FINE ARTS EDUCATION (CAFAE)

    'Bachelor of Science in Architecture' => $makeUndergraduate(
        'College of Architecture and Fine Arts Education (CAFAE)',
        'ARCH',
        [
            '1st Year' => [
                'ARCH 101 - Architectural Design 1',
                'ARCH 102 - Architectural Graphics 1',
                'ARCH 103 - Visual Techniques',
                'ARCH 104 - Architectural Drafting',
                'ARCH 105 - History of Architecture 1',
                'ARCH 106 - Building Materials and Construction',
            ],
            '2nd Year' => [
                'ARCH 201 - Architectural Design 2',
                'ARCH 202 - Architectural Design 3',
                'ARCH 203 - Architectural Graphics 2',
                'ARCH 204 - History of Architecture 2',
                'ARCH 205 - Building Utilities 1',
                'ARCH 206 - Structural Design',
                'ARCH 207 - Theory of Architecture',
            ],
            '3rd Year' => [
                'ARCH 301 - Architectural Design 4',
                'ARCH 302 - Architectural Design 5',
                'ARCH 303 - Building Utilities 2',
                'ARCH 304 - Site Planning and Landscape Architecture',
                'ARCH 305 - Architectural Structures',
                'ARCH 306 - Building Technology',
                'ARCH 307 - Architectural Research',
            ],
            '4th Year' => [
                'ARCH 401 - Architectural Design 6',
                'ARCH 402 - Architectural Design 7',
                'ARCH 403 - Professional Practice',
                'ARCH 404 - Urban Design',
                'ARCH 405 - Architectural Specifications',
                'ARCH 406 - Architectural Thesis',
            ],
            '5th Year' => [
                'ARCH 501 - Advanced Architectural Design',
                'ARCH 502 - Comprehensive Architectural Project',
                'ARCH 503 - Architectural Internship',
                'ARCH 504 - Building Administration',
                'ARCH 505 - Architectural Research and Thesis',
            ],
        ],
        true
    ),

    'Bachelor of Fine Arts and Design Major in Painting' => $makeUndergraduate(
        'College of Architecture and Fine Arts Education (CAFAE)',
        'FAD',
        [
            '1st Year' => [
                'FAD 101 - Drawing 1',
                'FAD 102 - Basic Design',
                'FAD 103 - Color Theory',
                'FAD 104 - Introduction to Visual Arts',
                'FAD 105 - Art History 1',
            ],
            '2nd Year' => [
                'FAD 201 - Painting 1',
                'FAD 202 - Drawing 2',
                'FAD 203 - Figure Drawing',
                'FAD 204 - Composition and Design',
                'FAD 205 - Art History 2',
                'FAD 206 - Materials and Techniques',
            ],
            '3rd Year' => [
                'FAD 301 - Painting 2',
                'FAD 302 - Advanced Drawing',
                'FAD 303 - Contemporary Art Practices',
                'FAD 304 - Mural Painting',
                'FAD 305 - Philippine Art Studies',
                'FAD 306 - Art Criticism',
            ],
            '4th Year' => [
                'FAD 401 - Advanced Painting',
                'FAD 402 - Experimental Painting',
                'FAD 403 - Art Exhibition Management',
                'FAD 404 - Art Research',
                'FAD 405 - Painting Thesis',
                'FAD 406 - Professional Internship',
            ],
        ]
    ),

    // COLLEGE OF ARTS AND SCIENCES EDUCATION (CASE)

    'Bachelor of Arts in Communication' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'COM',
        [
            '1st Year' => [
                'COM 101 - Introduction to Communication',
                'COM 102 - Communication Theory',
                'COM 103 - Introduction to Journalism',
                'COM 104 - Media and Information Literacy',
            ],
            '2nd Year' => [
                'COM 201 - News Writing and Reporting',
                'COM 202 - Broadcast Communication',
                'COM 203 - Communication Research',
                'COM 204 - Development Communication',
                'COM 205 - Media Ethics and Laws',
                'COM 206 - Digital Media Production',
            ],
            '3rd Year' => [
                'COM 301 - Public Relations Principles',
                'COM 302 - Advertising Principles',
                'COM 303 - Feature Writing',
                'COM 304 - Communication Campaigns',
                'COM 305 - Multimedia Journalism',
                'COM 306 - Organizational Communication',
            ],
            '4th Year' => [
                'COM 401 - Strategic Communication',
                'COM 402 - Media Management',
                'COM 403 - Communication Research Project',
                'COM 404 - Communication Internship',
                'COM 405 - Communication Portfolio',
            ],
        ]
    ),

    'Bachelor of Arts in English Language' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'ENG',
        [
            '1st Year' => [
                'ENG 101 - Introduction to Linguistics',
                'ENG 102 - Grammar and Language Structure',
                'ENG 103 - Survey of English Literature',
                'ENG 104 - Speech and Oral Communication',
            ],
            '2nd Year' => [
                'ENG 201 - Phonetics and Phonology',
                'ENG 202 - Morphology and Syntax',
                'ENG 203 - World Literature',
                'ENG 204 - Language and Society',
                'ENG 205 - Literary Criticism',
            ],
            '3rd Year' => [
                'ENG 301 - Semantics and Pragmatics',
                'ENG 302 - Discourse Analysis',
                'ENG 303 - Second Language Acquisition',
                'ENG 304 - Sociolinguistics',
                'ENG 305 - Creative Writing',
                'ENG 306 - Research Methods in Language Studies',
            ],
            '4th Year' => [
                'ENG 401 - Applied Linguistics',
                'ENG 402 - English Language Teaching',
                'ENG 403 - Language Assessment',
                'ENG 404 - English Language Research',
                'ENG 405 - Professional Internship',
            ],
        ]
    ),

    'Bachelor of Arts in Political Science' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'POL',
        [
            '1st Year' => [
                'POL 101 - Introduction to Political Science',
                'POL 102 - Philippine Government and Politics',
                'POL 103 - Political Philosophy',
                'POL 104 - Introduction to Public Administration',
            ],
            '2nd Year' => [
                'POL 201 - Comparative Politics',
                'POL 202 - International Relations',
                'POL 203 - Philippine Political History',
                'POL 204 - Political Ideologies',
                'POL 205 - Constitutional Law',
                'POL 206 - Public Policy',
            ],
            '3rd Year' => [
                'POL 301 - Political Theory',
                'POL 302 - Local Government Administration',
                'POL 303 - International Organizations',
                'POL 304 - Human Rights and Social Justice',
                'POL 305 - Political Research Methods',
                'POL 306 - Philippine Foreign Relations',
            ],
            '4th Year' => [
                'POL 401 - Advanced Political Analysis',
                'POL 402 - Governance and Development',
                'POL 403 - Electoral Systems',
                'POL 404 - Political Science Thesis',
                'POL 405 - Internship in Public Service',
            ],
        ]
    ),

    'Bachelor of Science in Agroforestry' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'AGF',
        [
            '1st Year' => [
                'AGF 101 - Introduction to Agroforestry',
                'AGF 102 - General Botany',
                'AGF 103 - Fundamentals of Soil Science',
                'AGF 104 - Agricultural Chemistry',
            ],
            '2nd Year' => [
                'AGF 201 - Forest Ecology',
                'AGF 202 - Crop Production',
                'AGF 203 - Soil and Water Conservation',
                'AGF 204 - Agroforestry Systems',
                'AGF 205 - Plant Propagation',
                'AGF 206 - Forest Biology',
            ],
            '3rd Year' => [
                'AGF 301 - Watershed Management',
                'AGF 302 - Forest Management',
                'AGF 303 - Agroforestry Economics',
                'AGF 304 - Silviculture',
                'AGF 305 - Forest Policy and Administration',
                'AGF 306 - Research Methods in Agroforestry',
            ],
            '4th Year' => [
                'AGF 401 - Sustainable Agroforestry',
                'AGF 402 - Community-Based Resource Management',
                'AGF 403 - Agroforestry Research',
                'AGF 404 - Agroforestry Project Development',
                'AGF 405 - Field Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Biology - Ecology' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'BIO',
        [
            '1st Year' => [
                'BIO 101 - General Biology 1',
                'BIO 102 - General Biology 2',
                'BIO 103 - General Chemistry',
                'BIO 104 - Introduction to Ecology',
                'BIO 105 - Biodiversity',
            ],
            '2nd Year' => [
                'BIO 201 - Genetics',
                'BIO 202 - Microbiology',
                'BIO 203 - Plant Biology',
                'BIO 204 - Animal Biology',
                'BIO 205 - Cell and Molecular Biology',
                'BIO 206 - Biostatistics',
            ],
            '3rd Year' => [
                'BIO 301 - Population Ecology',
                'BIO 302 - Community Ecology',
                'BIO 303 - Evolutionary Biology',
                'BIO 304 - Conservation Biology',
                'BIO 305 - Environmental Biology',
                'BIO 306 - Research Methods in Biology',
            ],
            '4th Year' => [
                'BIO 401 - Ecosystem Ecology',
                'BIO 402 - Wildlife Ecology',
                'BIO 403 - Field Biology',
                'BIO 404 - Biological Research',
                'BIO 405 - Biology Internship',
            ],
        ]
    ),

    'Bachelor of Science in Environmental Science' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'ENV',
        [
            '1st Year' => [
                'ENV 101 - Introduction to Environmental Science',
                'ENV 102 - General Biology',
                'ENV 103 - General Chemistry',
                'ENV 104 - Earth Science',
            ],
            '2nd Year' => [
                'ENV 201 - Ecology',
                'ENV 202 - Environmental Chemistry',
                'ENV 203 - Environmental Geology',
                'ENV 204 - Environmental Microbiology',
                'ENV 205 - Environmental Statistics',
                'ENV 206 - Natural Resources Management',
            ],
            '3rd Year' => [
                'ENV 301 - Environmental Impact Assessment',
                'ENV 302 - Environmental Pollution Control',
                'ENV 303 - Climate Change Science',
                'ENV 304 - Environmental Laws and Policies',
                'ENV 305 - Geographic Information Systems',
                'ENV 306 - Environmental Research Methods',
            ],
            '4th Year' => [
                'ENV 401 - Environmental Planning',
                'ENV 402 - Environmental Monitoring',
                'ENV 403 - Waste Management',
                'ENV 404 - Environmental Research Project',
                'ENV 405 - Environmental Internship',
            ],
        ]
    ),

    'Bachelor of Science in Forestry' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'FOR',
        [
            '1st Year' => [
                'FOR 101 - Introduction to Forestry',
                'FOR 102 - Forest Botany',
                'FOR 103 - Forest Ecology',
                'FOR 104 - General Soil Science',
            ],
            '2nd Year' => [
                'FOR 201 - Dendrology',
                'FOR 202 - Forest Mensuration',
                'FOR 203 - Silviculture',
                'FOR 204 - Forest Protection',
                'FOR 205 - Forest Engineering',
                'FOR 206 - Forest Surveying',
            ],
            '3rd Year' => [
                'FOR 301 - Forest Management',
                'FOR 302 - Forest Economics',
                'FOR 303 - Forest Policy and Administration',
                'FOR 304 - Watershed Management',
                'FOR 305 - Forest Resource Assessment',
                'FOR 306 - Forest Research Methods',
            ],
            '4th Year' => [
                'FOR 401 - Sustainable Forest Management',
                'FOR 402 - Forest Plantation Development',
                'FOR 403 - Community Forestry',
                'FOR 404 - Forest Research',
                'FOR 405 - Forestry Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Psychology' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'PSY',
        [
            '1st Year' => [
                'PSY 101 - Introduction to Psychology',
                'PSY 102 - General Psychology',
                'PSY 103 - Biological Psychology',
                'PSY 104 - Developmental Psychology',
            ],
            '2nd Year' => [
                'PSY 201 - Theories of Personality',
                'PSY 202 - Abnormal Psychology',
                'PSY 203 - Social Psychology',
                'PSY 204 - Experimental Psychology',
                'PSY 205 - Psychological Statistics',
                'PSY 206 - Psychological Assessment',
            ],
            '3rd Year' => [
                'PSY 301 - Cognitive Psychology',
                'PSY 302 - Industrial and Organizational Psychology',
                'PSY 303 - Clinical Psychology',
                'PSY 304 - Psychological Testing',
                'PSY 305 - Research Methods in Psychology',
                'PSY 306 - Counseling Psychology',
            ],
            '4th Year' => [
                'PSY 401 - Psychological Intervention',
                'PSY 402 - Community Psychology',
                'PSY 403 - Psychological Research',
                'PSY 404 - Psychological Assessment Practicum',
                'PSY 405 - Psychology Internship',
            ],
        ]
    ),

    'Bachelor of Science in Social Work' => $makeUndergraduate(
        'College of Arts and Sciences Education (CASE)',
        'SW',
        [
            '1st Year' => [
                'SW 101 - Introduction to Social Work',
                'SW 102 - Philippine Social Realities',
                'SW 103 - Human Behavior and Social Environment 1',
                'SW 104 - Social Welfare Policies and Services',
            ],
            '2nd Year' => [
                'SW 201 - Social Work Practice 1',
                'SW 202 - Human Behavior and Social Environment 2',
                'SW 203 - Social Work Research',
                'SW 204 - Social Welfare Administration',
                'SW 205 - Community Organization',
                'SW 206 - Social Work Ethics',
            ],
            '3rd Year' => [
                'SW 301 - Social Work Practice 2',
                'SW 302 - Social Casework',
                'SW 303 - Social Group Work',
                'SW 304 - Community Development',
                'SW 305 - Social Policy and Legislation',
                'SW 306 - Social Work Intervention',
            ],
            '4th Year' => [
                'SW 401 - Advanced Social Work Practice',
                'SW 402 - Social Work Administration',
                'SW 403 - Social Work Research Project',
                'SW 404 - Social Work Field Instruction',
                'SW 405 - Social Work Internship',
            ],
        ]
    ),

    // COLLEGE OF BUSINESS ADMINISTRATION EDUCATION (CBAE)

    'Bachelor of Science in Entrepreneurship' => $makeUndergraduate(
        'College of Business Administration Education (CBAE)',
        'ENT',
        [
            '1st Year' => [
                'ENT 101 - Introduction to Entrepreneurship',
                'ENT 102 - Business Mathematics',
                'ENT 103 - Principles of Management',
                'ENT 104 - Fundamentals of Marketing',
            ],
            '2nd Year' => [
                'ENT 201 - Opportunity Seeking',
                'ENT 202 - Entrepreneurial Behavior',
                'ENT 203 - Business Finance',
                'ENT 204 - Marketing Management',
                'ENT 205 - Business Law',
                'ENT 206 - Business Plan Development',
            ],
            '3rd Year' => [
                'ENT 301 - New Venture Creation',
                'ENT 302 - Operations Management',
                'ENT 303 - Product Development',
                'ENT 304 - Strategic Entrepreneurship',
                'ENT 305 - E-Commerce',
                'ENT 306 - Business Feasibility Study',
            ],
            '4th Year' => [
                'ENT 401 - Enterprise Development',
                'ENT 402 - Innovation Management',
                'ENT 403 - Strategic Business Planning',
                'ENT 404 - Entrepreneurial Research',
                'ENT 405 - Business Internship',
            ],
        ]
    ),

    'Bachelor of Science in Business Administration Major in Financial Management' => $makeUndergraduate(
        'College of Business Administration Education (CBAE)',
        'FM',
        [
            '1st Year' => [
                'FM 101 - Introduction to Financial Management',
                'FM 102 - Principles of Management',
                'FM 103 - Business Mathematics',
                'FM 104 - Fundamentals of Accounting',
            ],
            '2nd Year' => [
                'FM 201 - Financial Accounting',
                'FM 202 - Financial Management',
                'FM 203 - Business Finance',
                'FM 204 - Business Law',
                'FM 205 - Taxation',
                'FM 206 - Financial Markets and Institutions',
            ],
            '3rd Year' => [
                'FM 301 - Investment Analysis',
                'FM 302 - Financial Analysis and Reporting',
                'FM 303 - Corporate Finance',
                'FM 304 - Risk Management',
                'FM 305 - Portfolio Management',
                'FM 306 - Financial Modeling',
            ],
            '4th Year' => [
                'FM 401 - Strategic Financial Management',
                'FM 402 - International Finance',
                'FM 403 - Treasury Management',
                'FM 404 - Financial Research',
                'FM 405 - Financial Management Internship',
            ],
        ]
    ),

    'Bachelor of Science in Business Administration Major in Marketing Management' => $makeUndergraduate(
        'College of Business Administration Education (CBAE)',
        'MM',
        [
            '1st Year' => [
                'MM 101 - Principles of Marketing',
                'MM 102 - Principles of Management',
                'MM 103 - Business Mathematics',
                'MM 104 - Introduction to Business',
            ],
            '2nd Year' => [
                'MM 201 - Consumer Behavior',
                'MM 202 - Marketing Research',
                'MM 203 - Marketing Management',
                'MM 204 - Product Management',
                'MM 205 - Sales Management',
                'MM 206 - Advertising Principles',
            ],
            '3rd Year' => [
                'MM 301 - Digital Marketing',
                'MM 302 - Retail Management',
                'MM 303 - Brand Management',
                'MM 304 - Integrated Marketing Communications',
                'MM 305 - Strategic Marketing',
                'MM 306 - International Marketing',
            ],
            '4th Year' => [
                'MM 401 - Marketing Strategy',
                'MM 402 - E-Commerce Marketing',
                'MM 403 - Services Marketing',
                'MM 404 - Marketing Research Project',
                'MM 405 - Marketing Internship',
            ],
        ]
    ),

    'Bachelor of Science in Real Estate Management' => $makeUndergraduate(
        'College of Business Administration Education (CBAE)',
        'REM',
        [
            '1st Year' => [
                'REM 101 - Introduction to Real Estate Management',
                'REM 102 - Principles of Management',
                'REM 103 - Business Mathematics',
                'REM 104 - Fundamentals of Economics',
            ],
            '2nd Year' => [
                'REM 201 - Real Estate Principles and Practices',
                'REM 202 - Property Valuation',
                'REM 203 - Real Estate Finance',
                'REM 204 - Land Laws and Regulations',
                'REM 205 - Real Estate Marketing',
                'REM 206 - Property Management',
            ],
            '3rd Year' => [
                'REM 301 - Real Estate Appraisal',
                'REM 302 - Real Estate Brokerage',
                'REM 303 - Land Use Planning',
                'REM 304 - Real Estate Development',
                'REM 305 - Real Estate Taxation',
                'REM 306 - Housing and Urban Development',
            ],
            '4th Year' => [
                'REM 401 - Advanced Property Valuation',
                'REM 402 - Real Estate Investment Analysis',
                'REM 403 - Real Estate Project Management',
                'REM 404 - Real Estate Research',
                'REM 405 - Real Estate Internship',
            ],
        ]
    ),

    'Bachelor of Science in Legal Management' => $makeUndergraduate(
        'College of Business Administration Education (CBAE)',
        'LM',
        [
            '1st Year' => [
                'LM 101 - Introduction to Legal Management',
                'LM 102 - Fundamentals of Law',
                'LM 103 - Principles of Management',
                'LM 104 - Business Mathematics',
            ],
            '2nd Year' => [
                'LM 201 - Obligations and Contracts',
                'LM 202 - Constitutional Law',
                'LM 203 - Business Law',
                'LM 204 - Criminal Law',
                'LM 205 - Human Resource Management',
                'LM 206 - Legal Research',
            ],
            '3rd Year' => [
                'LM 301 - Corporation Law',
                'LM 302 - Labor Law',
                'LM 303 - Taxation Law',
                'LM 304 - Administrative Law',
                'LM 305 - Intellectual Property Law',
                'LM 306 - Legal Ethics',
            ],
            '4th Year' => [
                'LM 401 - Commercial Law',
                'LM 402 - Strategic Management',
                'LM 403 - Alternative Dispute Resolution',
                'LM 404 - Legal Management Research',
                'LM 405 - Legal Management Internship',
            ],
        ]
    ),

    // COLLEGE OF COMPUTING EDUCATION (CCE)

    'Bachelor of Science in Information Technology' => $makeUndergraduate(
        'College of Computing Education (CCE)',
        'IT',
        [
            '1st Year' => [
                'IT 101 - Introduction to Computing',
                'IT 102 - Computer Programming 1',
                'IT 103 - Computer Programming 2',
                'IT 104 - Platform Technologies',
                'IT 105 - Discrete Mathematics',
                'IT 106 - Fundamentals of Information Technology',
                'IT 107 - Computer Hardware and Software',
                'IT 108 - Data and Information Management',
            ],
            '2nd Year' => [
                'IT 201 - Data Structures and Algorithms',
                'IT 202 - Object-Oriented Programming',
                'IT 203 - Information Management',
                'IT 204 - Networking 1',
                'IT 205 - Human Computer Interaction',
                'IT 206 - Integrative Programming',
                'IT 207 - Web Systems and Technologies',
                'IT 208 - Systems Analysis and Design',
            ],
            '3rd Year' => [
                'IT 301 - Networking 2',
                'IT 302 - Information Assurance and Security 1',
                'IT 303 - Systems Integration and Architecture',
                'IT 304 - Application Development',
                'IT 305 - Database Administration',
                'IT 306 - IT Elective 1',
                'IT 307 - Capstone Project 1',
                'IT 308 - Technopreneurship',
            ],
            '4th Year' => [
                'IT 401 - Information Assurance and Security 2',
                'IT 402 - Systems Administration and Maintenance',
                'IT 403 - IT Elective 2',
                'IT 404 - Capstone Project 2',
                'IT 405 - Social and Professional Issues',
                'IT 406 - Emerging Technologies',
                'IT 407 - Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Computer Science' => $makeUndergraduate(
        'College of Computing Education (CCE)',
        'CS',
        [
            '1st Year' => [
                'CS 101 - Introduction to Computing',
                'CS 102 - Computer Programming 1',
                'CS 103 - Computer Programming 2',
                'CS 104 - Discrete Structures',
                'CS 105 - Mathematics for Computer Science',
                'CS 106 - Computer Organization',
            ],
            '2nd Year' => [
                'CS 201 - Data Structures and Algorithms',
                'CS 202 - Object-Oriented Programming',
                'CS 203 - Algorithms and Complexity',
                'CS 204 - Database Systems',
                'CS 205 - Computer Architecture',
                'CS 206 - Automata Theory',
                'CS 207 - Operating Systems',
            ],
            '3rd Year' => [
                'CS 301 - Programming Languages',
                'CS 302 - Software Engineering',
                'CS 303 - Artificial Intelligence',
                'CS 304 - Computer Networks',
                'CS 305 - Information Assurance and Security',
                'CS 306 - Theory of Computation',
                'CS 307 - CS Research 1',
            ],
            '4th Year' => [
                'CS 401 - Machine Learning',
                'CS 402 - Distributed Computing',
                'CS 403 - Advanced Algorithms',
                'CS 404 - CS Research 2',
                'CS 405 - Computer Science Elective',
                'CS 406 - Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Information Systems' => $makeUndergraduate(
        'College of Computing Education (CCE)',
        'IS',
        [
            '1st Year' => [
                'IS 101 - Introduction to Information Systems',
                'IS 102 - Fundamentals of Programming',
                'IS 103 - Business Mathematics',
                'IS 104 - Introduction to Computing',
                'IS 105 - Computer Applications',
            ],
            '2nd Year' => [
                'IS 201 - Data Structures',
                'IS 202 - Database Management Systems',
                'IS 203 - Systems Analysis and Design',
                'IS 204 - Business Process Management',
                'IS 205 - Web Development',
                'IS 206 - Enterprise Architecture',
            ],
            '3rd Year' => [
                'IS 301 - Enterprise Systems',
                'IS 302 - IT Project Management',
                'IS 303 - Business Intelligence',
                'IS 304 - Information Systems Security',
                'IS 305 - Systems Integration',
                'IS 306 - IS Research 1',
            ],
            '4th Year' => [
                'IS 401 - Strategic Information Systems',
                'IS 402 - IS Planning and Management',
                'IS 403 - IS Research 2',
                'IS 404 - Enterprise Resource Planning',
                'IS 405 - Information Systems Practicum',
            ],
        ]
    ),

    'Bachelor of Library and Information Science' => $makeUndergraduate(
        'College of Computing Education (CCE)',
        'LIS',
        [
            '1st Year' => [
                'LIS 101 - Introduction to Library and Information Science',
                'LIS 102 - Organization of Information',
                'LIS 103 - Information Sources and Services',
                'LIS 104 - Foundations of Library Science',
            ],
            '2nd Year' => [
                'LIS 201 - Cataloging and Classification',
                'LIS 202 - Reference and Information Services',
                'LIS 203 - Collection Development',
                'LIS 204 - Information Technology in Libraries',
                'LIS 205 - Library Management',
                'LIS 206 - Indexing and Abstracting',
            ],
            '3rd Year' => [
                'LIS 301 - Digital Libraries',
                'LIS 302 - Information Retrieval Systems',
                'LIS 303 - Records Management',
                'LIS 304 - Archives Administration',
                'LIS 305 - Research Methods in Library Science',
                'LIS 306 - Information Literacy',
            ],
            '4th Year' => [
                'LIS 401 - Advanced Cataloging',
                'LIS 402 - Library Automation',
                'LIS 403 - Knowledge Management',
                'LIS 404 - Library Research',
                'LIS 405 - Library Internship',
            ],
        ]
    ),

    'Bachelor of Science in Entertainment and Multimedia Computing - Game Development' => $makeUndergraduate(
        'College of Computing Education (CCE)',
        'EMC-GD',
        [
            '1st Year' => [
                'EMC 101 - Introduction to Entertainment Computing',
                'EMC 102 - Fundamentals of Programming',
                'EMC 103 - Digital Arts',
                'EMC 104 - Game Design Fundamentals',
                'EMC 105 - Mathematics for Game Development',
            ],
            '2nd Year' => [
                'GD 201 - Game Programming 1',
                'GD 202 - 2D Game Development',
                'GD 203 - 3D Modeling',
                'GD 204 - Game Mechanics and Design',
                'GD 205 - Object-Oriented Programming',
                'GD 206 - Game Asset Production',
            ],
            '3rd Year' => [
                'GD 301 - Game Programming 2',
                'GD 302 - 3D Game Development',
                'GD 303 - Game Engine Development',
                'GD 304 - Artificial Intelligence for Games',
                'GD 305 - Game Animation',
                'GD 306 - Game Project 1',
            ],
            '4th Year' => [
                'GD 401 - Advanced Game Development',
                'GD 402 - Multiplayer Game Development',
                'GD 403 - Game Testing and Quality Assurance',
                'GD 404 - Game Project 2',
                'GD 405 - Game Industry Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Entertainment and Multimedia Computing - Digital Animation Technology' => $makeUndergraduate(
        'College of Computing Education (CCE)',
        'EMC-DA',
        [
            '1st Year' => [
                'DA 101 - Introduction to Digital Animation',
                'DA 102 - Fundamentals of Drawing',
                'DA 103 - Digital Imaging',
                'DA 104 - Visual Design Principles',
                'DA 105 - Introduction to Multimedia',
            ],
            '2nd Year' => [
                'DA 201 - 2D Animation',
                'DA 202 - 3D Modeling',
                'DA 203 - Digital Illustration',
                'DA 204 - Character Design',
                'DA 205 - Storyboarding',
                'DA 206 - Animation Principles',
            ],
            '3rd Year' => [
                'DA 301 - 3D Animation',
                'DA 302 - Character Rigging',
                'DA 303 - Visual Effects',
                'DA 304 - Motion Graphics',
                'DA 305 - Digital Compositing',
                'DA 306 - Animation Project 1',
            ],
            '4th Year' => [
                'DA 401 - Advanced Animation',
                'DA 402 - Film and Animation Production',
                'DA 403 - Interactive Multimedia',
                'DA 404 - Animation Project 2',
                'DA 405 - Animation Industry Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Multimedia Arts' => $makeUndergraduate(
        'College of Computing Education (CCE)',
        'MMA',
        [
            '1st Year' => [
                'MMA 101 - Introduction to Multimedia Arts',
                'MMA 102 - Drawing Fundamentals',
                'MMA 103 - Digital Imaging',
                'MMA 104 - Visual Design Principles',
                'MMA 105 - Photography Fundamentals',
            ],
            '2nd Year' => [
                'MMA 201 - Graphic Design',
                'MMA 202 - Digital Illustration',
                'MMA 203 - Typography',
                'MMA 204 - Photography and Imaging',
                'MMA 205 - Audio and Video Production',
                'MMA 206 - Web Design',
            ],
            '3rd Year' => [
                'MMA 301 - Motion Graphics',
                'MMA 302 - 2D Animation',
                'MMA 303 - 3D Modeling',
                'MMA 304 - Interactive Media',
                'MMA 305 - Multimedia Production',
                'MMA 306 - Multimedia Project 1',
            ],
            '4th Year' => [
                'MMA 401 - Advanced Multimedia Production',
                'MMA 402 - Digital Film Production',
                'MMA 403 - Multimedia Portfolio Development',
                'MMA 404 - Multimedia Project 2',
                'MMA 405 - Multimedia Internship',
            ],
        ]
    ),

    // COLLEGE OF CRIMINAL JUSTICE EDUCATION (CCJE)

    'Bachelor of Science in Criminology' => $makeUndergraduate(
        'College of Criminal Justice Education (CCJE)',
        'CRIM',
        [
            '1st Year' => [
                'CRIM 101 - Introduction to Criminology',
                'CRIM 102 - Philippine Criminal Justice System',
                'CRIM 103 - Introduction to Law Enforcement',
                'CRIM 104 - Fundamentals of Criminal Law',
                'CRIM 105 - Crime Detection and Investigation',
            ],
            '2nd Year' => [
                'CRIM 201 - Criminal Jurisprudence',
                'CRIM 202 - Law Enforcement Administration',
                'CRIM 203 - Criminalistics',
                'CRIM 204 - Correctional Administration',
                'CRIM 205 - Juvenile Delinquency',
                'CRIM 206 - Forensic Photography',
            ],
            '3rd Year' => [
                'CRIM 301 - Crime Investigation',
                'CRIM 302 - Forensic Science',
                'CRIM 303 - Police Organization and Administration',
                'CRIM 304 - Victimology',
                'CRIM 305 - Criminal Sociology',
                'CRIM 306 - Research Methods in Criminology',
            ],
            '4th Year' => [
                'CRIM 401 - Advanced Criminal Investigation',
                'CRIM 402 - Traffic Management and Accident Investigation',
                'CRIM 403 - Crime Prevention and Control',
                'CRIM 404 - Criminological Research',
                'CRIM 405 - Criminology Internship',
                'CRIM 406 - Law Enforcement Practicum',
            ],
        ]
    ),

    // COLLEGE OF ENGINEERING EDUCATION (CEE)

    'Bachelor of Science in Chemical Engineering' => $makeUndergraduate(
        'College of Engineering Education (CEE)',
        'CHE',
        [
            '1st Year' => [
                'CHE 101 - General Chemistry',
                'CHE 102 - Engineering Mathematics',
                'CHE 103 - Engineering Drawing',
                'CHE 104 - Introduction to Chemical Engineering',
                'CHE 105 - Physics for Engineers',
            ],
            '2nd Year' => [
                'CHE 201 - Organic Chemistry',
                'CHE 202 - Physical Chemistry',
                'CHE 203 - Chemical Engineering Thermodynamics',
                'CHE 204 - Material and Energy Balances',
                'CHE 205 - Fluid Mechanics',
                'CHE 206 - Engineering Mechanics',
            ],
            '3rd Year' => [
                'CHE 301 - Heat and Mass Transfer',
                'CHE 302 - Chemical Reaction Engineering',
                'CHE 303 - Separation Processes',
                'CHE 304 - Process Control',
                'CHE 305 - Chemical Engineering Laboratory',
                'CHE 306 - Chemical Engineering Design',
            ],
            '4th Year' => [
                'CHE 401 - Process Equipment Design',
                'CHE 402 - Plant Design',
                'CHE 403 - Process Safety Management',
                'CHE 404 - Chemical Engineering Research',
                'CHE 405 - Chemical Engineering Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Civil Engineering' => $makeUndergraduate(
        'College of Engineering Education (CEE)',
        'CE',
        [
            '1st Year' => [
                'CE 101 - Engineering Mathematics',
                'CE 102 - Engineering Drawing',
                'CE 103 - Engineering Mechanics',
                'CE 104 - Introduction to Civil Engineering',
                'CE 105 - General Physics',
            ],
            '2nd Year' => [
                'CE 201 - Surveying',
                'CE 202 - Strength of Materials',
                'CE 203 - Fluid Mechanics',
                'CE 204 - Engineering Geology',
                'CE 205 - Structural Theory',
                'CE 206 - Construction Materials',
            ],
            '3rd Year' => [
                'CE 301 - Reinforced Concrete Design',
                'CE 302 - Steel Design',
                'CE 303 - Geotechnical Engineering',
                'CE 304 - Hydraulics',
                'CE 305 - Transportation Engineering',
                'CE 306 - Construction Engineering',
            ],
            '4th Year' => [
                'CE 401 - Foundation Engineering',
                'CE 402 - Highway Engineering',
                'CE 403 - Structural Design',
                'CE 404 - Water Resources Engineering',
                'CE 405 - Civil Engineering Research',
                'CE 406 - Civil Engineering Internship',
            ],
        ]
    ),

    'Bachelor of Science in Computer Engineering' => $makeUndergraduate(
        'College of Engineering Education (CEE)',
        'CPE',
        [
            '1st Year' => [
                'CPE 101 - Introduction to Computer Engineering',
                'CPE 102 - Programming Fundamentals',
                'CPE 103 - Engineering Mathematics',
                'CPE 104 - Computer Fundamentals',
                'CPE 105 - Basic Electronics',
            ],
            '2nd Year' => [
                'CPE 201 - Digital Logic Design',
                'CPE 202 - Data Structures',
                'CPE 203 - Computer Organization',
                'CPE 204 - Circuit Analysis',
                'CPE 205 - Object-Oriented Programming',
                'CPE 206 - Electronics 1',
            ],
            '3rd Year' => [
                'CPE 301 - Microprocessors',
                'CPE 302 - Computer Architecture',
                'CPE 303 - Operating Systems',
                'CPE 304 - Embedded Systems',
                'CPE 305 - Computer Networks',
                'CPE 306 - Software Engineering',
            ],
            '4th Year' => [
                'CPE 401 - Digital Signal Processing',
                'CPE 402 - Computer Systems Design',
                'CPE 403 - Robotics and Automation',
                'CPE 404 - Computer Engineering Research',
                'CPE 405 - Computer Engineering Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Electrical Engineering' => $makeUndergraduate(
        'College of Engineering Education (CEE)',
        'EE',
        [
            '1st Year' => [
                'EE 101 - Introduction to Electrical Engineering',
                'EE 102 - Engineering Mathematics',
                'EE 103 - Engineering Drawing',
                'EE 104 - General Physics',
                'EE 105 - Basic Electrical Circuits',
            ],
            '2nd Year' => [
                'EE 201 - Circuit Analysis',
                'EE 202 - Electrical Materials',
                'EE 203 - Electromagnetics',
                'EE 204 - Electronics 1',
                'EE 205 - Electrical Measurements',
                'EE 206 - Engineering Mechanics',
            ],
            '3rd Year' => [
                'EE 301 - Electrical Machines',
                'EE 302 - Power Systems',
                'EE 303 - Electronics 2',
                'EE 304 - Electrical Transmission and Distribution',
                'EE 305 - Control Systems',
                'EE 306 - Electrical Design',
            ],
            '4th Year' => [
                'EE 401 - Power Plant Engineering',
                'EE 402 - Industrial Electronics',
                'EE 403 - Electrical Safety',
                'EE 404 - Electrical Engineering Research',
                'EE 405 - Electrical Engineering Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Electronics Engineering' => $makeUndergraduate(
        'College of Engineering Education (CEE)',
        'ECE',
        [
            '1st Year' => [
                'ECE 101 - Introduction to Electronics Engineering',
                'ECE 102 - Engineering Mathematics',
                'ECE 103 - General Physics',
                'ECE 104 - Basic Electronics',
                'ECE 105 - Engineering Drawing',
            ],
            '2nd Year' => [
                'ECE 201 - Circuit Analysis',
                'ECE 202 - Electronic Devices and Circuits',
                'ECE 203 - Digital Logic Design',
                'ECE 204 - Signals and Systems',
                'ECE 205 - Electromagnetics',
                'ECE 206 - Electrical Measurements',
            ],
            '3rd Year' => [
                'ECE 301 - Microprocessors and Microcontrollers',
                'ECE 302 - Communication Systems',
                'ECE 303 - Control Systems',
                'ECE 304 - Digital Signal Processing',
                'ECE 305 - Semiconductor Devices',
                'ECE 306 - Electronics Design',
            ],
            '4th Year' => [
                'ECE 401 - Wireless Communications',
                'ECE 402 - Embedded Systems Design',
                'ECE 403 - Advanced Electronics',
                'ECE 404 - Electronics Engineering Research',
                'ECE 405 - Electronics Engineering Practicum',
            ],
        ]
    ),

    'Bachelor of Science in Mechanical Engineering' => $makeUndergraduate(
        'College of Engineering Education (CEE)',
        'ME',
        [
            '1st Year' => [
                'ME 101 - Introduction to Mechanical Engineering',
                'ME 102 - Engineering Mathematics',
                'ME 103 - Engineering Drawing',
                'ME 104 - General Physics',
                'ME 105 - Engineering Mechanics',
            ],
            '2nd Year' => [
                'ME 201 - Thermodynamics 1',
                'ME 202 - Mechanics of Materials',
                'ME 203 - Fluid Mechanics',
                'ME 204 - Machine Design',
                'ME 205 - Materials Science',
                'ME 206 - Manufacturing Processes',
            ],
            '3rd Year' => [
                'ME 301 - Thermodynamics 2',
                'ME 302 - Heat Transfer',
                'ME 303 - Machine Elements',
                'ME 304 - Mechanical Vibrations',
                'ME 305 - Fluid Machinery',
                'ME 306 - Industrial Engineering',
            ],
            '4th Year' => [
                'ME 401 - Power Plant Engineering',
                'ME 402 - Refrigeration and Air Conditioning',
                'ME 403 - Mechanical Systems Design',
                'ME 404 - Mechanical Engineering Research',
                'ME 405 - Mechanical Engineering Practicum',
            ],
        ]
    ),

    // COLLEGE OF HOSPITALITY EDUCATION (CHE)

    'Bachelor of Science in Hospitality Management' => $makeUndergraduate(
        'College of Hospitality Education (CHE)',
        'HM',
        [
            '1st Year' => [
                'HM 101 - Introduction to Hospitality Management',
                'HM 102 - Fundamentals of Food Service',
                'HM 103 - Basic Food Preparation',
                'HM 104 - Hospitality Industry Operations',
                'HM 105 - Front Office Operations',
            ],
            '2nd Year' => [
                'HM 201 - Food and Beverage Service',
                'HM 202 - Housekeeping Operations',
                'HM 203 - Culinary Arts',
                'HM 204 - Hospitality Marketing',
                'HM 205 - Food Safety and Sanitation',
                'HM 206 - Hospitality Accounting',
            ],
            '3rd Year' => [
                'HM 301 - Hotel Operations Management',
                'HM 302 - Restaurant Management',
                'HM 303 - Event Management',
                'HM 304 - Hospitality Human Resource Management',
                'HM 305 - Hospitality Facilities Management',
                'HM 306 - Hospitality Entrepreneurship',
            ],
            '4th Year' => [
                'HM 401 - Strategic Hospitality Management',
                'HM 402 - Hospitality Quality Management',
                'HM 403 - Hospitality Research',
                'HM 404 - Hospitality Practicum',
                'HM 405 - Professional Internship',
            ],
        ]
    ),

    'Bachelor of Science in Tourism Management' => $makeUndergraduate(
        'College of Hospitality Education (CHE)',
        'TM',
        [
            '1st Year' => [
                'TM 101 - Introduction to Tourism',
                'TM 102 - Tourism Geography',
                'TM 103 - Tourism Industry Fundamentals',
                'TM 104 - Philippine Tourism',
                'TM 105 - Travel and Tour Operations',
            ],
            '2nd Year' => [
                'TM 201 - Tourism Planning and Development',
                'TM 202 - Tour Guiding Techniques',
                'TM 203 - Travel Agency Management',
                'TM 204 - Tourism Marketing',
                'TM 205 - Tourism Transportation',
                'TM 206 - Cultural Heritage Tourism',
            ],
            '3rd Year' => [
                'TM 301 - Sustainable Tourism',
                'TM 302 - Ecotourism Management',
                'TM 303 - Tourism Economics',
                'TM 304 - Events Management',
                'TM 305 - Destination Management',
                'TM 306 - Tourism Research',
            ],
            '4th Year' => [
                'TM 401 - Tourism Policy and Planning',
                'TM 402 - International Tourism Management',
                'TM 403 - Tourism Entrepreneurship',
                'TM 404 - Tourism Research Project',
                'TM 405 - Tourism Practicum',
            ],
        ]
    ),

    // COLLEGE OF HEALTH SCIENCES EDUCATION (CHSE)

    'Bachelor of Science in Nursing' => $makeUndergraduate(
        'College of Health Sciences Education (CHSE)',
        'NURS',
        [
            '1st Year' => [
                'NURS 101 - Fundamentals of Nursing',
                'NURS 102 - Anatomy and Physiology',
                'NURS 103 - Health Assessment',
                'NURS 104 - Nursing Informatics',
                'NURS 105 - Biochemistry',
            ],
            '2nd Year' => [
                'NURS 201 - Nursing Practice 1',
                'NURS 202 - Pharmacology',
                'NURS 203 - Pathophysiology',
                'NURS 204 - Community Health Nursing',
                'NURS 205 - Nutrition and Diet Therapy',
                'NURS 206 - Nursing Research 1',
            ],
            '3rd Year' => [
                'NURS 301 - Maternal and Child Nursing',
                'NURS 302 - Medical-Surgical Nursing 1',
                'NURS 303 - Psychiatric Nursing',
                'NURS 304 - Nursing Leadership and Management',
                'NURS 305 - Nursing Research 2',
                'NURS 306 - Clinical Nursing Practice',
            ],
            '4th Year' => [
                'NURS 401 - Medical-Surgical Nursing 2',
                'NURS 402 - Critical Care Nursing',
                'NURS 403 - Nursing Administration',
                'NURS 404 - Nursing Ethics and Jurisprudence',
                'NURS 405 - Comprehensive Nursing Practicum',
                'NURS 406 - Nursing Internship',
            ],
        ]
    ),

    // COLLEGE OF TEACHER EDUCATION (CTE)

    'Bachelor of Elementary Education' => $makeUndergraduate(
        'College of Teacher Education (CTE)',
        'BEEd',
        [
            '1st Year' => [
                'BEEd 101 - The Child and Adolescent Learner',
                'BEEd 102 - The Teaching Profession',
                'BEEd 103 - Facilitating Learner-Centered Teaching',
                'BEEd 104 - Foundations of Education',
                'BEEd 105 - Child Development',
            ],
            '2nd Year' => [
                'BEEd 201 - Teaching Mathematics in Elementary Grades',
                'BEEd 202 - Teaching Science in Elementary Grades',
                'BEEd 203 - Teaching English in Elementary Grades',
                'BEEd 204 - Teaching Filipino in Elementary Grades',
                'BEEd 205 - Assessment of Learning 1',
                'BEEd 206 - Educational Technology',
            ],
            '3rd Year' => [
                'BEEd 301 - Teaching Social Studies in Elementary Grades',
                'BEEd 302 - Teaching Arts and Physical Education',
                'BEEd 303 - Curriculum Development',
                'BEEd 304 - Assessment of Learning 2',
                'BEEd 305 - Inclusive Education',
                'BEEd 306 - Research in Education',
            ],
            '4th Year' => [
                'BEEd 401 - Principles of Teaching',
                'BEEd 402 - Classroom Management',
                'BEEd 403 - Teaching Internship',
                'BEEd 404 - Action Research',
                'BEEd 405 - Field Study',
            ],
        ]
    ),

    'Bachelor of Secondary Education' => $makeUndergraduate(
        'College of Teacher Education (CTE)',
        'BSEd',
        [
            '1st Year' => [
                'BSEd 101 - The Child and Adolescent Learner',
                'BSEd 102 - The Teaching Profession',
                'BSEd 103 - Foundations of Education',
                'BSEd 104 - Facilitating Learner-Centered Teaching',
                'BSEd 105 - Educational Psychology',
            ],
            '2nd Year' => [
                'BSEd 201 - Curriculum Development',
                'BSEd 202 - Assessment of Learning 1',
                'BSEd 203 - Educational Technology',
                'BSEd 204 - Principles of Teaching',
                'BSEd 205 - Inclusive Education',
                'BSEd 206 - Teaching Strategies',
            ],
            '3rd Year' => [
                'BSEd 301 - Assessment of Learning 2',
                'BSEd 302 - Classroom Management',
                'BSEd 303 - Instructional Materials Development',
                'BSEd 304 - Research in Education',
                'BSEd 305 - Teaching Internship Preparation',
            ],
            '4th Year' => [
                'BSEd 401 - Advanced Teaching Strategies',
                'BSEd 402 - Action Research',
                'BSEd 403 - Field Study',
                'BSEd 404 - Teaching Internship',
                'BSEd 405 - Professional Education Seminar',
            ],
        ]
    ),

    // COLLEGE OF LEGAL EDUCATION (CLE)

    'Juris Doctor' => $makeGraduate(
        'College of Legal Education (CLE)',
        [
            'JD 101 - Persons and Family Relations',
            'JD 102 - Constitutional Law 1',
            'JD 103 - Criminal Law 1',
            'JD 104 - Legal Research and Writing',
            'JD 105 - Statutory Construction',
            'JD 201 - Obligations and Contracts',
            'JD 202 - Constitutional Law 2',
            'JD 203 - Criminal Law 2',
            'JD 204 - Property and Land Law',
            'JD 205 - Administrative Law',
            'JD 301 - Civil Procedure 1',
            'JD 302 - Criminal Procedure',
            'JD 303 - Evidence',
            'JD 304 - Labor Law',
            'JD 305 - Taxation Law',
            'JD 401 - Civil Procedure 2',
            'JD 402 - Corporation Law',
            'JD 403 - Commercial Law',
            'JD 404 - Legal Ethics and Practical Exercises',
            'JD 405 - Clinical Legal Education',
            'JD 406 - Trial Techniques',
        ]
    ),

    // PROFESSIONAL SCHOOLS (PS)

    'Doctor in Business Administration' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'DBA 101 - Advanced Management Theory',
            'DBA 102 - Strategic Leadership',
            'DBA 103 - Advanced Business Research Methods',
            'DBA 104 - Managerial Economics',
            'DBA 201 - Corporate Governance',
            'DBA 202 - Strategic Management',
            'DBA 203 - Organizational Development',
            'DBA 204 - Financial Strategy',
            'DBA 301 - Advanced Quantitative Research',
            'DBA 302 - Business Innovation and Entrepreneurship',
            'DBA 303 - Global Business Strategy',
            'DBA 304 - Dissertation Seminar',
            'DBA 401 - Doctoral Dissertation',
        ]
    ),

    'Doctor in Public Administration' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'DPA 101 - Advanced Public Administration Theory',
            'DPA 102 - Public Policy Analysis',
            'DPA 103 - Advanced Research Methods',
            'DPA 104 - Public Sector Economics',
            'DPA 201 - Public Organization and Management',
            'DPA 202 - Governance and Development',
            'DPA 203 - Public Financial Administration',
            'DPA 204 - Human Resource Management in Government',
            'DPA 301 - Strategic Public Management',
            'DPA 302 - Local Government Administration',
            'DPA 303 - Public Sector Leadership',
            'DPA 304 - Dissertation Seminar',
            'DPA 401 - Doctoral Dissertation',
        ]
    ),

    'Doctor of Education in Educational Management' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'EdD 101 - Advanced Educational Leadership',
            'EdD 102 - Philosophy of Education',
            'EdD 103 - Advanced Research Methods',
            'EdD 104 - Educational Policy and Governance',
            'EdD 201 - Strategic Educational Management',
            'EdD 202 - Curriculum Leadership',
            'EdD 203 - Educational Planning and Development',
            'EdD 204 - Human Resource Management in Education',
            'EdD 301 - Educational Assessment and Evaluation',
            'EdD 302 - Institutional Quality Assurance',
            'EdD 303 - Advanced Statistics in Education',
            'EdD 304 - Dissertation Seminar',
            'EdD 401 - Doctoral Dissertation',
        ]
    ),

    'Master in Engineering - Civil Engineering' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MEng 101 - Advanced Engineering Mathematics',
            'MEng 102 - Advanced Structural Analysis',
            'MEng 103 - Advanced Construction Materials',
            'MEng 104 - Engineering Research Methods',
            'MEng 201 - Advanced Geotechnical Engineering',
            'MEng 202 - Advanced Reinforced Concrete Design',
            'MEng 203 - Advanced Transportation Engineering',
            'MEng 204 - Advanced Water Resources Engineering',
            'MEng 301 - Construction Project Management',
            'MEng 302 - Advanced Structural Design',
            'MEng 303 - Engineering Systems Optimization',
            'MEng 304 - Engineering Research Project',
        ]
    ),

    'Master in Environmental Planning' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MEP 101 - Environmental Planning Theory',
            'MEP 102 - Environmental Policy and Governance',
            'MEP 103 - Research Methods in Environmental Planning',
            'MEP 104 - Environmental Economics',
            'MEP 201 - Land Use Planning',
            'MEP 202 - Urban and Regional Planning',
            'MEP 203 - Environmental Impact Assessment',
            'MEP 204 - Natural Resource Planning',
            'MEP 301 - Climate Change Adaptation Planning',
            'MEP 302 - Sustainable Development Planning',
            'MEP 303 - Environmental Management Systems',
            'MEP 304 - Environmental Planning Research',
        ]
    ),

    'Master in Information Technology' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MIT 101 - Advanced Information Technology',
            'MIT 102 - Advanced Database Management',
            'MIT 103 - Research Methods in Information Technology',
            'MIT 104 - Advanced Systems Analysis and Design',
            'MIT 201 - Enterprise Information Systems',
            'MIT 202 - Advanced Software Engineering',
            'MIT 203 - Information Security Management',
            'MIT 204 - IT Project Management',
            'MIT 301 - Cloud Computing and Infrastructure',
            'MIT 302 - Data Analytics and Business Intelligence',
            'MIT 303 - Emerging Technologies',
            'MIT 304 - IT Research Project',
        ]
    ),

    'Master in International Tourism and Hospitality Management' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MITHM 101 - Advanced Tourism and Hospitality Management',
            'MITHM 102 - International Tourism Systems',
            'MITHM 103 - Research Methods in Tourism',
            'MITHM 104 - Tourism Policy and Governance',
            'MITHM 201 - Sustainable Tourism Development',
            'MITHM 202 - Strategic Hospitality Management',
            'MITHM 203 - International Hospitality Marketing',
            'MITHM 204 - Tourism Economics',
            'MITHM 301 - Global Tourism Trends',
            'MITHM 302 - Tourism Planning and Development',
            'MITHM 303 - Hospitality Innovation',
            'MITHM 304 - Graduate Research Project',
        ]
    ),

    'Master in Library and Information Science' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MLIS 101 - Advanced Information Organization',
            'MLIS 102 - Advanced Information Sources and Services',
            'MLIS 103 - Research Methods in Library Science',
            'MLIS 104 - Information Policy',
            'MLIS 201 - Digital Libraries Management',
            'MLIS 202 - Advanced Cataloging and Classification',
            'MLIS 203 - Records and Archives Management',
            'MLIS 204 - Knowledge Management',
            'MLIS 301 - Information Systems Management',
            'MLIS 302 - Digital Preservation',
            'MLIS 303 - Advanced Information Retrieval',
            'MLIS 304 - Graduate Research Project',
        ]
    ),

    'Master in Public Administration' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MPA 101 - Advanced Public Administration',
            'MPA 102 - Public Policy Analysis',
            'MPA 103 - Research Methods in Public Administration',
            'MPA 104 - Public Financial Management',
            'MPA 201 - Local Governance and Administration',
            'MPA 202 - Public Personnel Administration',
            'MPA 203 - Development Administration',
            'MPA 204 - Public Organization Management',
            'MPA 301 - Strategic Public Management',
            'MPA 302 - Program Planning and Evaluation',
            'MPA 303 - Ethics and Accountability in Government',
            'MPA 304 - Graduate Research Project',
        ]
    ),

    'Master of Arts in Communication' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAC 101 - Advanced Communication Theory',
            'MAC 102 - Communication Research Methods',
            'MAC 103 - Media and Society',
            'MAC 104 - Communication Ethics',
            'MAC 201 - Development Communication',
            'MAC 202 - Strategic Communication',
            'MAC 203 - Digital Media Studies',
            'MAC 204 - Organizational Communication',
            'MAC 301 - Advanced Media Research',
            'MAC 302 - Communication Policy',
            'MAC 303 - Media Management',
            'MAC 304 - Graduate Thesis',
        ]
    ),

    'Master of Arts in Education - Educational Management' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAEd-EM 101 - Foundations of Educational Management',
            'MAEd-EM 102 - Educational Leadership',
            'MAEd-EM 103 - Research Methods in Education',
            'MAEd-EM 104 - Educational Planning',
            'MAEd-EM 201 - School Administration',
            'MAEd-EM 202 - Curriculum Management',
            'MAEd-EM 203 - Human Resource Management in Education',
            'MAEd-EM 204 - Educational Supervision',
            'MAEd-EM 301 - Educational Policy Development',
            'MAEd-EM 302 - Quality Assurance in Education',
            'MAEd-EM 303 - Educational Assessment',
            'MAEd-EM 304 - Graduate Thesis',
        ]
    ),

    'Master of Arts in Education - Physical Education' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAEd-PE 101 - Advanced Foundations of Physical Education',
            'MAEd-PE 102 - Exercise Physiology',
            'MAEd-PE 103 - Research Methods in Physical Education',
            'MAEd-PE 104 - Sports Psychology',
            'MAEd-PE 201 - Advanced Sports Coaching',
            'MAEd-PE 202 - Sports Management',
            'MAEd-PE 203 - Physical Fitness Assessment',
            'MAEd-PE 204 - Curriculum Development in Physical Education',
            'MAEd-PE 301 - Sports Science',
            'MAEd-PE 302 - Advanced Exercise Programming',
            'MAEd-PE 303 - Physical Education Research',
            'MAEd-PE 304 - Graduate Thesis',
        ]
    ),

    'Master of Arts in Education - Teaching English' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAEd-TE 101 - Advanced English Linguistics',
            'MAEd-TE 102 - Language Acquisition',
            'MAEd-TE 103 - Research Methods in Language Education',
            'MAEd-TE 104 - Advanced English Grammar',
            'MAEd-TE 201 - English Language Teaching Methodologies',
            'MAEd-TE 202 - Literature and Language Teaching',
            'MAEd-TE 203 - Language Assessment',
            'MAEd-TE 204 - Curriculum Development in English',
            'MAEd-TE 301 - Applied Linguistics',
            'MAEd-TE 302 - Advanced Language Assessment',
            'MAEd-TE 303 - English Education Research',
            'MAEd-TE 304 - Graduate Thesis',
        ]
    ),

    'Master of Arts in Education - Teaching Filipino' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAEd-TF 101 - Advanced Filipino Linguistics',
            'MAEd-TF 102 - Pananaliksik sa Wika at Panitikan',
            'MAEd-TF 103 - Research Methods in Filipino Education',
            'MAEd-TF 104 - Advanced Filipino Grammar',
            'MAEd-TF 201 - Pagtuturo ng Filipino',
            'MAEd-TF 202 - Panitikan ng Pilipinas',
            'MAEd-TF 203 - Pagtataya sa Pagkatuto ng Filipino',
            'MAEd-TF 204 - Kurikulum sa Filipino',
            'MAEd-TF 301 - Sosyolingguwistika',
            'MAEd-TF 302 - Pananaliksik sa Edukasyong Filipino',
            'MAEd-TF 303 - Pagsusuri ng Panitikan',
            'MAEd-TF 304 - Graduate Thesis',
        ]
    ),

    'Master of Arts in Education - Teaching Mathematics' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAEd-TM 101 - Advanced Mathematics Education',
            'MAEd-TM 102 - Foundations of Mathematics',
            'MAEd-TM 103 - Research Methods in Mathematics Education',
            'MAEd-TM 104 - Advanced Mathematical Statistics',
            'MAEd-TM 201 - Advanced Algebra and Analysis',
            'MAEd-TM 202 - Mathematics Curriculum Development',
            'MAEd-TM 203 - Mathematics Assessment',
            'MAEd-TM 204 - Technology in Mathematics Education',
            'MAEd-TM 301 - Advanced Problem Solving',
            'MAEd-TM 302 - Mathematics Teaching Strategies',
            'MAEd-TM 303 - Mathematics Education Research',
            'MAEd-TM 304 - Graduate Thesis',
        ]
    ),

    'Master of Arts in Education - Teaching Science' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAEd-TS 101 - Advanced Science Education',
            'MAEd-TS 102 - Philosophy of Science',
            'MAEd-TS 103 - Research Methods in Science Education',
            'MAEd-TS 104 - Advanced Scientific Inquiry',
            'MAEd-TS 201 - Science Curriculum Development',
            'MAEd-TS 202 - Science Teaching Strategies',
            'MAEd-TS 203 - Assessment in Science Education',
            'MAEd-TS 204 - Environmental Science Education',
            'MAEd-TS 301 - Advanced Science Laboratory Methods',
            'MAEd-TS 302 - Technology in Science Education',
            'MAEd-TS 303 - Science Education Research',
            'MAEd-TS 304 - Graduate Thesis',
        ]
    ),

    'Master of Arts in Education - Teaching Social Studies' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAEd-TSS 101 - Advanced Social Studies Education',
            'MAEd-TSS 102 - Contemporary Social Issues',
            'MAEd-TSS 103 - Research Methods in Social Studies',
            'MAEd-TSS 104 - Advanced Philippine History',
            'MAEd-TSS 201 - Social Science Curriculum Development',
            'MAEd-TSS 202 - Political and Economic Education',
            'MAEd-TSS 203 - Teaching World History',
            'MAEd-TSS 204 - Assessment in Social Studies',
            'MAEd-TSS 301 - Global Citizenship Education',
            'MAEd-TSS 302 - Social Studies Teaching Strategies',
            'MAEd-TSS 303 - Social Studies Research',
            'MAEd-TSS 304 - Graduate Thesis',
        ]
    ),

    'Master of Arts in Education - Technology and Livelihood Education' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MAEd-TLE 101 - Advanced Technology and Livelihood Education',
            'MAEd-TLE 102 - Technical Vocational Education',
            'MAEd-TLE 103 - Research Methods in TLE',
            'MAEd-TLE 104 - Instructional Technology',
            'MAEd-TLE 201 - Curriculum Development in TLE',
            'MAEd-TLE 202 - Skills Training and Assessment',
            'MAEd-TLE 203 - Entrepreneurship Education',
            'MAEd-TLE 204 - Educational Technology Applications',
            'MAEd-TLE 301 - Advanced Technical Instruction',
            'MAEd-TLE 302 - Technology Integration in Education',
            'MAEd-TLE 303 - TLE Research Project',
            'MAEd-TLE 304 - Graduate Thesis',
        ]
    ),

    'Master of Science in Criminal Justice' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MSCJ 101 - Advanced Criminological Theory',
            'MSCJ 102 - Criminal Justice Administration',
            'MSCJ 103 - Research Methods in Criminal Justice',
            'MSCJ 104 - Advanced Criminal Law',
            'MSCJ 201 - Advanced Criminal Investigation',
            'MSCJ 202 - Forensic Science and Technology',
            'MSCJ 203 - Correctional Administration',
            'MSCJ 204 - Criminal Justice Policy',
            'MSCJ 301 - Crime Analysis and Prevention',
            'MSCJ 302 - Advanced Law Enforcement Management',
            'MSCJ 303 - Criminal Justice Research',
            'MSCJ 304 - Graduate Thesis',
        ]
    ),

    'Master of Science in Psychology - Clinical Psychology' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MSP-CP 101 - Advanced Clinical Psychology',
            'MSP-CP 102 - Advanced Psychopathology',
            'MSP-CP 103 - Psychological Assessment',
            'MSP-CP 104 - Research Methods in Clinical Psychology',
            'MSP-CP 201 - Advanced Psychotherapy',
            'MSP-CP 202 - Clinical Interviewing',
            'MSP-CP 203 - Psychological Testing and Evaluation',
            'MSP-CP 204 - Counseling Theories',
            'MSP-CP 301 - Clinical Intervention',
            'MSP-CP 302 - Psychological Diagnosis',
            'MSP-CP 303 - Clinical Psychology Practicum',
            'MSP-CP 304 - Graduate Thesis',
        ]
    ),

    'Master of Science in Social Work - Advanced Social Work Practice' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MSSW-ASWP 101 - Advanced Social Work Theory',
            'MSSW-ASWP 102 - Advanced Social Work Research',
            'MSSW-ASWP 103 - Social Welfare Policy Analysis',
            'MSSW-ASWP 104 - Advanced Human Behavior',
            'MSSW-ASWP 201 - Advanced Clinical Social Work',
            'MSSW-ASWP 202 - Advanced Case Management',
            'MSSW-ASWP 203 - Social Work Intervention',
            'MSSW-ASWP 204 - Community-Based Practice',
            'MSSW-ASWP 301 - Advanced Social Work Leadership',
            'MSSW-ASWP 302 - Social Work Program Evaluation',
            'MSSW-ASWP 303 - Advanced Social Work Practicum',
            'MSSW-ASWP 304 - Graduate Thesis',
        ]
    ),

    'Master of Science in Social Work - Applied Social Practice' => $makeGraduate(
        'Professional Schools (PS)',
        [
            'MSSW-ASP 101 - Foundations of Applied Social Practice',
            'MSSW-ASP 102 - Advanced Social Work Research',
            'MSSW-ASP 103 - Social Welfare Policy',
            'MSSW-ASP 104 - Community Development Theory',
            'MSSW-ASP 201 - Applied Social Work Methods',
            'MSSW-ASP 202 - Community Organizing',
            'MSSW-ASP 203 - Social Program Management',
            'MSSW-ASP 204 - Social Work Intervention',
            'MSSW-ASP 301 - Advanced Community Practice',
            'MSSW-ASP 302 - Social Development Planning',
            'MSSW-ASP 303 - Applied Social Research',
            'MSSW-ASP 304 - Graduate Thesis',
        ]
    ),

];

/*
|--------------------------------------------------------------------------
| Return Configuration
|--------------------------------------------------------------------------
|
| Usage:
|
| config('um_programs')
|
| config('um_programs.Bachelor of Science in Information Technology')
|
| config('um_programs.Bachelor of Science in Information Technology.subjects.1st Year')
|
| Important:
| Do not filter subjects using the students table.
|--------------------------------------------------------------------------
*/

return $programs;
