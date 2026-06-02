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
            font-family: 'Calibri', 'Segoe UI', Arial, sans-serif;
            line-height: 1.3;
            color: #2c3e50;
            background: white;
            padding: 30px;
        }
        
        .cv-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
        }
        
        /* Header */
        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 11px;
            color: #34495e;
            margin-top: 5px;
        }
        
        /* Section */
        .section {
            margin-bottom: 15px;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
            border-bottom: 1.5px solid #2c3e50;
            padding-bottom: 3px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Two Column Layout */
        .two-column {
            display: flex;
            gap: 25px;
        }
        
        .left-column {
            flex: 1.2;
        }
        
        .right-column {
            flex: 1.8;
        }
        
        /* Education */
        .education-item {
            margin-bottom: 12px;
        }
        
        .education-degree {
            font-weight: 700;
            font-size: 13px;
        }
        
        .education-school {
            font-size: 12px;
            color: #34495e;
        }
        
        .education-date {
            font-size: 11px;
            color: #7f8c8d;
        }
        
        /* Skills */
        .skills-category {
            font-weight: 700;
            font-size: 12px;
            margin-top: 8px;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        
        .skills-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 5px;
        }
        
        .skills-list li {
            font-size: 11px;
            color: #34495e;
            margin-bottom: 2px;
            padding-left: 12px;
            position: relative;
        }
        
        .skills-list li:before {
            content: "•";
            position: absolute;
            left: 0;
            color: #2c3e50;
        }
        
        .sub-skills {
            margin-left: 15px;
            list-style: none;
        }
        
        .sub-skills li {
            font-size: 10px;
            color: #5a6e85;
            padding-left: 10px;
            position: relative;
        }
        
        .sub-skills li:before {
            content: "-";
            position: absolute;
            left: 0;
        }
        
        /* Experience */
        .experience-item {
            margin-bottom: 14px;
        }
        
        .experience-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 3px;
        }
        
        .experience-company {
            font-weight: 700;
            font-size: 13px;
            color: #2c3e50;
        }
        
        .experience-position {
            font-size: 12px;
            font-weight: 500;
            color: #34495e;
        }
        
        .experience-date {
            font-size: 10px;
            color: #7f8c8d;
        }
        
        .experience-description {
            font-size: 11px;
            color: #34495e;
            line-height: 1.35;
            margin-top: 3px;
            text-align: justify;
        }
        
        /* Certificates */
        .certificates-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 5px;
        }
        
        .cert-badge {
            background: #ecf0f1;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 10px;
            color: #2c3e50;
        }
        
        /* Languages */
        .languages-list {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 5px;
        }
        
        .language-item {
            font-size: 12px;
            font-weight: 500;
        }
        
        .language-level {
            font-size: 10px;
            color: #7f8c8d;
        }
        
        /* Interests */
        .interests-list {
            list-style: none;
            padding-left: 0;
        }
        
        .interests-list li {
            font-size: 11px;
            margin-bottom: 5px;
            padding-left: 15px;
            position: relative;
        }
        
        .interests-list li:before {
            content: "►";
            position: absolute;
            left: 0;
            font-size: 9px;
            color: #2c3e50;
        }
        
        .interest-title {
            font-weight: 700;
        }
        
        /* Footer */
        .footer {
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #ecf0f1;
            text-align: center;
            font-size: 9px;
            color: #95a5a6;
        }
        
        /* Icons */
        .icon {
            margin-right: 5px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .experience-description {
                page-break-inside: avoid;
            }
        }
        
        @media (max-width: 768px) {
            .two-column {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="cv-container">
        <!-- HEADER -->
        <div class="header">
            <h1>KASIYE TAYE</h1>
            <div class="contact-info">
                <span>✉️ kasiye620@gmail.com</span>
                <span>📞 0945393580</span>
                <span>📍 Addis Ababa, Ethiopia</span>
                <span>🌐 kasutechtips.com</span>
                <span>🔗 linkedin.com/in/kasiye16</span>
            </div>
        </div>
        
        <div class="two-column">
            <!-- LEFT COLUMN -->
            <div class="left-column">
                
                <!-- EDUCATION -->
                <div class="section">
                    <div class="section-title">EDUCATION</div>
                    <div class="education-item">
                        <div class="education-degree">BSc Degree in Computer Science</div>
                        <div class="education-school">Assosa University</div>
                        <div class="education-date">2014 – 2017 | Benishangul Gumuz, Ethiopia</div>
                    </div>
                </div>
                
                <!-- TECHNICAL SKILLS -->
                <div class="section">
                    <div class="section-title">TECHNICAL SKILLS</div>
                    
                    <div class="skills-category">Software Development</div>
                    <ul class="skills-list">
                        <li>Laravel / PHP</li>
                        <li>ASP.NET MVC</li>
                        <li>JavaScript / jQuery</li>
                        <li>HTML5 / CSS3 / Bootstrap</li>
                        <li>SQL / Database Management</li>
                        <li>Oracle Database 12C</li>
                    </ul>
                    
                    <div class="skills-category">Graphics Design</div>
                    <ul class="skills-list">
                        <li>Adobe Photoshop</li>
                        <li>Adobe Illustrator</li>
                        <li>Adobe InDesign</li>
                    </ul>
                    
                    <div class="skills-category">Networking & Security</div>
                    <ul class="skills-list">
                        <li>Network Design & Configuration</li>
                        <li>Cybersecurity</li>
                        <li>Cloud Computing</li>
                        <li>Information Security (ISO 27001)</li>
                    </ul>
                </div>
                
                <!-- SOFT SKILLS -->
                <div class="section">
                    <div class="section-title">SOFT SKILLS</div>
                    <ul class="skills-list">
                        <li>Problem-Solving & Critical Thinking</li>
                        <li>Teamwork & Collaboration</li>
                        <li>Communication & Presentation</li>
                        <li>Adaptability & Fast Learning</li>
                        <li>Attention to Detail</li>
                    </ul>
                </div>
                
                <!-- LANGUAGES -->
                <div class="section">
                    <div class="section-title">LANGUAGES</div>
                    <div class="languages-list">
                        <div class="language-item">Amharic <span class="language-level">(Native)</span></div>
                        <div class="language-item">English <span class="language-level">(Professional)</span></div>
                        <div class="language-item">Afan Oromo</div>
                    </div>
                </div>
            </div>
            
            <!-- RIGHT COLUMN -->
            <div class="right-column">
                
                <!-- PROFESSIONAL EXPERIENCE -->
                <div class="section">
                    <div class="section-title">PROFESSIONAL EXPERIENCE</div>
                    
                    @foreach($experiences as $exp)
                    <div class="experience-item">
                        <div class="experience-header">
                            <div>
                                <div class="experience-company">{{ $exp->company_name }}</div>
                                <div class="experience-position">{{ $exp->position }}</div>
                            </div>
                            <div class="experience-date">{{ $exp->start_date->format('m/Y') }} – {{ $exp->is_current ? 'Present' : $exp->end_date->format('m/Y') }} | Addis Ababa, Ethiopia</div>
                        </div>
                        <div class="experience-description">
                            {{ $exp->description }}
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- CERTIFICATIONS -->
                <div class="section">
                    <div class="section-title">CERTIFICATIONS</div>
                    <div class="certificates-grid">
                        @foreach($certifications as $cert)
                        <span class="cert-badge">{{ $cert->title }}</span>
                        @endforeach
                        <span class="cert-badge">ISO 9001:2015 – QMS</span>
                        <span class="cert-badge">ISO 14001:2015 – EMS</span>
                        <span class="cert-badge">ISO 45001:2018 – OHSMS</span>
                        <span class="cert-badge">ISO/IEC 27001:2013 – ISMS</span>
                        <span class="cert-badge">Internal Audit & Compliance</span>
                        <span class="cert-badge">Office Machine Maintenance</span>
                    </div>
                </div>
                
                <!-- SERVICES OFFERED -->
                <div class="section">
                    <div class="section-title">SERVICES OFFERED</div>
                    <div class="certificates-grid">
                        @foreach($services as $service)
                        <span class="cert-badge">{{ $service->title }}</span>
                        @endforeach
                        <span class="cert-badge">IT Consulting</span>
                        <span class="cert-badge">Technical Support</span>
                    </div>
                </div>
                
                <!-- INTERESTS -->
                <div class="section">
                    <div class="section-title">INTERESTS & HOBBIES</div>
                    <ul class="interests-list">
                        <li><span class="interest-title">Hackathons:</span> Participate in hackathons to innovate and develop solutions in a team environment</li>
                        <li><span class="interest-title">Cybersecurity Awareness:</span> Stay informed about cybersecurity trends, participating in CTF competitions</li>
                        <li><span class="interest-title">Mobile App Development:</span> Explore mobile app development, focusing on user experience and design</li>
                        <li><span class="interest-title">Game Development:</span> Develop small indie games using Unity or Unreal Engine</li>
                    </ul>
                </div>
                
                <!-- KEY PROJECTS -->
                <div class="section">
                    <div class="section-title">KEY PROJECTS</div>
                    @foreach($projects->take(4) as $project)
                    <div class="experience-item">
                        <div class="experience-header">
                            <div class="experience-company">{{ $project->title }}</div>
                        </div>
                        <div class="experience-description">
                            <strong>Tech:</strong> {{ $project->technologies }}<br>
                            {{ Str::limit($project->description, 100) }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <p>Professional CV - Generated on {{ $generated_date }} | References available upon request</p>
        </div>
    </div>
</body>
</html>