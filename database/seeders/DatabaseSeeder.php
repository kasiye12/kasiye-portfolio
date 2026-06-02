<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certification;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Kasiye Taye',
            'email' => 'kasiye620@gmail.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);
        
        // Services
        $services = [
            [
                'title' => 'Software Development',
                'description' => 'Custom web applications, ERP systems, and database management solutions using Laravel, ASP.NET, and modern frameworks.',
                'icon' => 'fas fa-code',
                'order' => 1
            ],
            [
                'title' => 'Graphics Design',
                'description' => 'Professional branding, posters, banners, and social media designs using Adobe Photoshop, Illustrator, and InDesign.',
                'icon' => 'fas fa-paint-brush',
                'order' => 2
            ],
            [
                'title' => 'Network Installation & Security',
                'description' => 'Enterprise network design, configuration, cybersecurity implementation, and cloud computing solutions.',
                'icon' => 'fas fa-network-wired',
                'order' => 3
            ],
            [
                'title' => 'CCTV & Security Systems',
                'description' => 'Professional security surveillance systems, IP camera configuration, NVR/DVR setup, and access control systems.',
                'icon' => 'fas fa-video',
                'order' => 4
            ],
            [
                'title' => 'System Administration',
                'description' => 'Server management, system audit, quality management systems, and IT infrastructure maintenance.',
                'icon' => 'fas fa-server',
                'order' => 5
            ],
            [
                'title' => 'IT Support & Maintenance',
                'description' => 'Hardware and software maintenance, office machine maintenance (Copier, Printer, Scanner), and technical support.',
                'icon' => 'fas fa-laptop-code',
                'order' => 6
            ],
        ];
        
        foreach ($services as $service) {
            Service::create($service);
        }
        
        // Skills - Organized by category
        $skills = [
            // Software Development
            ['skill_name' => 'Laravel / PHP', 'category' => 'development', 'percentage' => 85],
            ['skill_name' => 'ASP.NET MVC', 'category' => 'development', 'percentage' => 80],
            ['skill_name' => 'JavaScript / jQuery', 'category' => 'development', 'percentage' => 85],
            ['skill_name' => 'HTML5 / CSS3 / Bootstrap', 'category' => 'development', 'percentage' => 90],
            ['skill_name' => 'SQL / Database Management', 'category' => 'development', 'percentage' => 85],
            ['skill_name' => 'Oracle Database 12C', 'category' => 'development', 'percentage' => 75],
            
            // Graphics Design
            ['skill_name' => 'Adobe Photoshop', 'category' => 'design', 'percentage' => 85],
            ['skill_name' => 'Adobe Illustrator', 'category' => 'design', 'percentage' => 80],
            ['skill_name' => 'Adobe InDesign', 'category' => 'design', 'percentage' => 75],
            
            // Networking & Security
            ['skill_name' => 'Network Design & Configuration', 'category' => 'networking', 'percentage' => 85],
            ['skill_name' => 'Cybersecurity', 'category' => 'networking', 'percentage' => 80],
            ['skill_name' => 'Cloud Computing', 'category' => 'networking', 'percentage' => 75],
            ['skill_name' => 'Information Security (ISO 27001)', 'category' => 'networking', 'percentage' => 85],
            
            // System Administration
            ['skill_name' => 'System Audit', 'category' => 'sysadmin', 'percentage' => 85],
            ['skill_name' => 'Quality Management Systems', 'category' => 'sysadmin', 'percentage' => 80],
            ['skill_name' => 'ISO Standards Implementation', 'category' => 'sysadmin', 'percentage' => 85],
            ['skill_name' => 'Office Machine Maintenance', 'category' => 'sysadmin', 'percentage' => 80],
            ['skill_name' => 'Server Management', 'category' => 'sysadmin', 'percentage' => 80],
            
            // CCTV
            ['skill_name' => 'CCTV Installation', 'category' => 'cctv', 'percentage' => 85],
            ['skill_name' => 'IP Camera Configuration', 'category' => 'cctv', 'percentage' => 80],
            ['skill_name' => 'NVR/DVR Setup', 'category' => 'cctv', 'percentage' => 80],
            ['skill_name' => 'Access Control Systems', 'category' => 'cctv', 'percentage' => 75],
        ];
        
        foreach ($skills as $skill) {
            Skill::create($skill);
        }
        
        // Experience - Updated from CV
        $experiences = [
            [
                'company_name' => 'Alemayehu Ketema General Contractor',
                'position' => 'System Administrator (Head Office)',
                'start_date' => '2025-11-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Managing complex IT systems, ensuring high network availability, safeguarding data integrity, and overseeing critical infrastructure development. Responsible for full-stack troubleshooting capabilities, systems optimization, and technical leadership.'
            ],
            [
                'company_name' => 'TNT Construction And Trading',
                'position' => 'IT Support Specialist',
                'start_date' => '2024-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Providing technical assistance and support to users, ensuring all IT systems function effectively. Strong problem-solving skills, communication abilities, and passion for helping others.'
            ],
            [
                'company_name' => 'Alemayehu Ketema General Contractor',
                'position' => 'Website Administrator',
                'start_date' => '2022-02-01',
                'end_date' => '2024-02-01',
                'is_current' => false,
                'description' => 'Managing and optimizing company website, ensuring seamless user experience, maintaining site performance, and implementing updates aligned with business objectives.'
            ],
            [
                'company_name' => 'Alemayehu Ketema General Contractor',
                'position' => 'Content Manager',
                'start_date' => '2020-03-01',
                'end_date' => '2022-02-01',
                'is_current' => false,
                'description' => 'Leading development and management of content related to ICT initiatives. Creating informative and engaging content showcasing products, services, and industry insights.'
            ],
        ];
        
        foreach ($experiences as $experience) {
            Experience::create($experience);
        }
        
        // Certifications - Updated from CV
        $certifications = [
            ['title' => 'MVC With ASP.NET', 'institution' => 'Professional Training', 'issue_date' => '2023-06-01'],
            ['title' => 'Oracle Database 12C Administrator', 'institution' => 'Oracle', 'issue_date' => '2023-03-01'],
            ['title' => 'Graphics Design', 'institution' => 'Adobe Certified', 'issue_date' => '2023-01-01', 'description' => 'Adobe Photoshop, InDesign, Illustrator'],
            ['title' => 'ISO 9001:2015 - Quality Management System (QMS)', 'institution' => 'ISO', 'issue_date' => '2024-01-15'],
            ['title' => 'ISO 14001:2015 - Environmental Management System (EMS)', 'institution' => 'ISO', 'issue_date' => '2024-01-15'],
            ['title' => 'ISO 45001:2018 - Occupational Health and Safety', 'institution' => 'ISO', 'issue_date' => '2024-01-15'],
            ['title' => 'ISO/IEC 27001:2013 - Information Security Management', 'institution' => 'ISO', 'issue_date' => '2024-01-15'],
            ['title' => 'Internal Audit and Compliance Support', 'institution' => 'Professional Training', 'issue_date' => '2024-02-01'],
            ['title' => 'Managing System Audit', 'institution' => 'Professional Training', 'issue_date' => '2023-10-01'],
            ['title' => 'Quality Management System Development', 'institution' => 'Professional Training', 'issue_date' => '2023-11-01'],
            ['title' => 'Office Machine Maintenance', 'institution' => 'Technical Training', 'issue_date' => '2023-05-01', 'description' => 'Copier, Printer, Scanner Maintenance'],
            ['title' => 'HTML5, CSS, JavaScript, Bootstrap, SQL', 'institution' => 'Web Development', 'issue_date' => '2022-12-01'],
        ];
        
        foreach ($certifications as $cert) {
            Certification::create($cert);
        }
        
        // Sample Projects
        $projects = [
            [
                'title' => 'Enterprise Content Management System',
                'category' => 'Web Application',
                'description' => 'A comprehensive content management system developed for Alemayehu Ketema General Contractor to manage digital content, websites, and online presence effectively.',
                'technologies' => 'Laravel, PHP, MySQL, Bootstrap, JavaScript',
                'completion_date' => '2023-12-15',
                'is_featured' => true
            ],
            [
                'title' => 'Network Security Implementation',
                'category' => 'Network Engineering',
                'description' => 'Enterprise network security implementation including firewall configuration, intrusion detection systems, and security policies aligned with ISO 27001 standards.',
                'technologies' => 'Cisco, Firewall, IDS/IPS, ISO 27001',
                'completion_date' => '2024-02-28',
                'is_featured' => true
            ],
            [
                'title' => 'Quality Management Dashboard',
                'category' => 'Enterprise System',
                'description' => 'Dashboard system for tracking and managing ISO 9001, 14001, 45001 compliance, audit findings, and quality management processes.',
                'technologies' => 'ASP.NET MVC, SQL Server, Bootstrap, Chart.js',
                'completion_date' => '2024-01-20',
                'is_featured' => true
            ],
            [
                'title' => 'CCTV Surveillance Network',
                'category' => 'Security Systems',
                'description' => 'Professional CCTV installation project for commercial building with 32 IP cameras, NVR setup, and remote monitoring capabilities.',
                'technologies' => 'IP Cameras, NVR, Network Configuration, Remote Access',
                'completion_date' => '2023-11-10',
                'is_featured' => false
            ],
            [
                'title' => 'Corporate Website Development',
                'category' => 'Web Development',
                'description' => 'Modern responsive website development for TNT Construction And Trading with company portfolio, project showcase, and contact management.',
                'technologies' => 'Laravel, Bootstrap, JavaScript, MySQL',
                'completion_date' => '2024-03-01',
                'is_featured' => true
            ],
            [
                'title' => 'System Audit Management Tool',
                'category' => 'Enterprise Software',
                'description' => 'Tool for managing and tracking system audits, compliance checks, and internal audit processes for ISO certification maintenance.',
                'technologies' => 'Python, Django, PostgreSQL, Bootstrap',
                'completion_date' => '2024-02-15',
                'is_featured' => false
            ],
        ];
        
        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}