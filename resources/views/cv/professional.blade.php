<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kasiye Taye - Professional CV</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', 'Calibri', Arial, sans-serif;
            line-height: 1.5;
            color: #2c3e50;
            background: #f0f2f5;
            padding: 40px;
        }
        
        .cv-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            padding: 50px;
        }
        
        /* Header Section */
        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        
        .contact-line {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 13px;
            color: #34495e;
            margin-top: 10px;
        }
        
        .contact-line span {
            margin: 0 5px;
        }
        
        /* Section Styles */
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 5px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Education */
        .education-item {
            margin-bottom: 15px;
        }
        
        .education-degree {
            font-weight: 700;
            font-size: 15px;
            color: #2c3e50;
        }
        
        .education-school {
            font-size: 13px;
            color: #34495e;
        }
        
        .education-date {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        /* Skills Grid */
        .skills-grid {
            display: flex;
            gap: 40px;
            margin-bottom: 10px;
        }
        
        .skills-column {
            flex: 1;
        }
        
        .skills-category {
            font-weight: 700;
            font-size: 14px;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .skills-list {
            list-style: none;
            padding-left: 0;
        }
        
        .skills-list li {
            font-size: 13px;
            color: #34495e;
            margin-bottom: 5px;
            padding-left: 15px;
            position: relative;
        }
        
        .skills-list li:before {
            content: "•";
            position: absolute;
            left: 0;
            color: #2c3e50;
        }
        
        /* Certificates */
        .certificates-list {
            list-style: none;
            padding-left: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .certificates-list li {
            font-size: 13px;
            color: #34495e;
            padding-left: 15px;
            position: relative;
            width: calc(50% - 8px);
        }
        
        .certificates-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #2c3e50;
        }
        
        /* Experience */
        .experience-item {
            margin-bottom: 20px;
        }
        
        .experience-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            margin-bottom: 5px;
        }
        
        .experience-company {
            font-weight: 700;
            font-size: 15px;
            color: #2c3e50;
        }
        
        .experience-position {
            font-size: 14px;
            color: #34495e;
        }
        
        .experience-date {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .experience-description {
            font-size: 13px;
            color: #34495e;
            line-height: 1.5;
            margin-top: 8px;
            margin-left: 15px;
        }
        
        /* Languages */
        .languages-list {
            list-style: none;
            padding-left: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .languages-list li {
            font-size: 13px;
            color: #34495e;
            padding-left: 15px;
            position: relative;
        }
        
        .languages-list li:before {
            content: "•";
            position: absolute;
            left: 0;
            color: #2c3e50;
        }
        
        /* Interests */
        .interests-list {
            list-style: none;
            padding-left: 0;
        }
        
        .interests-list li {
            font-size: 13px;
            color: #34495e;
            margin-bottom: 8px;
            padding-left: 15px;
            position: relative;
        }
        
        .interests-list li:before {
            content: "▹";
            position: absolute;
            left: 0;
            color: #2c3e50;
        }
        
        .interest-title {
            font-weight: 700;
        }
        
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #ecf0f1;
        }
        
        @media (max-width: 768px) {
            .cv-container {
                padding: 25px;
            }
            .skills-grid {
                flex-direction: column;
                gap: 20px;
            }
            .contact-line {
                flex-direction: column;
                gap: 5px;
                text-align: center;
            }
            .certificates-list li {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="cv-container">
        <!-- Header -->
        <div class="header">
            <h1>KASIYE TAYE</h1>
            <div class="contact-line">
                <span>📧 kasiye620@gmail.com</span>
                <span>📱 0945393580</span>
                <span>📍 Addis Ababa, Ethiopia</span>
                <span>🌐 kasutechtips.com</span>
                <span>🔗 linkedin.com/in/kasiye16</span>
            </div>
        </div>
        
        <!-- EDUCATION -->
        <div class="section">
            <div class="section-title">EDUCATION</div>
            <div class="education-item">
                <div class="education-degree">BSc Degree in Computer Science</div>
                <div class="education-school">Assosa University</div>
                <div class="education-date">2014 – 2017 | Benishangul Gumuz Assosa, Ethiopia</div>
            </div>
        </div>
        
        <!-- SKILLS -->
        <div class="section">
            <div class="section-title">SKILLS</div>
            <div class="skills-grid">
                <div class="skills-column">
                    <div class="skills-category">Technical Skills</div>
                    <ul class="skills-list">
                        <li>Software Development</li>
                        <li>Database Management</li>
                        <li>Networking</li>
                        <li>Cybersecurity</li>
                        <li>Cloud Computing</li>
                    </ul>
                </div>
                <div class="skills-column">
                    <div class="skills-category">Soft Skills</div>
                    <ul class="skills-list">
                        <li>Problem-Solving</li>
                        <li>Teamwork</li>
                        <li>Communication</li>
                        <li>Adaptability</li>
                        <li>Attention to Detail</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- CERTIFICATES -->
        <div class="section">
            <div class="section-title">CERTIFICATES</div>
            <ul class="certificates-list">
                <li>MVC With ASP.NET</li>
                <li>HTML5, CSS, JavaScript, Bootstrap, SQL</li>
                <li>Oracle Database 12C Administrator</li>
                <li>Graphics Design (Adobe Photoshop, InDesign, Illustrator)</li>
                <li>Office Machine Maintenance (Copier, Printer, Scanner)</li>
                <li>Managing System Audit</li>
                <li>Quality Management System Development and Implementation</li>
                <li>ISO 9001:2015 – Quality Management System (QMS)</li>
                <li>ISO 14001:2015 – Environmental Management System (EMS)</li>
                <li>ISO 45001:2018 – Occupational Health and Safety (OHSMS)</li>
                <li>ISO/IEC 27001:2013 – Information Security Management (ISMS)</li>
                <li>Internal Audit and Compliance Support</li>
            </ul>
        </div>
        
        <!-- PROFESSIONAL EXPERIENCE -->
        <div class="section">
            <div class="section-title">PROFESSIONAL EXPERIENCE</div>
            
            <!-- Alemayehu Ketema - System Administrator -->
            <div class="experience-item">
                <div class="experience-header">
                    <div>
                        <div class="experience-company">Alemayehu Ketema General contractor</div>
                        <div class="experience-position">System Administrator (Head Office)</div>
                    </div>
                    <div class="experience-date">11/2025 – Present | Addis Ababa, Ethiopia</div>
                </div>
                <div class="experience-description">
                    Currently serving as a System Administrator at Alemayehu Ketema General Contractor (Head Office). 
                    Responsible for managing complex IT systems, ensuring high network availability, safeguarding data integrity, 
                    and overseeing critical infrastructure development. This hands-on experience has sharpened my full-stack 
                    troubleshooting capabilities, systems optimization, and technical leadership.
                </div>
            </div>
            
            <!-- Alemayehu Ketema - Content Manager -->
            <div class="experience-item">
                <div class="experience-header">
                    <div>
                        <div class="experience-company">Alemayehu Ketema General contractor</div>
                        <div class="experience-position">Content Manager</div>
                    </div>
                    <div class="experience-date">03/2020 – 02/2022 | Addis Ababa, Ethiopia</div>
                </div>
                <div class="experience-description">
                    Led the development and management of content related to ICT initiatives. Created informative and engaging 
                    content showcasing products, services, and industry insights.
                </div>
            </div>
            
            <!-- Alemayehu Ketema - Website Administrator -->
            <div class="experience-item">
                <div class="experience-header">
                    <div>
                        <div class="experience-company">Alemayehu Ketema General contractor</div>
                        <div class="experience-position">Website Administrator</div>
                    </div>
                    <div class="experience-date">02/2022 – 02/2024 | Addis Ababa, Ethiopia</div>
                </div>
                <div class="experience-description">
                    Managed and optimized the company's website, ensuring seamless user experience, maintaining site performance, 
                    and implementing updates aligned with business objectives.
                </div>
            </div>
            
            <!-- TNT Construction And Trading -->
            <div class="experience-item">
                <div class="experience-header">
                    <div>
                        <div class="experience-company">TNT Construction And Trading</div>
                        <div class="experience-position">IT Support Specialist</div>
                    </div>
                    <div class="experience-date">01/2024 – Present | Addis Ababa, Ethiopia</div>
                </div>
                <div class="experience-description">
                    Providing technical assistance and support to users, ensuring all IT systems function effectively. 
                    Strong problem-solving skills, communication abilities, and passion for helping others.
                </div>
            </div>
        </div>
        
        <!-- LANGUAGES -->
        <div class="section">
            <div class="section-title">LANGUAGES</div>
            <ul class="languages-list">
                <li>Amharic</li>
                <li>English</li>
                <li>Afan Oromo</li>
            </ul>
        </div>
        
        <!-- INTERESTS -->
        <div class="section">
            <div class="section-title">INTERESTS</div>
            <ul class="interests-list">
                <li><span class="interest-title">Hackathons:</span> Participate in hackathons to innovate and develop solutions in a team environment, fostering creativity and teamwork.</li>
                <li><span class="interest-title">Cybersecurity Awareness:</span> Stay informed about cybersecurity trends and best practices, participating in Capture The Flag (CTF) competitions.</li>
                <li><span class="interest-title">Mobile App Development:</span> Explore mobile app development by creating my own apps, focusing on user experience and design.</li>
                <li><span class="interest-title">Game Development:</span> Develop small indie games using engines like Unity or Unreal, exploring the intersection of coding and creativity.</li>
            </ul>
        </div>
    </div>
</body>
</html>