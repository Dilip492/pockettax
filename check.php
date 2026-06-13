<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Testimonials | Pocket Tax - Client Reviews</title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Swiper JS (modern slider) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* Testimonials Container */
        .testimonials-page {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 24px;
        }



        /* Section Title */
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            color: #083a2a;
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .section-title .separator {
            width: 70px;
            height: 4px;
            background: #2e8b57;
            margin: 0 auto;
            border-radius: 4px;
        }

        /* ========== SWIPER SLIDER STYLES (Testimonial Carousel) ========== */
        .testimonials-slider-container {
            position: relative;
            margin-bottom: 50px;
            padding: 10px 0 30px;
        }

        .swiper {
            overflow: hidden;
            padding: 20px 5px 40px 5px;
        }

        .testimonial-slide {
            height: auto;
            display: flex;
        }

        /* Testimonial Card (Slider) */
        .testimonial-card {
            background: #ffffff;
            border-radius: 28px;
            padding: 32px 30px;
            /* box-shadow: 0 12px 32px rgba(0, 0, 0, 0.06); */
            transition: all 0.3s ease;
            border: 1px solid #eef3ef;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .testimonial-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 40px rgba(0, 0, 0, 0.1);
            border-color: #cfe3d8;
        }

        /* Client Avatar / Image */
        .client-avatar {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
        }

        .avatar-img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e0f0e6;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .avatar-placeholder {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, #d4e6dd, #eef8f2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 600;
            color: #2e8b57;
            border: 2px solid #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .client-info {
            flex: 1;
        }

        .client-name {
            font-size: 20px;
            font-weight: 800;
            color: #083a2a;
            margin-bottom: 4px;
        }

        .review-date {
            font-size: 12px;
            color: #8aa99a;
            letter-spacing: 0.3px;
        }

        /* Star Rating */
        .stars {
            margin: 16px 0 14px;
        }

        .stars i {
            color: #ffb83b;
            font-size: 16px;
            margin-right: 3px;
        }

        .stars i.far,
        .stars i.fa-star-half-alt {
            color: #ffb83b;
        }

        /* Review Text */
        .review-text {
            color: #4a6b5c;
            font-size: 15px;
            line-height: 1.65;
            margin-bottom: 20px;
            flex: 1;
        }

        /* Read More Link */
        .read-more {
            color: #2e8b57;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: gap 0.2s ease;
            margin-top: 8px;
        }

        .read-more:hover {
            gap: 12px;
            color: #1a5a3a;
        }

        /* Swiper Navigation Buttons */
        .swiper-button-next,
        .swiper-button-prev {
            background: #ffffff;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.2s;
            color: #2e8b57;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 20px;
            font-weight: bold;
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            background: #2e8b57;
            color: white;
            transform: scale(1.05);
        }

        .swiper-pagination-bullet {
            background: #c1dbc9;
            opacity: 0.6;
        }

        .swiper-pagination-bullet-active {
            background: #2e8b57;
            opacity: 1;
        }

        /* Google Rating Banner */
        .google-rating {
            background: #ffffff;
            border-radius: 24px;
            padding: 28px 35px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef3ef;
            margin: 40px 0 60px 0;
        }

        .google-rating .rating-score {
            font-size: 44px;
            font-weight: 800;
            color: #083a2a;
        }

        .google-rating .stars-large {
            margin: 10px 0;
        }

        .google-rating .stars-large i {
            color: #ffb83b;
            font-size: 20px;
            margin: 0 2px;
        }

        .google-rating .rating-text {
            color: #5a7c6b;
            font-size: 16px;
            font-weight: 500;
        }






        @media (max-width: 768px) {
            .testimonials-page {
                padding: 40px 16px;
            }

            .testimonials-hero {
                padding: 55px 20px;
                border-radius: 24px;
            }

            .testimonials-hero h1 {
                font-size: 36px;
            }

            .section-title h2 {
                font-size: 30px;
            }

            .testimonial-card {
                padding: 24px 20px;
            }

            .avatar-img,
            .avatar-placeholder {
                width: 56px;
                height: 56px;
                font-size: 26px;
            }

            .client-name {
                font-size: 18px;
            }

            .google-rating .rating-score {
                font-size: 36px;
            }

            .swiper-button-next,
            .swiper-button-prev {
                width: 38px;
                height: 38px;
            }
        }

        /* additional micro-interactions */
        .testimonial-card i.fa-quote-left {
            opacity: 0.1;
            position: absolute;
            bottom: 20px;
            right: 25px;
            font-size: 56px;
            color: #2e8b57;
            pointer-events: none;
        }
    </style>
</head>

<body>
    <div class="testimonials-page">



        <!-- Section Title -->
        <div class="section-title">
            <h2>What Our Clients Say</h2>
            <div class="separator"></div>
        </div>

        <!-- Testimonial Slider / Carousel (Swiper JS) -->
        <div class="testimonials-slider-container">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                    <!-- Slide 1 - Danny Alcantara Marte with image -->
                    <div class="swiper-slide testimonial-slide">
                        <div class="testimonial-card">
                            <i class="fas fa-quote-left"></i>
                            <div class="client-avatar">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Danny Alcantara" class="avatar-img">
                                <div class="client-info">
                                    <div class="client-name">Danny Alcantara Marte</div>
                                    <div class="review-date">3 June 2023</div>
                                </div>
                            </div>
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="review-text">Excellent service! This business is amazing. Once you visit it, receive a great assistance from the employees, understanding your questions and giving you full support. I felt completely confident with my tax filing. Highly recommended!</p>
                            <a href="#" class="read-more">Read more <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Slide 2 - Nishtha Manocha with image -->
                    <div class="swiper-slide testimonial-slide">
                        <div class="testimonial-card">
                            <i class="fas fa-quote-left"></i>
                            <div class="client-avatar">
                                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Nishtha Manocha" class="avatar-img">
                                <div class="client-info">
                                    <div class="client-name">Nishtha Manocha</div>
                                    <div class="review-date">22 May 2023</div>
                                </div>
                            </div>
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="review-text">My experience with Tax by Ash has been amazing. She is responsive and knowledgeable. She answered all my queries very patiently. I am glad I chose her for my taxes — professional and stress-free process from start to finish.</p>
                            <a href="#" class="read-more">Read more <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Slide 3 - Jyoti Narwal with image -->
                    <div class="swiper-slide testimonial-slide">
                        <div class="testimonial-card">
                            <i class="fas fa-quote-left"></i>
                            <div class="client-avatar">
                                <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Jyoti Narwal" class="avatar-img">
                                <div class="client-info">
                                    <div class="client-name">Jyoti Narwal</div>
                                    <div class="review-date">19 May 2023</div>
                                </div>
                            </div>
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="review-text">10/10 for her service. She is so kind and I'm really happy with her service. Definitely recommend my friends to file their tax from her. Quick turnaround and very affordable. A truly delightful experience!</p>
                            <a href="#" class="read-more">Read more <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Slide 4 - chetan kumar with image -->
                    <div class="swiper-slide testimonial-slide">
                        <div class="testimonial-card">
                            <i class="fas fa-quote-left"></i>
                            <div class="client-avatar">
                                <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Chetan Kumar" class="avatar-img">
                                <div class="client-info">
                                    <div class="client-name">chetan kumar</div>
                                    <div class="review-date">17 May 2023</div>
                                </div>
                            </div>
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="review-text">Very convenient & excellent customer service. Everything was done online smoothly, they guided me every step. Super fast and reliable. Will definitely use again next year!</p>
                            <a href="#" class="read-more">Read more <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Additional 5th testimonial for slider demo – Priya Sharma -->
                    <div class="swiper-slide testimonial-slide">
                        <div class="testimonial-card">
                            <i class="fas fa-quote-left"></i>
                            <div class="client-avatar">
                                <img src="https://randomuser.me/api/portraits/women/89.jpg" alt="Priya Sharma" class="avatar-img">
                                <div class="client-info">
                                    <div class="client-name">Priya Sharma</div>
                                    <div class="review-date">10 April 2023</div>
                                </div>
                            </div>
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="review-text">Ash is a true professional. She helped me maximize my returns and explained everything clearly. I was nervous about my taxes but she made the whole process simple and stress-free. Highly recommended for everyone!</p>
                            <a href="#" class="read-more">Read more <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                </div>
                <!-- Navigation Arrows -->
                <div class="swiper-pagination"></div>
            </div>
        </div>
        <!-- <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div> -->

        <!-- Google Rating Banner (exactly as reference) -->
        <div class="google-rating">
            <div class="rating-score">4.9</div>
            <div class="stars-large">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="rating-text">Google rating score: 4.9 of 5, based on 418 reviews</div>
        </div>


    </div>

    <!-- Swiper JS initialization -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 28,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 2,
                    spaceBetween: 32,
                },
                1280: {
                    slidesPerView: 3,
                    spaceBetween: 35,
                }
            },
            speed: 700,
            grabCursor: true,
        });
    </script>
</body>

</html>