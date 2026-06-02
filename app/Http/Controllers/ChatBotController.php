<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certification;

class ChatBotController extends Controller
{
    public function sendMessage(Request $request)
    {
        $message = strtolower(trim($request->message));
        $response = $this->getBotResponse($message);
        
        return response()->json([
            'response' => $response,
            'status' => 'success'
        ]);
    }
    
    private function getBotResponse($message)
    {
        // Services related
        if (str_contains($message, 'service') || str_contains($message, 'offer') || str_contains($message, 'do you do')) {
            return $this->getServicesResponse();
        }
        
        // Experience related
        if (str_contains($message, 'experience') || str_contains($message, 'work') || str_contains($message, 'job')) {
            return $this->getExperienceResponse();
        }
        
        // Skills related
        if (str_contains($message, 'skill') || str_contains($message, 'know') || str_contains($message, 'technology')) {
            return $this->getSkillsResponse();
        }
        
        // Projects related
        if (str_contains($message, 'project') || str_contains($message, 'portfolio') || str_contains($message, 'work done')) {
            return $this->getProjectsResponse();
        }
        
        // Certifications related
        if (str_contains($message, 'certification') || str_contains($message, 'certificate') || str_contains($message, 'qualified')) {
            return $this->getCertificationsResponse();
        }
        
        // Pricing related
        if (str_contains($message, 'price') || str_contains($message, 'cost') || str_contains($message, 'charge') || str_contains($message, 'fee')) {
            return $this->getPricingResponse();
        }
        
        // Contact related
        if (str_contains($message, 'contact') || str_contains($message, 'reach') || str_contains($message, 'email') || str_contains($message, 'phone')) {
            return $this->getContactResponse();
        }
        
        // CCTV related
        if (str_contains($message, 'cctv') || str_contains($message, 'camera') || str_contains($message, 'security camera')) {
            return $this->getCCTVResponse();
        }
        
        // Networking related
        if (str_contains($message, 'network') || str_contains($message, 'wifi') || str_contains($message, 'internet')) {
            return $this->getNetworkResponse();
        }
        
        // Software development related
        if (str_contains($message, 'software') || str_contains($message, 'website') || str_contains($message, 'web') || str_contains($message, 'app')) {
            return $this->getSoftwareResponse();
        }
        
        // Graphics design related
        if (str_contains($message, 'design') || str_contains($message, 'graphics') || str_contains($message, 'logo') || str_contains($message, 'poster')) {
            return $this->getDesignResponse();
        }
        
        // Hiring related
        if (str_contains($message, 'hire') || str_contains($message, 'available') || str_contains($message, 'freelance')) {
            return $this->getHireResponse();
        }
        
        // Greeting
        if (str_contains($message, 'hi') || str_contains($message, 'hello') || str_contains($message, 'hey') || str_contains($message, 'greeting')) {
            return $this->getGreetingResponse();
        }
        
        // Help
        if (str_contains($message, 'help') || str_contains($message, 'what can you do') || str_contains($message, 'menu')) {
            return $this->getHelpResponse();
        }
        
        // Thanks/Goodbye
        if (str_contains($message, 'thank') || str_contains($message, 'thanks') || str_contains($message, 'goodbye') || str_contains($message, 'bye')) {
            return $this->getGoodbyeResponse();
        }
        
        // Default response
        return $this->getDefaultResponse();
    }
    
    private function getServicesResponse()
    {
        $services = Service::where('is_active', true)->get();
        $serviceList = '';
        foreach ($services as $service) {
            $serviceList .= "• <strong>{$service->title}</strong>: {$service->description}<br>";
        }
        
        if (empty($serviceList)) {
            $serviceList = "• <strong>Software Development</strong>: Custom web applications and ERP solutions<br>
                           • <strong>Graphics Design</strong>: Branding, posters, banners, social media design<br>
                           • <strong>Network Installation</strong>: LAN/WAN design and configuration<br>
                           • <strong>CCTV Installation</strong>: Professional security surveillance systems<br>
                           • <strong>IT Support</strong>: Hardware and software maintenance";
        }
        
        return "I offer the following professional services:<br><br>{$serviceList}<br><br>Each service is tailored to your specific needs. Would you like more details about any of these?";
    }
    
    private function getExperienceResponse()
    {
        $experiences = Experience::latest()->take(3)->get();
        $expList = '';
        foreach ($experiences as $exp) {
            $expList .= "• <strong>{$exp->position}</strong> at {$exp->company_name}<br>";
            $expList .= "  <small>{$exp->start_date->format('M Y')} - " . ($exp->is_current ? 'Present' : $exp->end_date->format('M Y')) . "</small><br>";
        }
        
        if (empty($expList)) {
            $expList = "• <strong>System Administrator</strong> at Alemayehu Ketema General Contractor (2025 - Present)<br>
                        • <strong>IT Support Specialist</strong> at TNT Construction And Trading (2024 - Present)<br>
                        • <strong>Website Administrator</strong> at Alemayehu Ketema General Contractor (2022 - 2024)";
        }
        
        return "Kasiye has over 5+ years of professional experience:<br><br>{$expList}<br><br>He has worked with major companies and delivered successful projects across various domains.";
    }
    
    private function getSkillsResponse()
    {
        $skills = Skill::all()->groupBy('category');
        
        $skillText = "";
        
        if (isset($skills['development']) && $skills['development']->count()) {
            $skillText .= "<strong>💻 Software Development:</strong><br>";
            foreach ($skills['development'] as $skill) {
                $skillText .= "  • {$skill->skill_name}<br>";
            }
            $skillText .= "<br>";
        }
        
        if (isset($skills['design']) && $skills['design']->count()) {
            $skillText .= "<strong>🎨 Graphics Design:</strong><br>";
            foreach ($skills['design'] as $skill) {
                $skillText .= "  • {$skill->skill_name}<br>";
            }
            $skillText .= "<br>";
        }
        
        if (isset($skills['networking']) && $skills['networking']->count()) {
            $skillText .= "<strong>🌐 Networking & Security:</strong><br>";
            foreach ($skills['networking'] as $skill) {
                $skillText .= "  • {$skill->skill_name}<br>";
            }
            $skillText .= "<br>";
        }
        
        if (isset($skills['sysadmin']) && $skills['sysadmin']->count()) {
            $skillText .= "<strong>🖥️ System Administration:</strong><br>";
            foreach ($skills['sysadmin'] as $skill) {
                $skillText .= "  • {$skill->skill_name}<br>";
            }
            $skillText .= "<br>";
        }
        
        if (isset($skills['cctv']) && $skills['cctv']->count()) {
            $skillText .= "<strong>📹 CCTV & Security:</strong><br>";
            foreach ($skills['cctv'] as $skill) {
                $skillText .= "  • {$skill->skill_name}<br>";
            }
            $skillText .= "<br>";
        }
        
        if (empty($skillText)) {
            $skillText = "<strong>💻 Software Development:</strong><br>  • Laravel / PHP<br>  • Python / Django<br>  • JavaScript / React<br>  • MySQL / PostgreSQL<br><br>
                         <strong>🎨 Graphics Design:</strong><br>  • Adobe Photoshop<br>  • Adobe Illustrator<br>  • Adobe InDesign<br><br>
                         <strong>🌐 Networking:</strong><br>  • Network Design & Configuration<br>  • Cybersecurity<br>  • Cloud Computing<br><br>
                         <strong>📹 CCTV & Security:</strong><br>  • CCTV Installation<br>  • IP Camera Configuration<br>  • NVR/DVR Setup";
        }
        
        return "Kasiye has expertise in the following areas:<br><br>{$skillText}Would you like to know more about any specific skill?";
    }
    
    private function getProjectsResponse()
    {
        $projects = Project::latest()->take(5)->get();
        $projectList = '';
        
        foreach ($projects as $project) {
            $projectList .= "• <strong>{$project->title}</strong> - {$project->category}<br>";
            $projectList .= "  <small>Technologies: {$project->technologies}</small><br>";
        }
        
        if (empty($projectList)) {
            $projectList = "• <strong>Leave Management System</strong> - Web Application<br>
                           • <strong>HR Management System</strong> - Enterprise System<br>
                           • <strong>Network Infrastructure Deployment</strong> - Network Engineering<br>
                           • <strong>CCTV Surveillance Network</strong> - Security Systems<br>
                           • <strong>Corporate Website Development</strong> - Web Development";
        }
        
        return "Here are some of Kasiye's recent projects:<br><br>{$projectList}<br><br>Check the <strong>Projects</strong> section on the website for more details and live demos!";
    }
    
    private function getCertificationsResponse()
    {
        $certifications = Certification::latest()->take(8)->get();
        $certList = '';
        
        foreach ($certifications as $cert) {
            $certList .= "• <strong>{$cert->title}</strong> - {$cert->institution}<br>";
        }
        
        if (empty($certList)) {
            $certList = "• <strong>ISO 9001:2015</strong> - Quality Management System<br>
                         • <strong>ISO 14001:2015</strong> - Environmental Management System<br>
                         • <strong>ISO 45001:2018</strong> - Occupational Health & Safety<br>
                         • <strong>ISO/IEC 27001:2013</strong> - Information Security Management<br>
                         • <strong>Oracle Database 12C Administrator</strong><br>
                         • <strong>MVC With ASP.NET</strong><br>
                         • <strong>Graphics Design</strong> - Adobe Suite<br>
                         • <strong>Internal Audit & Compliance Support</strong>";
        }
        
        return "Kasiye holds multiple professional certifications:<br><br>{$certList}<br><br>All certifications are internationally recognized and regularly updated.";
    }
    
    private function getPricingResponse()
    {
        return "💰 <strong>Pricing Information:</strong><br><br>
                Pricing varies based on project requirements, complexity, and timeline.<br><br>
                <strong>For an accurate quote, please:</strong><br>
                • Use the contact form with your project details<br>
                • Email directly at <strong>kasiye620@gmail.com</strong><br>
                • Call at <strong>+251 945393580</strong><br><br>
                I offer competitive rates and a <strong>free initial consultation</strong> to discuss your needs!";
    }
    
    private function getContactResponse()
    {
        return "📞 <strong>Contact Information:</strong><br><br>
                📧 <strong>Email:</strong> kasiye620@gmail.com<br>
                📱 <strong>Phone:</strong> +251 945393580<br>
                💬 <strong>Telegram:</strong> @Kasiye33<br>
                🔗 <strong>LinkedIn:</strong> linkedin.com/in/kasiye16<br>
                💻 <strong>GitHub:</strong> github.com/kasiye12<br>
                🌐 <strong>Website:</strong> kasutechtips.com<br><br>
                Feel free to reach out anytime! I typically respond within 24 hours.";
    }
    
    private function getCCTVResponse()
    {
        return "📹 <strong>CCTV Installation Services:</strong><br><br>
                Yes! Kasiye provides professional CCTV installation including:<br>
                • IP Camera Configuration<br>
                • NVR/DVR Setup<br>
                • Remote Monitoring Setup<br>
                • Access Control Systems<br>
                • Security Camera Installation<br>
                • Video Analytics Setup<br><br>
                All installations come with comprehensive training and 24/7 technical support.<br>
                <strong>Free site survey available!</strong>";
    }
    
    private function getNetworkResponse()
    {
        return "🌐 <strong>Networking Services:</strong><br><br>
                Kasiye offers complete networking solutions:<br>
                • LAN/WAN Design & Configuration<br>
                • Network Security Implementation<br>
                • Wireless Network Setup (WiFi 6/6E)<br>
                • Firewall Configuration<br>
                • VLAN Setup & Management<br>
                • Troubleshooting & Maintenance<br><br>
                All solutions follow industry best practices and ISO standards.";
    }
    
    private function getSoftwareResponse()
    {
        return "💻 <strong>Software Development Services:</strong><br><br>
                Kasiye develops custom software solutions using modern technologies:<br>
                • Web Applications (Laravel, PHP, ASP.NET)<br>
                • Database Management (MySQL, Oracle, PostgreSQL)<br>
                • REST API Development<br>
                • ERP Systems<br>
                • CMS Platforms<br>
                • E-commerce Solutions<br><br>
                Get a <strong>free consultation</strong> for your software needs!";
    }
    
    private function getDesignResponse()
    {
        return "🎨 <strong>Graphics Design Services:</strong><br><br>
                Kasiye creates professional designs including:<br>
                • Brand Identity & Logo Design<br>
                • Social Media Graphics<br>
                • Posters & Banners<br>
                • Business Cards & Flyers<br>
                • Product Packaging<br>
                • UI/UX Design<br>
                • Brochures & Catalogs<br><br>
                Creative, modern, and tailored to your brand identity!";
    }
    
    private function getHireResponse()
    {
        return "✅ <strong>Availability:</strong><br><br>
                Yes! Kasiye is available for:<br>
                • Full-time positions<br>
                • Part-time roles<br>
                • Freelance projects<br>
                • Contract work<br>
                • Remote collaboration<br>
                • On-site (Addis Ababa area)<br><br>
                <strong>Contact me to discuss opportunities!</strong>";
    }
    
    private function getGreetingResponse()
    {
        return "👋 <strong>Hello! I'm KasiBot!</strong><br><br>
                I'm your virtual assistant. I can help you with information about:<br>
                📌 Services offered<br>
                📌 Work experience<br>
                📌 Technical skills<br>
                📌 Portfolio projects<br>
                📌 Certifications<br>
                📌 Pricing & quotes<br>
                📌 Contact information<br><br>
                What would you like to know?";
    }
    
    private function getHelpResponse()
    {
        return "🤖 <strong>KasiBot Help Menu:</strong><br><br>
                You can ask me about:<br><br>
                📌 <strong>Services</strong> - What services are offered<br>
                📌 <strong>Experience</strong> - Work history and background<br>
                📌 <strong>Skills</strong> - Technical expertise<br>
                📌 <strong>Projects</strong> - Portfolio and past work<br>
                📌 <strong>Certifications</strong> - Professional credentials<br>
                📌 <strong>Pricing</strong> - Cost and quotes<br>
                📌 <strong>Contact</strong> - How to reach Kasiye<br>
                📌 <strong>Hire</strong> - Availability for work<br>
                📌 <strong>CCTV</strong> - Security camera installation<br>
                📌 <strong>Network</strong> - Networking services<br><br>
                Just type your question or use the suggestion buttons!";
    }
    
    private function getGoodbyeResponse()
    {
        return "🙏 <strong>You're welcome!</strong><br><br>
                Thank you for chatting with me. Feel free to reach out if you have more questions.<br><br>
                Don't forget to check out the <strong>Contact</strong> section to connect with Kasiye directly.<br><br>
                Have a great day! 👋";
    }
    
    private function getDefaultResponse()
    {
        return "🤔 <strong>I'm not sure I understand.</strong><br><br>
                Could you please rephrase your question?<br><br>
                You can ask me about:<br>
                • Services offered<br>
                • Experience & background<br>
                • Technical skills<br>
                • Projects & portfolio<br>
                • Certifications<br>
                • Pricing & quotes<br>
                • Contact information<br><br>
                Or type <strong>'help'</strong> to see all available options.";
    }
}