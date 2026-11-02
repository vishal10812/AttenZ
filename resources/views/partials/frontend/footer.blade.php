<footer class="frontend-footer">

    <div class="frontend-container">

        <div class="frontend-footer-grid">


            {{-- ====================================================
                 CONTACT US
                 ==================================================== --}}

            <div class="frontend-footer-column">

                <h4>CONTACT US</h4>

                <div class="frontend-footer-contact">

                    <p>

                        <i class="fas fa-building"></i>

                        <span>
                            B 23, Sector 63 Rd, B Block, Sector 63, Noida,<br>
                            Uttar Pradesh 201301
                        </span>

                    </p>


                    <p>

                        <i class="fas fa-at"></i>

                        <a href="mailto:sales@attenz.in">
                            sales@attenz.in
                        </a>

                    </p>


                    <p>

                        <i class="fas fa-mobile-alt"></i>

                        <a href="tel:+918076363208">
                            +91 8076363208
                        </a>/<a href="tel:+911204007289">
                            +91 120 4007289
                        </a>

                    </p>


                    <p>

                        <i class="fas fa-globe"></i>

                        <a href="https://attenz.in/" target="_blank" rel="noopener noreferrer">

                           https://attenz.in

                        </a>

                    </p>

                </div>

            </div>


            {{-- ====================================================
                 QUICK LINK
                 ==================================================== --}}

            <div class="frontend-footer-column">

                <h4>QUICK LINK</h4>

                <div class="frontend-footer-links">


                    {{-- <a href="{{ route('landing.about') }}">
                        About Us
                    </a> --}}


                    <a href="{{ route('landing.contact') }}">
                        Contact Us
                    </a>


                    <a href="{{ route('landing.blogs') }}">
                        Blog
                    </a>


                    <a href="{{route('landing.privacy-policy')}}">
                        Privacy Policy
                    </a>


                    <a href="{{ route('landing.terms-conditions') }}" target="_blank" rel="noopener noreferrer">

                        Terms & Conditions

                    </a> 


                    <!--<a href="/refund-cancellation">-->
                    <!--    Refund & Cancellation-->
                    <!--</a>-->

                </div>

            </div>


            {{-- ====================================================
                 OUR SERVICES
                 ==================================================== --}}

            <div class="frontend-footer-column">

                <h4>OUR SERVICES</h4>

                <div class="frontend-footer-links">


                    <a href="{{ route('landing.blog.employee-attendance') }}">
                        Employee Attendance Management System
                    </a>


                    <a href="#">
                        Attendance Management
                    </a>


                    <a href="#">
                        Performance Management
                    </a>


                    <a href="#">
                        HR Management
                    </a>


                    <a href="#">
                        Employee Offboarding
                    </a>


                    <a href="#">
                        HR Analytics
                    </a>

                </div>

            </div>


        </div>

    </div>

</footer>


<style>
    /* ====================================================
       FOOTER
       ==================================================== */

    .frontend-footer {

        background: rgb(9 12 16);

        color: #ffffff;

        padding: 36px 0 24px;

    }


    .frontend-footer .frontend-container {

        width: 100%;

        max-width: 1120px;

        margin: 0 auto;

        padding: 0 20px;

        box-sizing: border-box;

    }


    /* ====================================================
       FOOTER GRID
       ==================================================== */

    .frontend-footer-grid {

        display: grid;

        grid-template-columns:
            1.3fr 1fr 1.3fr;

        gap: 70px;

    }


    /* ====================================================
       HEADINGS
       ==================================================== */

    .frontend-footer h4 {

        margin: 0 0 18px;

        color: #ffffff;

        font-size: 18px;

        font-weight: 700;

        line-height: 1.2;

    }


    /* ====================================================
       CONTACT
       ==================================================== */

    .frontend-footer-contact {

        display: flex;

        flex-direction: column;

        gap: 8px;

    }


    .frontend-footer-contact p {

        display: flex;

        align-items: flex-start;

        gap: 10px;

        margin: 0;

        color: #ffffff;

        font-size: 14px;

        line-height: 1.8;

    }


    .frontend-footer-contact i {

        width: 14px;

        min-width: 14px;

        margin-top: 5px;

        color: #ffffff;

        font-size: 13px;

        text-align: center;

    }


    .frontend-footer a {

        color: #ffffff;

        text-decoration: none;

        transition: 0.25s ease;

    }


    .frontend-footer a:hover {

        color: #d9edf8;

    }


    /* ====================================================
       LINKS
       ==================================================== */

    .frontend-footer-links {

        display: flex;

        flex-direction: column;

        gap: 9px;

    }


    .frontend-footer-links a {

        color: #ffffff;

        font-size: 14px;

        line-height: 1.5;

    }


    .frontend-footer-links a:hover {

        color: #d9edf8;

        padding-left: 2px;

    }


    /* ====================================================
       RESPONSIVE
       ==================================================== */

    @media (max-width: 900px) {

        .frontend-footer-grid {

            grid-template-columns: repeat(2, 1fr);

            gap: 40px;

        }

    }


    @media (max-width: 600px) {

        .frontend-footer {

            padding: 35px 0 25px;

        }


        .frontend-footer-grid {

            grid-template-columns: 1fr;

            gap: 30px;

        }


        .frontend-footer h4 {

            font-size: 17px;

        }

    }
</style>