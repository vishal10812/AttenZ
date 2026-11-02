@extends('layouts.frontend.app')

@section('title', 'Privacy Policy - AttenZ')

@section('content')
<style>
    .pp-wrap{max-width:1200px;margin:0 auto}
    .pp-hero{position:relative;overflow:hidden;padding:90px 6% 85px;text-align:center;color:#fff;background:radial-gradient(circle at 12% 20%,rgba(56,189,248,.22),transparent 28%),radial-gradient(circle at 88% 25%,rgba(99,102,241,.28),transparent 30%),linear-gradient(135deg,#020617 0%,#0f172a 50%,#172554 100%)}
    .pp-hero:before,.pp-hero:after{content:"";position:absolute;border-radius:50%;pointer-events:none}
    .pp-hero:before{width:340px;height:340px;left:-170px;top:-170px;background:rgba(14,165,233,.18)}
    .pp-hero:after{width:420px;height:420px;right:-220px;bottom:-300px;background:rgba(99,102,241,.22)}
    .pp-hero-inner{position:relative;z-index:1;max-width:850px;margin:auto}
    .pp-badge{display:inline-flex;align-items:center;gap:9px;padding:9px 16px;border:1px solid rgba(125,211,252,.35);border-radius:50px;background:rgba(56,189,248,.1);color:#7dd3fc;font-size:13px;font-weight:700;margin-bottom:22px}
    .pp-hero h1{font-size:clamp(36px,5vw,60px);font-weight:800;letter-spacing:-1.8px;line-height:1.12;margin:0 0 20px}
    .pp-hero h1 span{display:block;background:linear-gradient(90deg,#38bdf8,#818cf8);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
    .pp-hero p{max-width:740px;margin:auto;color:#cbd5e1;font-size:17px;line-height:1.8}
    .pp-meta{margin-top:24px;color:#cbd5e1;font-size:13px}
    .pp-main{padding:70px 6% 90px;background:#f8fafc}
    .pp-layout{display:grid;grid-template-columns:270px minmax(0,1fr);gap:28px;align-items:start}
    .pp-side{position:sticky;top:25px;min-width:0;width:100%;box-sizing:border-box;background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:24px;box-shadow:0 12px 32px rgba(15,23,42,.04)}
    .pp-side-title{display:block;font-size:17px;font-weight:800;color:#0f172a;margin:0 0 16px;line-height:1.4}
    /* Explicitly override any global nav/flex styles from the frontend layout. */
    .pp-side nav{display:flex !important;flex-direction:column !important;align-items:stretch !important;justify-content:flex-start !important;gap:3px;width:100%;min-width:0;margin:0;padding:0;white-space:normal;}
    .pp-side nav a{display:block !important;position:static;float:none;width:100%;max-width:100%;min-width:0;box-sizing:border-box;flex:0 0 auto;text-align:left;white-space:normal;overflow-wrap:anywhere;text-decoration:none;color:#64748b;font-size:14px;line-height:1.5;padding:9px 10px;border-radius:9px;margin:0;transition:background .2s,color .2s;}
    .pp-side nav a:hover{color:#2563eb;background:#eff6ff}
    .pp-content{display:block;min-width:0;width:100%;max-width:100%;box-sizing:border-box}
    .pp-intro{padding:28px 30px;margin-bottom:20px;background:linear-gradient(135deg,#eff6ff,#fff);border:1px solid #dbeafe;border-radius:18px}
    .pp-intro p{margin:0;color:#475569;font-size:14.5px;line-height:1.85}
    .pp-section{padding:30px;margin-bottom:18px;background:#fff;border:1px solid #e2e8f0;border-radius:18px;box-shadow:0 8px 26px rgba(15,23,42,.025);scroll-margin-top:25px}
    .pp-section-head{display:flex;align-items:flex-start;gap:15px;margin-bottom:18px}
    .pp-number{flex:0 0 42px;width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:13px;color:#fff;font-size:15px;font-weight:800;background:linear-gradient(135deg,#0ea5e9,#4f46e5);box-shadow:0 8px 18px rgba(59,130,246,.2)}
    .pp-section h2{color:#0f172a;font-size:22px;font-weight:800;letter-spacing:-.5px;line-height:1.3;margin:6px 0 0}
    .pp-section h3{font-size:16px;font-weight:750;color:#1e293b;margin:24px 0 10px}
    .pp-section p{color:#64748b;font-size:14.5px;line-height:1.85;margin:0 0 13px}
    .pp-section p:last-child{margin-bottom:0}
    .pp-section ul{list-style:none;padding:0;margin:12px 0 0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 18px}
    .pp-section li{position:relative;padding-left:23px;color:#64748b;font-size:14px;line-height:1.7}
    .pp-section li:before{content:"✓";position:absolute;left:0;top:1px;width:16px;height:16px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:#dbeafe;color:#2563eb;font-size:10px;font-weight:900}
    .pp-contact{padding:32px;color:#fff;border-radius:20px;background:radial-gradient(circle at 90% 10%,rgba(99,102,241,.3),transparent 35%),linear-gradient(135deg,#0f172a,#1e3a8a)}
    .pp-contact h2{font-size:25px;font-weight:800;margin:0 0 12px}
    .pp-contact p{color:#cbd5e1;font-size:14px;line-height:1.8;margin:0 0 16px}
    .pp-contact-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:20px}
    .pp-contact-item{padding:15px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:12px;overflow-wrap:anywhere}
    .pp-contact-item small{display:block;color:#7dd3fc;font-size:11px;text-transform:uppercase;letter-spacing:1px;font-weight:800;margin-bottom:6px}
    .pp-contact-item a,.pp-contact-item span{color:#fff;text-decoration:none;font-size:13.5px;line-height:1.7}
    .pp-contact-item a:hover{text-decoration:underline}
    .pp-footer-note{margin-top:20px;padding:18px 22px;border-left:3px solid #38bdf8;background:#eff6ff;border-radius:0 12px 12px 0;color:#475569;font-size:13.5px;line-height:1.8}
    @media(max-width:900px){.pp-layout{grid-template-columns:minmax(0,1fr)}.pp-side{position:static}.pp-side nav{display:grid !important;grid-template-columns:repeat(2,minmax(0,1fr));flex-direction:initial !important;gap:4px}.pp-side nav a{width:100%}}
    @media(max-width:620px){.pp-hero{padding:75px 5% 65px}.pp-hero p{font-size:15.5px}.pp-main{padding:45px 5% 65px}.pp-section{padding:23px 20px}.pp-intro{padding:22px}.pp-section h2{font-size:19px}.pp-section ul,.pp-contact-grid{grid-template-columns:1fr}.pp-side{padding:18px}.pp-side nav{grid-template-columns:repeat(2,minmax(0,1fr))}.pp-contact{padding:25px 21px}}
</style>

<section class="pp-hero">
    <div class="pp-hero-inner">
        <div class="pp-badge"><i class="fa-solid fa-shield-halved"></i> Privacy & Data Protection</div>
        <h1>Your Privacy Matters.<span>Your Trust Comes First.</span></h1>
        <p>Learn how AttenZ collects, uses, stores, and protects information while helping organizations manage attendance and workforce operations.</p>
        <div class="pp-meta"><i class="fa-regular fa-calendar-check"></i> Last Updated: 19 October 2026</div>
    </div>
</section>

<section class="pp-main">
    <div class="pp-wrap pp-layout">
        <aside class="pp-side">
            <div class="pp-side-title"><i class="fa-solid fa-list-check"></i> On this page</div>
            <nav>
                <a href="#pp-introduction">Introduction</a>
                <a href="#pp-information">Information We Collect</a>
                <a href="#pp-use">How We Use Information</a>
                <a href="#pp-employer">Employer Access</a>
                <a href="#pp-sharing">Sharing Information</a>
                <a href="#pp-security">Data Security</a>
                <a href="#pp-retention">Data Retention</a>
                <a href="#pp-rights">User Rights</a>
                <a href="#pp-children">Children's Information</a>
                <a href="#pp-cookies">Cookies</a>
                <a href="#pp-third-party">Third-Party Services</a>
                <a href="#pp-international">International Processing</a>
                <a href="#pp-changes">Policy Changes</a>
                <a href="#pp-contact">Contact Us</a>
            </nav>
        </aside>

        <div class="pp-content">
            <div class="pp-intro" id="pp-introduction">
                <p>Welcome to <strong>AttenZ</strong>, an employee attendance and workforce management platform designed to help organizations manage employee attendance, working hours, leave requests, payroll-related information, and other workforce activities. AttenZ is associated with <strong>UNI Business Solutions Pvt. Ltd. (UNIBS)</strong>. This Privacy Policy explains how AttenZ collects, uses, stores, processes, shares, and protects personal information when users access our website, mobile applications, software platform, and related services. By using AttenZ, you acknowledge that you have read this Privacy Policy. Where consent is legally required, we will seek the appropriate consent before processing personal information.</p>
            </div>

            <section class="pp-section" id="pp-information">
                <div class="pp-section-head"><div class="pp-number">01</div><h2>Information We Collect</h2></div>
                <p>Depending on the features enabled by an organization and how users interact with AttenZ, we may collect the following categories of information.</p>
                <h3>Personal and Employee Information</h3>
                <ul><li>Full name and profile information</li><li>Email address and mobile number</li><li>Employee ID</li><li>Designation and department</li><li>Organization or company details</li><li>Employment-related information</li><li>Account login and authentication details</li></ul>
                <h3>Attendance and Working-Hours Information</h3>
                <ul><li>Punch-in and punch-out records</li><li>Attendance dates and timestamps</li><li>Working hours and attendance summaries</li><li>Late arrivals and early departures</li><li>Break or shift information, where enabled</li><li>Attendance corrections and approval records</li><li>Work-related attendance reports</li></ul>
                <p>This information may be accessible to authorized administrators, HR personnel, managers, and other designated users within the relevant organization.</p>
                <h3>Location and Geo-Fencing Information</h3>
                <p>Where location-based attendance and geo-fencing features are enabled, AttenZ may process location coordinates at the time of an attendance action, location verification results, configured workplace or geo-fence boundaries, and related attendance timestamps. This helps verify whether an employee is within an authorized attendance area.</p>
                <p>Location verification is not infallible. Accuracy may depend on device settings, GPS availability, network conditions, and operating-system permissions. Location access should be limited to disclosed purposes and granted permissions. Continuous background location collection should not be assumed unless the feature expressly requires it and applicable permissions and notices are provided.</p>
                <h3>Face Recognition and Biometric-Related Information</h3>
                <p>Where face recognition or facial verification is enabled, AttenZ may process facial images, facial verification information, or related biometric data to support identity verification and attendance management. The exact information processed depends on the implementation and configuration of the feature.</p>
                <p>Access should be restricted to authorized purposes and personnel. Where applicable law requires consent or additional safeguards for biometric information, those requirements must be satisfied before processing. Users should refer to relevant in-app notices for feature details and any available alternative attendance method.</p>
                <h3>Leave and Payroll-Related Information</h3>
                <ul><li>Leave applications and balances</li><li>Leave approvals and rejection records</li><li>Holiday and leave-calendar information</li><li>Attendance summaries used for payroll calculations</li><li>Working-hour summaries</li><li>Payroll-related entries or reports</li><li>Other employment information supplied by the organization</li></ul>
                <p>AttenZ may provide tools to record, organize, or calculate information. The employer or authorized organization remains responsible for reviewing employment records and making applicable payroll and statutory decisions.</p>
                <h3>Device and Technical Information</h3>
                <ul><li>Device type and operating system</li><li>Application version and IP address</li><li>Technical logs and login timestamps</li><li>Authentication and security events</li><li>Error reports and diagnostic information</li><li>Usage and performance information</li></ul>
                <p>This information helps maintain platform functionality, troubleshoot issues, and protect the security of our services.</p>
            </section>

            <section class="pp-section" id="pp-use">
                <div class="pp-section-head"><div class="pp-number">02</div><h2>How We Use Information</h2></div>
                <p>AttenZ may use personal information to:</p>
                <ul><li>Create and manage user accounts</li><li>Record punch-in and punch-out events</li><li>Provide attendance management</li><li>Support geo-fencing and location verification</li><li>Enable face recognition where configured</li><li>Calculate and report working hours</li><li>Manage leave applications and approvals</li><li>Support payroll-related workflows</li><li>Generate attendance and workforce reports</li><li>Send service notifications and account alerts</li><li>Provide customer support</li><li>Troubleshoot technical issues</li><li>Improve security, reliability, and functionality</li><li>Detect unauthorized access, misuse, or fraud</li><li>Meet legal and contractual obligations</li></ul>
                <p>Personal information will be processed for purposes disclosed to users and permitted by applicable law.</p>
            </section>

            <section class="pp-section" id="pp-employer">
                <div class="pp-section-head"><div class="pp-number">03</div><h2>Employer and Administrator Access</h2></div>
                <p>AttenZ may be provided to businesses and organizations to manage their workforce. Depending on configuration and access permissions, authorized administrators, HR personnel, managers, or designated representatives may access employee profiles, attendance records, location verification results, leave information, and payroll-related records.</p>
                <p>The organization is responsible for determining appropriate user permissions, informing employees about its use of AttenZ, and ensuring that its processing of employee information complies with applicable laws.</p>
                <p>Employees should contact their employer or organization's designated administrator regarding workplace policies, corrections to employment records, or questions about the employer's use of the platform.</p>
            </section>

            <section class="pp-section" id="pp-sharing">
                <div class="pp-section-head"><div class="pp-number">04</div><h2>Sharing of Information</h2></div>
                <p><strong>AttenZ does not sell personal information as a commercial product.</strong> We may disclose information where necessary to:</p>
                <ul><li>The employer or organization using AttenZ</li><li>Authorized administrators and personnel</li><li>Hosting, cloud infrastructure, and technology providers</li><li>Authentication and notification service providers</li><li>Customer support and maintenance providers</li><li>Payroll or other integrations configured by the organization</li><li>Professional advisers and authorized service partners</li><li>Government authorities or law-enforcement agencies when legally required</li></ul>
                <p>Service providers may process information on our behalf under appropriate contractual, security, and confidentiality arrangements. Information may also be disclosed where necessary to protect rights, investigate security incidents, prevent fraud, or comply with applicable legal obligations.</p>
            </section>

            <section class="pp-section" id="pp-security">
                <div class="pp-section-head"><div class="pp-number">05</div><h2>Data Security</h2></div>
                <p>We take reasonable technical and organizational measures to protect personal information against unauthorized access, disclosure, alteration, loss, and misuse. Depending on the services and configuration, these measures may include access controls, authentication mechanisms, restricted administrative permissions, secure transmission, and technical monitoring.</p>
                <p>No electronic system or internet transmission can be guaranteed to be completely secure. Users and organizations should protect login credentials, maintain appropriate access permissions, and promptly report suspected unauthorized access.</p>
            </section>

            <section class="pp-section" id="pp-retention">
                <div class="pp-section-head"><div class="pp-number">06</div><h2>Data Retention</h2></div>
                <p>Personal information may be retained for as long as necessary to provide AttenZ services, maintain attendance and employment records, support customer agreements, resolve disputes, address security concerns, and comply with applicable legal requirements.</p>
                <p>Retention periods may vary according to the type of information, the organization's instructions, contractual obligations, and applicable law. When information is no longer required, it should be deleted, anonymized, or securely disposed of where appropriate and legally permissible.</p>
                <p>Organizations should establish appropriate retention periods for employee records and should not retain personal information indefinitely without a lawful basis.</p>
            </section>

            <section class="pp-section" id="pp-rights">
                <div class="pp-section-head"><div class="pp-number">07</div><h2>User Rights and Requests</h2></div>
                <p>Subject to applicable law, users may be entitled to:</p>
                <ul><li>Request access to their personal information</li><li>Request correction of inaccurate or incomplete information</li><li>Request deletion where legally permissible</li><li>Withdraw consent where processing is based on consent</li><li>Raise concerns about information processing</li><li>Seek information about grievance or complaint procedures</li></ul>
                <p>Where an employer controls the relevant employment records, users may need to contact the employer or its designated administrator. Requests concerning information processed directly by AttenZ may be submitted using the contact details below. We may request reasonable information to verify identity before responding.</p>
                <p>Withdrawal of consent does not necessarily affect processing that was lawful before withdrawal or processing permitted under another applicable legal basis.</p>
            </section>

            <section class="pp-section" id="pp-children">
                <div class="pp-section-head"><div class="pp-number">08</div><h2>Children's Information</h2></div>
                <p>AttenZ is designed primarily for workplace and workforce management. The platform is not intended to collect children's personal information unless a specific lawful use case has been established. Where information relating to children is processed, applicable legal requirements and necessary safeguards must be followed.</p>
            </section>

            <section class="pp-section" id="pp-cookies">
                <div class="pp-section-head"><div class="pp-number">09</div><h2>Cookies and Similar Technologies</h2></div>
                <p>Our website or related online services may use cookies and similar technologies to maintain sessions, remember preferences, improve functionality, analyze performance, and support security. Users may manage cookies through available website controls or browser settings. Disabling certain cookies may affect website functionality.</p>
                <p>Please refer to our separate Cookie Policy for additional details.</p>
            </section>

            <section class="pp-section" id="pp-third-party">
                <div class="pp-section-head"><div class="pp-number">10</div><h2>Third-Party Services and Integrations</h2></div>
                <p>AttenZ may integrate with or link to third-party services, software, payment providers, notification services, or external websites. These services may process information according to their own terms and privacy policies. AttenZ does not control the independent privacy practices of third parties.</p>
                <p>Users and organizations should review relevant third-party policies before enabling integrations or providing information to external services.</p>
            </section>

            <section class="pp-section" id="pp-international">
                <div class="pp-section-head"><div class="pp-number">11</div><h2>International Data Processing</h2></div>
                <p>Depending on the hosting infrastructure and service providers used, personal information may be processed or stored in different jurisdictions. Where applicable law requires specific safeguards or restrictions for international transfers, the relevant requirements must be followed.</p>
            </section>

            <section class="pp-section" id="pp-changes">
                <div class="pp-section-head"><div class="pp-number">12</div><h2>Changes to This Privacy Policy</h2></div>
                <p>We may update this Privacy Policy to reflect changes in our features, technology, business operations, or legal obligations. The revised policy will be published on this page with an updated “Last Updated” date. Where required by law, we will provide additional notice or seek consent for material changes.</p>
            </section>

            <section class="pp-contact" id="pp-contact">
                <h2><i class="fa-solid fa-headset"></i> Contact Us</h2>
                <p>For privacy-related questions, requests, or complaints, please contact AttenZ – UNI Business Solutions Pvt. Ltd.</p>
                <div class="pp-contact-grid">
                    <div class="pp-contact-item"><small>Website</small><a href="https://attenz.in/" target="_blank" rel="noopener noreferrer">https://attenz.in/</a></div>
                    <div class="pp-contact-item"><small>Email</small><a href="mailto:sales@unibs.in">sales@unibs.in</a></div>
                    <!--<div class="pp-contact-item"><small>Phone</small><span>+91 8076 3632 08<br>+91 120 4007289</span></div>-->
                   
<div class="pp-contact-item"><small>Phone</small><span><a href="tel:+918076363208">+91 8076 3632 08</a><br><a href="tel:+911204007289">+91 120 4007289</a></span></div>
                    
                    <div class="pp-contact-item"><small>Address</small><span>B B 23, Sector 63 Rd, B Block, Sector 63, Noida, Uttar Pradesh 201301.</span></div>
                </div>
                <div class="pp-footer-note">Please do not include passwords, facial images, or other sensitive personal information in an initial support email unless specifically requested through an appropriate secure process.</div>
            </section>

            <div class="pp-footer-note"><strong>Important:</strong> By using AttenZ, you acknowledge that you have read this Privacy Policy. Where consent is required by applicable law, use of the platform alone does not replace the need to obtain that consent.</div>
        </div>
    </div>
</section>
@endsection