
<footer class="frontend-footer">
    <div class="frontend-container">

        <div class="frontend-footer-grid">

            <!-- CONTACT US -->
            <div class="frontend-footer-column">
                <h4>CONTACT US</h4>
                <span class="footer-heading-line"></span>

                <div class="frontend-footer-contact">

                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>
                            B 23, Sector 63 Rd, B Block,
                            Sector 63, Noida,
                            Uttar Pradesh 201301
                        </span>
                    </div>

                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <div class="footer-contact-links">
                            <a href="mailto:sales@attenz.in">
                                sales@attenz.in
                            </a>
                            <a href="mailto:sales@unibsglobal.in">
                                sales@unibsglobal.com
                            </a>
                        </div>
                    </div>

                    <div class="footer-contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <div class="footer-contact-links">

                            <div class="footer-phone-row">
                                <a href="tel:+918076363208">
                                    +91 8076363208
                                </a>
                                <a href="https://wa.me/918076363208"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="footer-whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                            <div class="footer-phone-row">
                                <a href="tel:+91 9211916583">
                                    +91 9211916583
                                </a>
                                <a href="https://wa.me/919211916583"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="footer-whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>

                            <div class="footer-phone-row">
                                <a href="tel:+911204007289">
                                    +91 120 4007289
                                </a>
                                
                            </div>

                        </div>
                    </div>

                    <div class="footer-contact-item">
                        <i class="fas fa-globe"></i>
                        <a href="https://attenz.in/"
                           target="_blank"
                           rel="noopener noreferrer">
                            www.attenz.in
                        </a>
                        <a href="https://unibsglobal.com/"
                           target="_blank"
                           rel="noopener noreferrer">
                            www.unibsglobal.com
                        </a>
                    </div>

                </div>
            </div>


            <!-- QUICK LINKS -->
            <div class="frontend-footer-column">
                <h4>QUICK LINKS</h4>
                <span class="footer-heading-line"></span>

                <div class="frontend-footer-links">

                    <a href="{{ route('landing.contact') }}">
                        <i class="fas fa-angle-right"></i>
                        Contact Us
                    </a>

                    <a href="{{ route('landing.blogs') }}">
                        <i class="fas fa-angle-right"></i>
                        Blog
                    </a>

                    <a href="{{ route('landing.privacy-policy') }}">
                        <i class="fas fa-angle-right"></i>
                        Privacy Policy
                    </a>

                    <a href="{{ route('landing.terms-conditions') }}">
                        <i class="fas fa-angle-right"></i>
                        Terms & Conditions
                    </a>

                </div>
            </div>


            <!-- OUR SERVICES -->
            <div class="frontend-footer-column">
                <h4>OUR SERVICES</h4>
                <span class="footer-heading-line"></span>

                <div class="frontend-footer-links">

                    <a href="{{ route('landing.blog.employee-attendance') }}">
                        <i class="fas fa-angle-right"></i>
                        Employee Attendance Management System
                    </a>

                    <a href="#">
                        <i class="fas fa-angle-right"></i>
                        Attendance Management
                    </a>

                    <a href="#">
                        <i class="fas fa-angle-right"></i>
                        Performance Management
                    </a>

                    <a href="#">
                        <i class="fas fa-angle-right"></i>
                        HR Management
                    </a>

                    <a href="#">
                        <i class="fas fa-angle-right"></i>
                        Employee Offboarding
                    </a>

                    <a href="#">
                        <i class="fas fa-angle-right"></i>
                        HR Analytics
                    </a>

                </div>
            </div>

        </div>


        <!-- COPYRIGHT -->
        <div class="frontend-footer-bottom">
            <p>
                © {{ date('Y') }} Attenz. All Rights Reserved.
            </p>

            <p>
                Designed for smarter HR management.
            </p>
        </div>

    </div>
</footer>


<style>

/* MAIN FOOTER */
.frontend-footer {
    background: linear-gradient(135deg, #090e17 0%, #111c2b 100%);
    color: #fff;
    padding: 35px 0 0;
    font-family: inherit;
}

.frontend-footer .frontend-container {
    width: 100%;
    max-width: 1150px;
    margin: auto;
    padding: 0 18px;
    box-sizing: border-box;
}

/* GRID */
.frontend-footer-grid {
    display: grid;
    grid-template-columns: 1.3fr 0.8fr 1.3fr;
    gap: 40px;
    padding-bottom: 25px;
}

/* HEADINGS */
.frontend-footer h4 {
    font-size: 16px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 8px;
    letter-spacing: 0.7px;
}

.footer-heading-line {
    display: block;
    width: 35px;
    height: 2px;
    background: #16a6d9;
    border-radius: 5px;
    margin-bottom: 16px;
}

/* CONTACT */
.frontend-footer-contact {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.footer-contact-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 13px;
    line-height: 1.6;
    color: #cbd5e1;
}

.footer-contact-item > i {
    color: #16a6d9;
    width: 17px;
    min-width: 17px;
    font-size: 14px;
    margin-top: 4px;
    text-align: center;
}

/* LINKS */
.frontend-footer a {
    color: #cbd5e1;
    text-decoration: none;
    transition: all 0.3s ease;
}

.frontend-footer a:hover {
    color: #16a6d9;
}

/* EMAIL AND PHONE */
.footer-contact-links {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.footer-phone-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-whatsapp {
    color: #25D366 !important;
    font-size: 17px;
    transition: 0.3s ease;
}

.footer-whatsapp:hover {
    color: #fff !important;
    transform: scale(1.15);
}

/* QUICK LINKS */
.frontend-footer-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.frontend-footer-links a {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    color: #cbd5e1;
    font-size: 13px;
    line-height: 1.5;
    transition: all 0.3s ease;
}

.frontend-footer-links a i {
    color: #16a6d9;
    font-size: 12px;
    margin-top: 4px;
}

.frontend-footer-links a:hover {
    color: #16a6d9;
    transform: translateX(4px);
}

/* COPYRIGHT */
.frontend-footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.12);
    padding: 13px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.frontend-footer-bottom p {
    margin: 0;
    color: #94a3b8;
    font-size: 12px;
}

/* TABLET */
@media (max-width: 900px) {
    .frontend-footer-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
}

/* MOBILE */
@media (max-width: 600px) {

    .frontend-footer {
        padding-top: 28px;
    }

    .frontend-footer-grid {
        grid-template-columns: 1fr;
        gap: 22px;
        padding-bottom: 20px;
    }

    .frontend-footer h4 {
        font-size: 15px;
    }

    .footer-heading-line {
        margin-bottom: 12px;
    }

    .frontend-footer-bottom {
        flex-direction: column;
        gap: 5px;
        text-align: center;
    }

}

</style>