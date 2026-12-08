    <!-- Footer Start -->
    <footer class="main-footer">
        <div class="container">
            <style>
                /* Footer Override for Dark Theme */
                .main-footer {
                    background: #1f1f1f !important;
                    background-image: none !important;
                    padding-top: 60px;
                    padding-bottom: 30px;
                    color: #ababab;
                }
                .main-footer h3 {
                    color: #fddb53 !important;
                    margin-bottom: 25px;
                    position: relative;
                    padding-bottom: 12px;
                    font-weight: 700;
                }
                .main-footer h3::after {
                    content: '';
                    position: absolute;
                    left: 0;
                    bottom: 0;
                    width: 50px;
                    height: 3px;
                    background: #fddb53;
                    border-radius: 2px;
                }
                .main-footer .footer-links ul li a {
                    color: #ababab;
                }
                .main-footer .footer-links ul li a:hover {
                    color: #fddb53;
                }
                .main-footer .about-footer-content p {
                    color: #ababab;
                }
                .main-footer .footer-info-box p {
                    color: #ababab;
                }
                .main-footer .footer-info-box strong {
                    color: #ffffff;
                }
                /* Scrollable services list */
                .services-scroll-list {
                    max-height: 450px;
                    width: 100%; /* Responsive width */
                    max-width: 230px; /* Keep desktop limit */
                    overflow-y: auto;
                    padding-right: 15px;
                    margin-bottom: 20px;
                }
    
                /* Custom Scrollbar for services */
                .services-scroll-list::-webkit-scrollbar {
                    width: 6px;
                }
                .services-scroll-list::-webkit-scrollbar-track {
                    background: #2a2a2a;
                    border-radius: 4px;
                }
                .services-scroll-list::-webkit-scrollbar-thumb {
                    background: rgba(253, 219, 83, 0.45);
                    border-radius: 4px;
                }
                .footer-copyright {
                    border-top: 1px solid var(--dark-divider-color);
                    padding: 14px 0px 6px !important;
                }
                
                /* 3D Circular Social Icons */
                .main-footer .footer-social-links ul {
                    padding: 0;
                    margin: 0;
                    display: flex;
                    gap: 1px;
                    list-style: none;
                }
                .main-footer .footer-social-links ul li a {
                    width: 42px;
                    height: 42px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 50%;
                    background: #2a2a2a;
                    color: #ababab;
                    font-size: 16px;
                    text-decoration: none;
                    box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.4), 
                                -4px -4px 10px rgba(60, 60, 60, 0.15), 
                                inset 1px 1px 2px rgba(255, 255, 255, 0.05);
                    transition: all 0.3s ease;
                }
                .main-footer .footer-social-links ul li a i {
                    color: #ababab;
                    transition: color 0.3s ease;
                }
                .main-footer .footer-social-links ul li a:hover {
                    background: #fddb53;
                    transform: translateY(-4px);
                    box-shadow: 0 8px 15px rgba(253, 219, 83, 0.3),
                                inset 1px 1px 2px rgba(255, 255, 255, 0.5);
                }
                .main-footer .footer-social-links ul li a:hover i {
                    color: #1f1f1f !important;
                }
                .main-footer .footer-links {
                    max-width: 100%;
                    margin: 0;
                    padding-left: 0;
                }

                 @media (max-width: 991px) {
                    .services-scroll-list {
                        max-width: 100%;
                    }
                    .quick-links-col {
                        padding-left: 15px !important; /* Reset desktop padding */
                        margin-bottom: 15px;
                    }

                    .main-footer {
                        padding: 0px 10px;
                    }

                    .main-footer .footer-logo {
                        margin-top: 40px;
                    }

                     .main-footer .about-footer-content p {
                    font-size: 14px;
                    line-height: 1.6;
                }

                .about-footer {
                   margin-bottom: 15px;
                }

                .main-footer h3 {
                    margin-bottom: 15px;
                    font-size: 18px;
                }

                .main-footer .footer-links ul li {
                    margin-bottom: 5px;
                }

                .main-footer .footer-links ul li a {
                    font-size: 14px;
                }

                .footer-copyright-text p {
                    font-size: 13px;
                }

                .footer-info-box p {
                    font-size: 14px;
                }
                }

                /* 3D Scroll to Top Button */
                #scrollTopBtn {
                    position: fixed;
                    bottom: 30px;
                    right: 30px;
                    width: 50px;
                    height: 50px;
                    background: #fddb53;
                    color: #1f1f1f;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 20px;
                    cursor: pointer;
                    z-index: 1000;
                    opacity: 0;
                    visibility: hidden;
                    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                    box-shadow: 0 6px 0 #d9bc3d, 0 10px 20px rgba(0, 0, 0, 0.2);
                    border: none;
                    outline: none;
                }

                #scrollTopBtn.show {
                    opacity: 1;
                    visibility: visible;
                    transform: translateY(0);
                }

                #scrollTopBtn:hover {
                    background: #ffec85;
                    transform: translateY(-3px);
                    box-shadow: 0 9px 0 #d9bc3d, 0 15px 25px rgba(0, 0, 0, 0.25);
                }

                #scrollTopBtn:active {
                    transform: translateY(4px);
                    box-shadow: 0 2px 0 #d9bc3d, 0 5px 10px rgba(0, 0, 0, 0.2);
                }

                @media (max-width: 768px) {
                    #scrollTopBtn {
                        bottom: 20px;
                        right: 20px;
                        width: 45px;
                        height: 45px;
                        font-size: 18px;
                    }
                }
            </style>

            <div class="row">
                <!-- COL 1: Logo, Desc, Social -->
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="about-footer">
                        <div class="footer-logo mb-4">
                            <img src="/estheti-hospital/images/logo_white.png" alt="Esthetix Dental">
                        </div>
                        <div class="about-footer-content mb-4">
                            <p>At Esthetix Dental, we're more than just a dental clinic we're a team dedicated to transforming smiles and enhancing lives. With a commitment to quality, advanced technology, and compassionate care, we provide a range of dental services tailored to each patient's unique needs.</p>
                        </div>
                        <div class="footer-social-links">
                            <ul>
                                <li><a href="https://www.facebook.com/Esthetix.Dental.Clinic" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="https://www.instagram.com/esthetixdental.in" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>   
                                <li><a href="https://www.youtube.com/@esthetix.dental" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>   
                                <li><a href="https://in.pinterest.com/esthetixdentalcare/" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- COL 2: Quick Links -->
                <div class="col-lg-3 col-md-6 col-12 mb-4 quick-links-col" style="padding-left: 50px;">
                    <div class="footer-links">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="/estheti-hospital/about">About Us</a></li>
                            <li><a href="/estheti-hospital/services">Services</a></li>
                            <li><a href="/estheti-hospital/doctor">Doctors</a></li>
                            <li><a href="/estheti-hospital/gallery">Gallery</a></li>
                            <li><a href="/estheti-hospital/blogs">Blog</a></li>
                            <li><a href="/estheti-hospital/testimonials">Testimonials</a></li>
                            <li><a href="/estheti-hospital/contact">Contact</a></li>
                        </ul>
                    </div>
                </div>

                <!-- COL 3: Services (Scrollable) -->
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="footer-links">
                        <h3>Services</h3>
                        <div class="services-scroll-list">
                            <ul>
                                <?php if (!empty($sidebar_services)): ?>
                                    <?php foreach ($sidebar_services as $sidebar_service): ?>
                                        <li>
                                            <a href="/estheti-hospital/service-details/<?= urlencode($sidebar_service['slug']) ?>">
                                                <?= htmlspecialchars($sidebar_service['service_name']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li><a href="/estheti-hospital/services">View All Services</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- COL 4: Contact Us -->
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="footer-links footer-contact-box">
                        <h3>Contact Us</h3>
                        
                        <div class="footer-info-box mb-4">
                            <p><strong><i class="fa-solid fa-location-dot" style="color:#fddb53"></i> Secunderabad:</strong><br>
                                # 4-12-050, AOC Main Rd<br>
                                Adj. Ghanshyam Super Market<br>
                                Krishnapuri Colony<br> West Marredpally<br>
                                Secunderabad – 500026<br>
                                <a href="tel:9581006663"><strong style="color:#ababab"><i class="fa-solid fa-phone" style="color:#fddb53"></i> 9581006663</strong></a>
                            </p>
                        </div>

                        <hr style="border-top: 1px solid rgba(255, 255, 255, 1.55); margin: 20px 0;">

                        <div class="footer-info-box">
                            <p><strong><i class="fa-solid fa-location-dot" style="color:#fddb53"></i> Jubilee Hills:</strong><br>
                                Plot No. 293, Road No. 78<br>
                                Near Padmalaya Studios<br> Film Nagar, Jubilee Hills<br>
                                Hyderabad – 500110<br>
                                <a href="tel:8341497999"><strong style="color:#ababab"><i class="fa-solid fa-phone" style="color:#fddb53"></i> 8341497999</strong></a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Copyright Section Start -->
            <div class="footer-copyright">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <!-- Footer Copyright Start -->
                        <div class="footer-copyright-text">
                            							<p>© 2025 Esthetix Dental Hospitals. All Rights Reserved. </p>
                        </div>
                        <!-- Footer Copyright End -->
                    </div>
                </div>
            </div>
            <!-- Footer Copyright Section End -->
        </div>
    </footer>
    <!-- Footer End -->
    
    <!-- 3D Scroll to Top Button -->
    <button id="scrollTopBtn" title="Go to top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <!-- Jquery Library File -->
    <script src="/estheti-hospital/js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="/estheti-hospital/js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="/estheti-hospital/js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="/estheti-hospital/js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="/estheti-hospital/js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="/estheti-hospital/js/jquery.waypoints.min.js"></script>
    <script src="/estheti-hospital/js/jquery.counterup.min.js"></script>
    <!-- Magnific js file -->
    <script src="/estheti-hospital/js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="/estheti-hospital/js/SmoothScroll.js"></script>
    <!-- Parallax js -->
    <script src="/estheti-hospital/js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="/estheti-hospital/js/gsap.min.js"></script>
    <script src="/estheti-hospital/js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="/estheti-hospital/js/SplitText.js"></script>
    <script src="/estheti-hospital/js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="/estheti-hospital/js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Wow js file -->
    <script src="/estheti-hospital/js/wow.js"></script>
    <!-- Main Custom js file with cache busting -->
    <script src="/estheti-hospital/js/function.js?v=<?php echo file_exists(__DIR__ . '/js/function.js') ? filemtime(__DIR__ . '/js/function.js') : '1.0'; ?>"></script>

    <script>
        // Scroll to Top Logic
        const scrollTopBtn = document.getElementById("scrollTopBtn");

        window.addEventListener("scroll", () => {
            if (window.pageYOffset > 300) {
                scrollTopBtn.classList.add("show");
            } else {
                scrollTopBtn.classList.remove("show");
            }
        });

        scrollTopBtn.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
          const scrollContainer = document.querySelector(".team-scroll");
          if (!scrollContainer) return;
          const leftArrow = document.querySelector(".scroll-arrow.left");
          const rightArrow = document.querySelector(".scroll-arrow.right");
        
          let scrollSpeed = 1.2;
          let scrollPos = 0;
          let animationFrame;
        
          function autoScroll() {
            scrollPos += scrollSpeed;
            if (scrollPos >= scrollContainer.scrollWidth / 2) {
              scrollPos = 0;
            }
            scrollContainer.style.transform = `translateX(-${scrollPos}px)`;
            animationFrame = requestAnimationFrame(autoScroll);
          }
        
          // Start auto-scroll
          autoScroll();
        
          // Pause on hover
          scrollContainer.addEventListener("mouseenter", () => cancelAnimationFrame(animationFrame));
          scrollContainer.addEventListener("mouseleave", autoScroll);
        
          // Manual Arrows
          leftArrow.addEventListener("click", () => {
            scrollPos -= 300;
            if (scrollPos < 0) scrollPos = 0;
            scrollContainer.style.transform = `translateX(-${scrollPos}px)`;
          });
        
          rightArrow.addEventListener("click", () => {
            scrollPos += 300;
            scrollContainer.style.transform = `translateX(-${scrollPos}px)`;
          });
        });
        </script>
        
</body>
</html>
