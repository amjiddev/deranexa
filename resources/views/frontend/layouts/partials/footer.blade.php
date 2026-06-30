<style>
    .site-footer {
        background: #1A1F2E;
        padding: 60px 0;
        color: #fff;
        font-family: Inter;
        margin-top: 150px;
        position: relative;
    }

    /* LOGO BOX */
    .footer-logo-box {
        width: 213px;
        height: 149px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        margin-bottom: 20px;
    }

    .footer-logo-box img {
        width: 176px;
        height: 109px;
        object-fit: contain;
    }

    /* DESC */
    .footer-desc {
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 400;
        letter-spacing: 0;
        line-height: 162%;
        margin-bottom: 20px;
        max-width: 405px;
    }

    /* CONTACT */
    .footer-contact {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
    }

    .footer-contact li {
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 14px;
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 300;
        letter-spacing: 0;
    }

    .footer-contact li i {
        color: #0F6FD8;
        font-size: 20px;
    }

    /* SOCIAL */
    .footer-social {
        display: flex;
        gap: 12px;
    }

    .footer-social i {
        font-size: 20px;
    }

    .footer-social a {
        width: 40px;
        height: 40px;
        background: #FAFAFA;
        /* color: #1A1F2E; */
        color: #0F6FD8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        text-decoration: none;
    }

    .footer-social a:hover {
        background: #1A1F2E;
        color: #fff;
    }

    /* TITLES */
    .footer-title {
        color: #FFFFFF;
        font-size: 25px;
        font-weight: 700;
        letter-spacing: 0;
        line-height: 25px;
        margin-bottom: 18px;
    }

    /* LINKS */
    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
        cursor: pointer;
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 300;
        letter-spacing: 0;
        line-height: 162%;
        transition: all 0.4s ease-in-out;
    }

    .footer-links li a {
        text-decoration: none;
        color: #FFFFFF;
        font-size: 16px;
    }

    .footer-links li a:hover {
        /* color: #dcdcdc; */
        color: #0F6FD8;


    }

    /* QUESTION */
    .footer-question {
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 999;
    }

    .footer-question span {
        color: #000000;
    }

    .footer-question img {
        width: 60px;
    }

    /* MOBILE */
    @media (max-width: 767px) {

        .footer-logo-box {
            margin: 0 auto 20px;
        }

        .footer-desc {
            text-align: center;
            margin: 0 auto 20px;
        }

        .footer-social {
            justify-content: center;
        }

        .footer-title {
            margin-top: 20px;
        }

        .footer-links li {
            font-size: 16px !important;
        }
        .footer-question img {
        width: 50px;
    }
    }

    /* CTA WRAPPER */
    .footer-cta-wrapper {
        position: absolute;
        top: -80px;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        z-index: 10;
    }


    /* CTA BOX */
    .footer-cta {
        max-width: 1286px;
        margin: 0 auto;
        background: #0F6FD8;
        padding: 35px 20px;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        height: 100px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* LEFT TEXT */
    .footer-cta-left {
        color: #fff;
        font-size: 30px;
        font-weight: 600;
        line-height: 1.35;
        max-width: 989px;
        letter-spacing: 0;
    }

    /* RIGHT */
    .footer-cta-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cta-icon {
        width: 80px;
        height: 80px;
        background: #ffffff;
        color: #0F6FD8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .cta-icon i {
        font-size: 50px;
    }

    /* TEXT */
    .cta-text span {
        display: block;
        color: #fff;
        font-size: 20px;
        font-weight: 600;
        line-height: 100%;
        margin-top: 10px;

    }

    .cta-text p {
        display: block;
        color: #fff;
        font-size: 25px;
        font-weight: 600;
        line-height: 100%;
        margin-top: 10px;
    }

    /* MOBILE */
    @media (max-width: 768px) {
        .footer-cta {
            max-width: 600px;
        }

        .footer-cta-left {
            font-size: 24px;
        }

        .cta-icon {
            width: 60px;
            height: 60px;

        }

        .cta-icon i {
            font-size: 40px;
        }

        .cta-text span {

            font-size: 18px;

        }

        .cta-text p {

            font-size: 18px;
        }

        .footer-question {

            /* position: absolute;
            bottom: -75px; */
        }
    }

    @media (max-width: 767px) {
        .footer-cta {
            max-width: 350px;
            /* height: auto; */
        }

        .footer-cta-left {
            font-size: 12px;
        }

        .cta-icon {
            width: 23px;
            height: 23px;

        }

        .cta-icon i {
            font-size: 14px;
        }

        .cta-text span {

            font-size: 10px;

        }

        .cta-text p {

            font-size: 12px !important;
        }

        /* .footer-question {

            position: absolute;
            bottom: -75px;
        } */

        .footer-cta-wrapper {
            position: absolute;
            top: -80px;
            left: 50%;
            transform: translateX(-50%);

        }

        .footer-logo-box {
            width: 162px;
            height: 110px;

        }

        .footer-logo-box img {
            width: 150px;
            height: 84px;
            object-fit: contain;
        }
    }

    /* ================== model  css ===================== */

    /* MODAL SIZE */
    .question-modal {
        width: 100%;
        max-width: 330px;
        border-radius: 20px;
        overflow: hidden;
    }

    /* HEADER */
    .question-header {
        background: #1A1F2E;
        border: none;
    }

    .question-header img {
        width: 30px;
    }

    .question-header h6 {
        font-family: Inter;
        font-size: 11px;
        font-weight: 700px;
        line-height: 41px;
    }

    /* BODY */
    .question-body {
        background: #E3F2FF;
        padding: 20px 30px;

    }

    /* HEADING */
    .form-heading {
        font-family: Inter;
        font-size: 13px;
        font-weight: 500px;
        line-height: 18px;
        color: #000000;
        max-width: 364px;
    }

    /* INPUTS */
    .question-input {
        width: 100%;
        max-width: 381px;
        height: 30px;
        background: #E3F2FF;
        border: 1px solid #0F6FD8;
        border-radius: 12px;
        padding: 0 15px;
        margin-bottom: 8px;
        font-family: 'Lexend Deca', sans-serif;
        font-size: 12px;
    }

    .question-input option {
        font-size: 12px;
        color: #000000;

    }

    .message-input {
        height: 60px;
        padding-top: 10px;

    }

    /* SEND BUTTON */
    .send-btn {
        width: 100px;
        height: 30px;
        background: #1A1F2E;
        color: #fff;
        border: none;
        border-radius: 12px;
        font-size: 14px;
    }

    /* MOBILE RESPONSIVE */
    @media (max-width: 576px) {
        .question-modal {
            width: 100%;
        }

        .question-input {
            width: 100%;
        }
    }

    .form-label-custom {
        font-family: Inter;
        font-size: 12px;
        font-weight: 700px;
        line-height: 41px;
        color: #000000;
        margin-bottom: 0px;
        display: block;
    }

    .small {
        font-family: Inter;
        font-size: 12px;
    }


    /* ❌ backdrop blur & dark bg remove */
    .modal-backdrop {
        background: transparent !important;
    }

    /* RIGHT aligned modal */
    .question-modal-right .modal-dialog {
        position: fixed;
        right: 20px;
        top: 53%;
        transform: translateY(-50%);
        margin: 0;
        max-width: 450px;
        /* adjust width */
    }

    /* Animation (right se slide) */
    .question-modal-right.fade .modal-dialog {
        transform: translate(100%, -50%);
        transition: transform 0.4s ease;
    }

    .question-modal-right.show .modal-dialog {
        transform: translate(0, -50%);
    }

    .tooltip-inner {
        background-color: #111;
        color: #fff;
        font-size: 13px;
        padding: 8px 12px;
        border-radius: 6px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    }

    .tooltip.bs-tooltip-top .tooltip-arrow::before {
        border-top-color: #111;
    }

    .hr-line {
        border: 0;
        border-top: 2px solid #ffffff;
        margin: 20px auto;
    }
</style>
<footer class="site-footer">
    <!-- FOOTER CTA -->
    <div class="footer-cta-wrapper">
        <div class="footer-cta">
            <div class="footer-cta-left">
                Let’s talk about how we can
                transform your business!
            </div>

            <div class="footer-cta-right">
                <div class="cta-icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div class="cta-text">
                    <span>Interested in working?</span>
                    @if (setting('email'))
                        <p><a href="mailto:{{ setting('email') }}" class="text-white text-decoration-none hover-primary">
                                {{ setting('email') }}
                            </a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row ">

            <!-- COLUMN 1 (WIDE) -->
            <div class="col-lg-4 col-md-6 mb-4 col">
                {{-- <div class="footer-logo-box">
                    @if (setting('site_logo'))
                        <img src="{{ asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name') }}">
                    @endif
                </div> --}}
                <h5 class="footer-title">About Meta IT Services</h5>


                <p class="footer-desc">
                    Meta IT is a digital marketing and IT solution company that delivers intelligent tech and
                    data-driven marketing. We offer scalable solutions at comprehensive rate plans to help modern
                    businesses grow.

                </p>

                <ul class="footer-contact">
                    @if (setting('email'))
                        <li><i class="fa-solid fa-envelope"></i> <a href="mailto:{{ setting('email') }}"
                                class="text-white text-decoration-none hover-primary">
                                {{ setting('email') }}
                            </a></li>
                    @endif
                    @if (setting('phone'))
                        <li><i class="fa-solid fa-phone"></i> <a href="tel:{{ cleanPhone(setting('phone')) }}"
                                class="text-white text-decoration-none hover-primary">
                                {{ setting('phone') }}
                            </a></li>
                    @endif
                    @if (setting('address'))
                        <li><i class="fa-solid fa-location-arrow"></i> {{ setting('address') }}</li>
                    @endif
                </ul>

                <div class="footer-social">
                    @if (setting('facebook'))
                        <a href="{{ setting('facebook') }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                    @endif
                    @if (setting('twitter'))
                        <a href="{{ setting('twitter') }}" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                    @endif
                    @if (setting('linkedin'))
                        <a href="{{ setting('linkedin') }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                    @endif
                    @if (setting('instagram'))
                        <a href="{{ setting('instagram') }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    @endif
                </div>
            </div>

            <!-- COLUMN 2 -->
            <div class="col-lg-2 col-md-6 mb-4 col-6">
                <h5 class="footer-title">Services</h5>
                <ul class="footer-links">
                    <li> <a href="https://metaitservices.co/service/digital-marketing">Digital Marketing</a></li>
                    <li><a href="https://metaitservices.co/service/software-development">Software Development</a></li>
                    <li><a href="https://metaitservices.co/service/artificial-intelligence">Artificial Intelligence</a>
                    </li>
                    <li><a href="https://metaitservices.co/service/cloud-devops">Cloud DevOps</a></li>
                    <li><a href="https://metaitservices.co/service/advisory-strategy">Advisory Strategy</a></li>
                    <li><a href="https://metaitservices.co/service/data-analytics">Data Analytics</a></li>
                    <li><a href="https://metaitservices.co/service/workflow-automation">Workflow Automation</a></li>
                </ul>
            </div>

            <!-- COLUMN 3 -->
            <div class="col-lg-2 col-md-6 mb-4 col-6">
                <h5 class="footer-title">Industries</h5>
                <ul class="footer-links">
                    <li><a href="https://metaitservices.co/industry/healthcare">Healthcare & Life</a></li>
                    <li><a href="https://metaitservices.co/industry/education-and-edtech">Education & Tech</a></li>
                    <li><a href="https://metaitservices.co/industry/retail-and-ecommerce">Retail & Ecommerce</a></li>
                    <li><a href="https://metaitservices.co/industry/finance-and-fintech">Finance Tech</a></li>
                    <li><a href="https://metaitservices.co/industry/startups-saas">Startup & SaaS</a></li>
                </ul>
            </div>

            <!-- COLUMN 4 -->
            <div class="col-lg-2 col-md-6 mb-4 col-6">
                <h5 class="footer-title">Usefull Links</h5>
                <ul class="footer-links">
                    <li><a href="https://metaitservices.co/case-studies">Case-studies</a></li>
                    <li><a href="https://metaitservices.co/services">Services</a></li>
                    <li><a href="https://metaitservices.co/blogs">Blogs</a></li>
                    <li><a href="https://metaitservices.co/privacy-policy">Privacy Policy</a></li>
                    <li><a href="https://metaitservices.co/terms-and-conditions">Terms & Condition</a></li>
                    <li><a href="https://metaitservices.co/disclaimer">Disclaimer</a></li>
                    <li><a href="https://metaitservices.co/blogs/write-for-us">Write For Us</a></li>
                </ul>
            </div>

            <!-- COLUMN 5 -->
            <div class="col-lg-2 col-md-6 mb-4 col-6 position-relative ">
                <h5 class="footer-title">Locations</h5>
                <ul class="footer-links">
                    <li>USA</li>
                    <li>Canada</li>
                    <li>UK</li>
                    <li>Australia</li>
                    <li>UAE</li>
                </ul>



            </div>

        </div>
        <div class="hr-line"></div>
        <p class="text-center mb-0">Copyright © 2026 | META IT SERVICES ® | All right reserved</p>
    </div>

    <div class="modal fade question-modal-right" id="questionModal" tabindex="-1">
        <div class="modal-dialog ">
            <div class="modal-content question-modal">

                <!-- HEADER -->
                <div class="modal-header question-header">
                    <div class="d-flex align-items-center gap-4">
                        <img src="{{ asset('frontend/images/footer-img.png') }}" alt="">
                        <h6 class="mb-0 text-white">Have A Question</h6>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- BODY -->
                <div class="modal-body question-body">
                    <h6 class="form-heading">Enter your question below and a representative will get right back to you.
                    </h6>
                    <form class="mt" action="{{ route('question.submit') }}" method="post" id="questionForm">
                        @csrf

                        {{-- Name (required) --}}
                        <input id="q_name" name="name" type="text" class="question-input required"
                            placeholder="Enter your name">
                        <span class="text-danger" id="error_name"></span>

                        {{-- Country (required) --}}
                        <select id="q_country" name="country" class="question-input required">
                            <option value="">Select country</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="USA">USA</option>
                            <option value="UK">UK</option>
                            <option value="Canada">Canada</option>
                        </select>
                        <span class="text-danger" id="error_country"></span>

                        {{-- Email (required) --}}
                        <input id="q_email" name="email" type="email" class="question-input required"
                            placeholder="Enter your email">
                        <span class="text-danger" id="error_email"></span>

                        {{-- Message (required) --}}
                        <textarea id="q_message" name="message" class="question-input message-input required"
                            placeholder="Write your message"></textarea>
                        <span class="text-danger" id="error_message"></span>

                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="agree" name="agree"
                                value="1">
                            <label class="form-check-label small" for="agree">
                                By submitting you agree to receive SMS or emails for the provided channel.
                                Rates may be applied.
                            </label>
                        </div>

                        <div class="col-12 form-group mb-3">
                            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                            <div class="w-100" id="questionCaptcha"
                                data-sitekey="{{ config('services.recaptcha.sitekey') }}">
                            </div>
                            <span class="text-danger" id="error_grecaptcha"></span>
                        </div>

                        <button type="submit" class="send-btn mt-2">Send</button>
                    </form>

                </div>

            </div>
        </div>
    </div>
    <div class="footer-question" data-bs-target="#questionModal" id="footerQuestion">

        <img src="{{ asset('frontend/images/footer-img.png') }}" alt="">
        <span>CHAT</span>
    </div>



</footer>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // Tooltip initialize
        var footerQuestion = document.getElementById('footerQuestion');
        var tooltip = new bootstrap.Tooltip(footerQuestion, {
            title: "Need help? Ask us anything",
            placement: "top"
        });

        // Click par modal open
        footerQuestion.addEventListener('click', function() {
            var modal = new bootstrap.Modal(document.getElementById('questionModal'));
            modal.show();
        });

    });
</script>
