@extends('frontend.layouts.frontend')

{{-- @section('title', 'Home') --}}
@section('meta_title', $seoMeta->meta_title ?? 'Meta IT Services')
@section('meta_keywords', $seoMeta->meta_keywords ?? '')
@section('meta_description', $seoMeta->meta_description ?? '')

@push('frontend-styles')
    <style>
        .dm-services-section {
            padding: 50px 0;
            /* min-height: 800px; */
            /* 👈 important */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            margin-top: 98px;

        }



        /* LEFT */
        .mc-badge {
            font-size: 25px;
            font-weight: 700;
            line-height: 41px;
            letter-spacing: 0;
            color: #0F6FD8;
        }

        .dm-title {
            font-size: 50px;
            font-weight: 700;
            color: #ffffff;
            line-height: 60px;
            letter-spacing: 0;
            margin-bottom: 15px;
            max-width: 640px;
            /* margin-top: 20px; */
        }

        .dm-subtitle {
            font-size: 25px;
            font-weight: 700;
            line-height: 41px;
            letter-spacing: 0;
            color: #ffffff;
            margin-bottom: 20px;
            max-width: 478px;

        }

        .dm-desc {
            font-size: 16px;
            font-weight: 400;
            line-height: 160%;
            letter-spacing: 0;
            color: #ffffff;
            max-width: 500px;
            margin-bottom: 30px;
        }

        /* BUTTON */
        .dm-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            background: #0F6FD8;
            color: #ffffff;
            border-radius: 12px;
            font-weight: 600;
            font-size: 20px;
            font-weight: 700;
            line-height: 25px;
            letter-spacing: 0;
            text-decoration: none;
            transition: 0.3s ease;
            width: 274px;
            height: 67px;

        }

        .dm-btn:hover {
            background: #e1542f;
            color: #fff;
        }

        /* RIGHT IMAGE */
        .mc-right-img {
            width: 776px;
            max-width: 100%;
            height: 437px;
            display: flex;
            align-items: center;
        }

        /* MOBILE */
        @media (max-width: 991px) {

            .dm-services-section {
                padding: 70px 0;
                text-align: center;
            }

            .dm-desc {
                max-width: 100%;
                margin-left: auto;
                margin-right: auto;
            }
        }

        /* ==================================== industry ====================================== */

        .industries-section {
            background: rgba(15, 111, 216, 0.25);
            padding: 40px 0;
            font-family: Inter;

            /* max-width: 90%; */
            margin-right: 0px;
            margin-top: 18px;
        }



        /* Top Text */
        .industry-tag {
            font-size: 28px;
            font-weight: 500;
            line-height: 160%;
            color: #0F6FD8;
            display: block;
            margin-bottom: 20px;
        }

        .industry-heading {
            font-size: 41px;
            font-weight: 700;
            line-height: 59px;
            color: #000000;
            margin-bottom: 20px;
        }

        .industry-heading span {
            border-bottom: 6px solid #0F6FD8;
        }

        .industry-desc {
            font-size: 16px;
            line-height: 160%;
            max-width: 900px;
            margin: 0 auto 60px;
        }

        /* Dark Box */
        .industry-box {
            background: #1A1F2E;
            /* padding: 70px 60px; */
            margin-top: 20px;
            padding: 30px;
            height: auto;
            padding-bottom: 20px;
            font-family: Inter;
        }

        .industry-card {
            background: #ffffff;
            width: 300px;
            height: 200px;
            border-radius: 9px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            /* position: relative; */

        }

        .industry-card img {


            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 10px;
        }



        .indus-heading {
            font-size: 32px;
            font-weight: 700;
            /* line-height: 25; */
            letter-spacing: 0;
            color: #0F6FD8;
            /* margin-top: 12px; */
        }

        /* Right Content */
        .industry-long-desc {
            color: #ffffff;
            font-size: 16px;
            line-height: 160%;
            margin-bottom: 35px;
            max-width: 1079px;
        }

        /* Button */
        .industry-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 200px;
            height: 45px;
            background: #0F6FD8;
            border-radius: 12px;

            font-size: 22px;
            font-weight: 700;
            line-height: 25px;
            color: #ffffff;
            text-decoration: none;

            transition: background 0.5s ease-in-out;
            /* 🔥 smooth hover */
        }

        /* 🔥 HOVER EFFECT */
        .industry-btn:hover {
            background: linear-gradient(90deg, #1A1F2E, #0F6FD8);
            transform: translateY(-2px);

        }


        /* Responsive */
        @media (max-width: 992px) {
            .industry-heading {
                font-size: 38px;
                line-height: 46px;
            }

            .industry-card {
                width: 100%;
                /* height: auto; */
                padding: 40px 20px;
                margin-bottom: 40px;
            }



            .industry-box {
                padding: 50px 20px;
                height: 100%;
            }


        }

        @media (max-width: 991px) {
            .industry-card h4 {
                font-size: 25px;
            }
        }

        @media (max-width: 767px) {
            .industry-card img {
                width: 309px !important;
                height: 200px !important;

            }

            .industry-card {
                width: 80% !important;
                height: 200px !important;

            }
        }

        .explore-btn {
            width: 435px;
            height: 67px;
            background: #1A1F2E;
            color: #ffffff;

            font-size: 28px;
            font-weight: 700;
            line-height: 25px;
            font-family: Inter;

            border: none;
            border-radius: 12px;
            cursor: pointer;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 40px auto;

            /* 🔥 IMPORTANT */
            transform: scale(1);
            transition: background 0.5s ease-in-out,
        }

        .explore-btn:hover {
            background: linear-gradient(90deg, #0F6FD8 40%, #1A1F2E 60%);
            transform: scale(1.01);
        }
    </style>
@endpush



@section('frontend-content')



    <section class="dm-services-section" style="background-image: url('{{ asset('frontend/images/hero-img.png') }}');">

        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT COLUMN -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h1 class="dm-title">Solutions That Speak Your Industry’s Language</h1>

                    {{-- <h4 class="dm-subtitle">
                        Customized Marketing Solutions That Deliver Results, Every Time
                    </h4> --}}

                    <p class="dm-desc">
                        Meta IT is a blend of industry experience and innovation. We provide customized digital marketing
                        and technology services for various companies. Our goal is to enable measurable growth and drive a
                        brand presence that can harness long-term resonance for your brand

                    </p>

                    {{-- <a href="#" class="dm-btn">Start Your Project</a> --}}
                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-lg-6 text-center d-flex align-items-center ">
                    <img src="{{ asset('frontend/images/industry/industry.png') }}" alt="Digital Marketing"
                        class="mc-right-img">
                </div>

            </div>
        </div>
    </section>


    {{-- -------------------- industry ======================= --}}


    <section class="industries-sectio ">
        <div class="container-fluid text-center industries-section">
            <span class="industry-tag"> Spanning All Across the Globe</span>

            <h2 class="industry-heading">
                International <span> Digital Marketing</span> Agency

            </h2>

            <p class="industry-desc">
                Rooted in the USA, reaching beyond state lines and across seas.
            </p>
        </div>

        <!-- Inner Container -->
        <div id="industriesContainer">
            @include('frontend.pages.industry-items', ['industries' => $industries])
        </div>

        <button class="explore-btn" id="loadMoreBtn" @if (!$industries->hasMorePages()) style="display: none;" @endif>
            Explore More Industries
        </button>

    </section>

@endsection


@push('frontend-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentPage = 1;
            let isLoading = false;
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            const industriesContainer = document.getElementById('industriesContainer');

            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function(e) {
                    e.preventDefault();

                    if (isLoading) return;

                    isLoading = true;
                    currentPage++;

                    // Show loading state
                    loadMoreBtn.disabled = true;
                    const originalText = loadMoreBtn.textContent;
                    loadMoreBtn.textContent = 'Loading...';

                    fetch(`{{ route('industries.load-more') }}?page=${currentPage}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Append new industries
                                industriesContainer.insertAdjacentHTML('beforeend', data.html);

                                // Hide button if no more pages
                                if (!data.hasMore) {
                                    loadMoreBtn.style.display = 'none';
                                } else {
                                    loadMoreBtn.disabled = false;
                                    loadMoreBtn.textContent = originalText;
                                }

                                // Scroll to new content
                                const newItems = industriesContainer.querySelectorAll(
                                    '.industry-box:last-child');
                                if (newItems.length > 0) {
                                    newItems[0].scrollIntoView({
                                        behavior: 'smooth',
                                        block: 'start'
                                    });
                                }
                            } else {
                                console.error('Error loading industries:', data.message);
                                loadMoreBtn.disabled = false;
                                loadMoreBtn.textContent = originalText;
                                if (typeof toastr !== 'undefined') {
                                    toastr.error(data.message || 'Error loading more industries');
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            loadMoreBtn.disabled = false;
                            loadMoreBtn.textContent = originalText;
                            if (typeof toastr !== 'undefined') {
                                toastr.error('An error occurred while loading more industries');
                            }
                        })
                        .finally(() => {
                            isLoading = false;
                        });
                });
            }
        });
    </script>
@endpush
