You are helping a group of four Computer and Software Engineering
students at the University of Prishtina, Faculty of Electrical
and Computer Engineering (FIEK), complete a university assignment
for the Internet Security course.

PROJECT: Assignment 2 – Web Application Security Testing with
Burp Suite.

I have attached two official documents provided by our instructor:

1. Project_Requirements.pdf
2. Shablloni_Seminar_Paper_2026_UP.docx

IMPORTANT: Read both documents carefully and completely before
starting. Treat them as the primary academic requirements.

We have selected OPTION A – Application built with AI agents.

Your responsibility is to help us build, organize and document
the project from beginning to end.

==================================================
1. REQUIREMENTS ANALYSIS
==================================================

Before writing any code:

- Analyze every requirement in the attached documents.
- Extract all mandatory requirements for Option A.
- Create a REQUIREMENTS.md checklist.
- Identify all required deliverables.
- Create an implementation plan with clear phases.
- Distinguish automated tasks from tasks that require actual
  manual testing by the students.
- Clearly identify any requirements that remain outstanding.

==================================================
2. APPLICATION – TECHZONE
==================================================

Create a complete, functional, locally hosted e-commerce
application called TechZone.

TechZone is an online electronics store selling:

- Laptops
- Smartphones
- Gaming accessories
- Mechanical keyboards
- Headphones
- Monitors
- Computer components

Technology stack:

- PHP 8+
- MySQL or MariaDB
- HTML5
- CSS3
- JavaScript
- Docker Compose

The application must be compatible with macOS Apple Silicon
and should also be easy to run on Windows and Linux.

Provide a simple installation process using Docker Compose.

==================================================
3. USER INTERFACE AND DESIGN
==================================================

Create a modern, professional and responsive e-commerce website.

Design preferences:

- Dark navy, white and electric blue color palette
- Modern typography
- Clean navigation bar
- Professional product cards
- Product images
- Smooth hover effects
- Responsive layouts
- Modern shopping cart
- Professional admin dashboard
- Consistent spacing and visual hierarchy
- Attractive homepage with a hero section

Avoid generic and unfinished-looking interfaces.

All buttons, forms and navigation links must work.

Include at least 20 realistic sample products with fictional
store data and prices in euros.

==================================================
4. FUNCTIONAL REQUIREMENTS
==================================================

Implement two distinct roles:

CUSTOMER:
- Registration
- Login and logout
- Product browsing
- Search and filtering
- Product details
- Shopping cart
- Updating product quantities
- Discount coupons
- Simulated checkout
- Order history
- Order details
- User profile
- Profile editing

ADMINISTRATOR:
- Secure administrator login
- Dashboard with statistics
- Product management
- Category management
- Order management
- User management
- Coupon management

Create a relational database with appropriate relationships,
constraints and sample data.

Provide at least two fictional customer accounts and one
administrator account for local demonstration.

Do not use real payments, real customer information or
external production services.

==================================================
5. SECURITY AND ACADEMIC TESTING DOCUMENTATION
==================================================

The academic assignment requires at least 10 simulated
security issues or development gaps covering at least
three security categories.

Prepare a defensive security assessment checklist covering
at least 10 security hypotheses across these categories:

- Authorization and access control
- Session management
- Business logic
- Input validation
- Security configuration
- API security

Implement secure coding practices and automated defensive
regression tests for the application.

Document the expected secure behavior of each security
control and explain its purpose.

Clearly distinguish defensive checks from any simulated
vulnerability demonstrations still required by the instructor.

Do not fabricate vulnerabilities, successful attacks,
Burp Suite results, screenshots or evidence.

Keep the entire application restricted to the local
development environment.

==================================================
6. BURP SUITE DOCUMENTATION
==================================================

Prepare documentation explaining the purpose and relationship
of the following four Burp Suite modules:

- Target / Site map
- Proxy
- Repeater
- Comparer

Create a module table with the following columns:

- Module
- Purpose
- Input from
- Output to

Explain the structure of normal HTTP requests and responses,
including methods, URLs, headers, cookies, parameters,
status codes and response bodies.

Prepare a screenshot checklist for the students to complete
during the authorized university laboratory demonstration.

==================================================
7. TESTING TABLE AND EVIDENCE
==================================================

Create a professional editable testing table containing:

- Test ID
- Security category
- OWASP Top 10 reference
- WSTG reference
- Hypothesis
- Request change
- Expected result
- Actual result
- Conclusion
- Risk
- Recommendation
- Retest result
- Screenshot reference

Leave all unverified results clearly marked as pending.

Create organized folders for screenshots, sanitized HTTP
evidence and retesting evidence.

Prepare a finding documentation template that includes
CVSS severity, full CVSS vector, impact, remediation and
verification.

Never include passwords, real session tokens or sensitive
personal information in committed evidence.

==================================================
8. TECHNICAL REPORT
==================================================

Using the attached Word template, prepare an editable academic
report in Albanian.

Preserve the university logo, cover page, formatting,
academic structure and general appearance of the template.

Include:

- Cover page
- Table of contents
- Abstract of 200–250 words
- Introduction
- Purpose of the project
- Introduction to Burp Suite
- Application architecture
- Technologies used
- Database design
- Testing environment
- Testing methodology
- Burp Suite modules
- Security assessment
- Testing tables
- Findings and recommendations
- Retesting
- Limitations
- Conclusions
- Future work
- References in IEEE format
- Appendices

Use formal but understandable academic Albanian.

Use genuine and verifiable references, prioritizing official
PortSwigger, OWASP and FIRST documentation.

Do not invent references or experimental results.

Insert clearly labeled placeholders for screenshots and
results that we need to collect manually.

Course: Siguria në Internet
Assistant: Arbena Musa
University: Universiteti i Prishtinës
Faculty: FIEK
Year: 2026

Student 1: Diona Gerxhaliu
Student 2: [Name and surname]
Student 3: [Name and surname]
Student 4: [Name and surname]

Leave missing personal details as editable placeholders.

==================================================
9. GITHUB REPOSITORY
==================================================

Organize the project as a professional Git repository.

Suggested structure:

TechZone/
├── app/
├── public/
├── database/
├── docker/
├── tests/
├── docs/
│   ├── report/
│   ├── screenshots/
│   ├── evidence/
│   ├── retesting/
│   ├── prompts/
│   └── diagrams/
├── docker-compose.yml
├── README.md
├── REQUIREMENTS.md
├── TESTING.md
├── SECURITY.md
├── PROGRESS.md
├── .env.example
└── .gitignore

IMPORTANT:

Save this entire initial prompt exactly as received in:

docs/prompts/01-initial-prompt.md

Save subsequent project-related prompts in separate numbered
Markdown files whenever possible.

Create a prompts README explaining how AI was used during
the development process.

Maintain an accurate record of AI contributions and manual
student contributions.

Initialize Git locally and prepare meaningful commits.

Do not publish the repository or push anything to GitHub
without my explicit approval.

==================================================
10. PROJECT EXECUTION
==================================================

Work through the project in organized phases.

Do not simply explain what I should do. Create the actual
project files, database, application, configuration,
documentation and tests in the current workspace.

Run the application and verify its functionality wherever
the available environment permits.

Check that:

- Docker containers start successfully.
- The database initializes correctly.
- Registration and login work.
- Customer and administrator roles work correctly.
- Products are displayed.
- Cart functionality works.
- Simulated checkout works.
- Orders are saved correctly.
- The admin dashboard works.
- The application is responsive.
- Automated tests pass.

Fix errors you encounter during development.

Maintain a PROGRESS.md file with completed tasks, pending
tasks and remaining manual requirements.

At the end, provide:

1. A summary of everything created.
2. Exact installation and startup instructions.
3. Local application URL.
4. Local demonstration account information.
5. A checklist of remaining manual tasks.
6. Instructions for completing the report.
7. GitHub preparation status.
8. A suggested division of responsibilities among four
   students for the presentation.
9. A final compliance review against Project_Requirements.pdf.

Communicate with me in Albanian throughout the project.
Write source code, variable names and code comments in English.

Start by reading both attached documents, analyzing the
requirements and then proceed with implementation. IMPORTANT: All academic documentation, including the final
Word report, README.md, testing tables, explanations,
captions and conclusions, must be written entirely in
Albanian using proper ë and ç.

Preserve the original university Word template and deliver
the report as an editable .docx file.

The application interface and source code should remain
in English.

Save my original prompt in the repository as requested
by the instructor.

Do not publish anything to GitHub without my approval.
