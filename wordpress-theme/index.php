<?php get_header(); ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title animate-on-scroll">
            Discover the Magic of Eastern India
        </h1>
        <p class="hero-subtitle animate-on-scroll">
            Experience authentic travel with personalized journeys to Bhutan, Darjeeling, Sikkim, and beyond
        </p>
        <a href="#destinations" class="hero-cta animate-on-scroll">Explore Destinations</a>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <span class="scroll-text">Scroll to explore</span>
        <div class="scroll-arrow">↓</div>
    </div>
</section>

<!-- What We Offer Section -->
<section class="section" id="what-we-offer">
    <div class="container">
        <h2 class="section-title animate-on-scroll">What We Offer</h2>
        <div class="offer-grid">
            <div class="offer-card animate-on-scroll">
                <div class="offer-icon">🗺️</div>
                <h3>Personalized Journeys</h3>
                <p>Custom travel experiences tailored to your preferences, budget, and schedule.</p>
            </div>
            <div class="offer-card animate-on-scroll">
                <div class="offer-icon">🏔️</div>
                <h3>Local Expertise</h3>
                <p>Deep knowledge of Eastern India's hidden gems and authentic cultural experiences.</p>
            </div>
            <div class="offer-card animate-on-scroll">
                <div class="offer-icon">🤝</div>
                <h3>24/7 Support</h3>
                <p>Round-the-clock assistance throughout your journey via WhatsApp and phone.</p>
            </div>
            <div class="offer-card animate-on-scroll">
                <div class="offer-icon">💎</div>
                <h3>Premium Quality</h3>
                <p>Carefully curated accommodations, transportation, and experiences.</p>
            </div>
        </div>
    </div>
</section>

<!-- Destinations Section -->
<section class="section destinations-section" id="destinations">
    <div class="container">
        <h2 class="section-title animate-on-scroll">Explore Our Destinations</h2>
        <p class="section-subtitle animate-on-scroll">
            From the mystical mountains of Bhutan to the tea gardens of Darjeeling, discover destinations that will leave you spellbound.
        </p>
        
        <div class="destinations-grid">
            <?php
            $destinations = new WP_Query(array(
                'post_type' => 'destinations',
                'posts_per_page' => 6,
                'orderby' => 'menu_order',
                'order' => 'ASC'
            ));
            
            if ($destinations->have_posts()) :
                while ($destinations->have_posts()) : $destinations->the_post();
                    $location = get_post_meta(get_the_ID(), '_destination_location', true);
                    $duration = get_post_meta(get_the_ID(), '_destination_duration', true);
                    $price_range = get_post_meta(get_the_ID(), '_destination_price_range', true);
            ?>
                <div class="destination-card animate-on-scroll">
                    <div class="destination-image" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>');">
                        <div class="destination-overlay">
                            <h3 class="destination-title"><?php the_title(); ?></h3>
                            <p class="destination-description"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                            <div class="destination-meta">
                                <?php if ($location) : ?>
                                    <span class="meta-item">📍 <?php echo esc_html($location); ?></span>
                                <?php endif; ?>
                                <?php if ($duration) : ?>
                                    <span class="meta-item">⏱️ <?php echo esc_html($duration); ?></span>
                                <?php endif; ?>
                                <?php if ($price_range) : ?>
                                    <span class="meta-item">💰 <?php echo esc_html($price_range); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="destination-content">
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                        <a href="<?php the_permalink(); ?>" class="destination-link">Learn More →</a>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <!-- Fallback destinations if no posts exist -->
                <div class="destination-card animate-on-scroll">
                    <div class="destination-image" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bhutan.jpg');">
                        <div class="destination-overlay">
                            <h3 class="destination-title">Bhutan</h3>
                            <p class="destination-description">The Land of the Thunder Dragon</p>
                            <div class="destination-meta">
                                <span class="meta-item">📍 Bhutan</span>
                                <span class="meta-item">⏱️ 7-10 days</span>
                                <span class="meta-item">💰 ₹45,000+</span>
                            </div>
                        </div>
                    </div>
                    <div class="destination-content">
                        <h3>Bhutan</h3>
                        <p>Discover the mystical kingdom with its ancient monasteries, pristine landscapes, and rich Buddhist culture.</p>
                        <a href="#" class="destination-link">Learn More →</a>
                    </div>
                </div>
                
                <div class="destination-card animate-on-scroll">
                    <div class="destination-image" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/darjeeling.jpg');">
                        <div class="destination-overlay">
                            <h3 class="destination-title">Darjeeling</h3>
                            <p class="destination-description">Queen of the Hills</p>
                            <div class="destination-meta">
                                <span class="meta-item">📍 West Bengal</span>
                                <span class="meta-item">⏱️ 5-7 days</span>
                                <span class="meta-item">💰 ₹25,000+</span>
                            </div>
                        </div>
                    </div>
                    <div class="destination-content">
                        <h3>Darjeeling</h3>
                        <p>Experience the charm of tea gardens, toy train rides, and panoramic views of the Kanchenjunga.</p>
                        <a href="#" class="destination-link">Learn More →</a>
                    </div>
                </div>
                
                <div class="destination-card animate-on-scroll">
                    <div class="destination-image" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/sikkim.jpg');">
                        <div class="destination-overlay">
                            <h3 class="destination-title">Sikkim</h3>
                            <p class="destination-description">Land of Mystic Beauty</p>
                            <div class="destination-meta">
                                <span class="meta-item">📍 Sikkim</span>
                                <span class="meta-item">⏱️ 6-8 days</span>
                                <span class="meta-item">💰 ₹30,000+</span>
                            </div>
                        </div>
                    </div>
                    <div class="destination-content">
                        <h3>Sikkim</h3>
                        <p>Explore the pristine beauty of the Himalayas with monasteries, lakes, and adventure activities.</p>
                        <a href="#" class="destination-link">Learn More →</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="destinations-cta animate-on-scroll">
            <a href="<?php echo esc_url(home_url('/destinations/')); ?>" class="btn-primary">View All Destinations</a>
        </div>
    </div>
</section>

<!-- Trip Tiers Section -->
<section class="section trip-tiers" id="trip-tiers">
    <div class="container">
        <h2 class="section-title animate-on-scroll">Choose Your Journey Style</h2>
        <p class="section-subtitle animate-on-scroll">
            We offer three distinct travel experiences to match your preferences and budget.
        </p>
        
        <div class="tiers-grid">
            <div class="tier-card animate-on-scroll">
                <div class="tier-header">
                    <h3 class="tier-title">Local Way</h3>
                    <div class="tier-price">₹15,000+</div>
                </div>
                <div class="tier-features">
                    <ul>
                        <li>✓ Local homestays and guesthouses</li>
                        <li>✓ Public transportation</li>
                        <li>✓ Basic meals included</li>
                        <li>✓ Local guide for key attractions</li>
                        <li>✓ WhatsApp support</li>
                    </ul>
                </div>
                <div class="tier-description">
                    <p>Perfect for budget-conscious travelers who want authentic local experiences.</p>
                </div>
                <a href="<?php echo esc_url(home_url('/trip-tiers/local-way/')); ?>" class="tier-cta">Learn More</a>
            </div>
            
            <div class="tier-card featured animate-on-scroll">
                <div class="tier-badge">Most Popular</div>
                <div class="tier-header">
                    <h3 class="tier-title">Clear Choice</h3>
                    <div class="tier-price">₹35,000+</div>
                </div>
                <div class="tier-features">
                    <ul>
                        <li>✓ Comfortable hotels and resorts</li>
                        <li>✓ Private transportation</li>
                        <li>✓ All meals included</li>
                        <li>✓ Professional guide throughout</li>
                        <li>✓ 24/7 phone support</li>
                        <li>✓ Customizable itinerary</li>
                    </ul>
                </div>
                <div class="tier-description">
                    <p>Our recommended option for the perfect balance of comfort and adventure.</p>
                </div>
                <a href="<?php echo esc_url(home_url('/trip-tiers/clear-choice/')); ?>" class="tier-cta">Learn More</a>
            </div>
            
            <div class="tier-card animate-on-scroll">
                <div class="tier-header">
                    <h3 class="tier-title">Your Trip Your Way</h3>
                    <div class="tier-price">₹75,000+</div>
                </div>
                <div class="tier-features">
                    <ul>
                        <li>✓ Luxury accommodations</li>
                        <li>✓ Premium transportation</li>
                        <li>✓ Fine dining experiences</li>
                        <li>✓ Expert local guide</li>
                        <li>✓ Dedicated trip coordinator</li>
                        <li>✓ Fully customizable</li>
                        <li>✓ Exclusive experiences</li>
                    </ul>
                </div>
                <div class="tier-description">
                    <p>Ultimate luxury experience with complete customization and exclusive access.</p>
                </div>
                <a href="<?php echo esc_url(home_url('/trip-tiers/your-trip-your-way/')); ?>" class="tier-cta">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section testimonials-section" id="testimonials">
    <div class="container">
        <h2 class="section-title animate-on-scroll">What Our Travelers Say</h2>
        
        <div class="testimonials-grid">
            <?php
            $testimonials = new WP_Query(array(
                'post_type' => 'testimonials',
                'posts_per_page' => 6,
                'orderby' => 'date',
                'order' => 'DESC'
            ));
            
            if ($testimonials->have_posts()) :
                while ($testimonials->have_posts()) : $testimonials->the_post();
                    $customer_name = get_post_meta(get_the_ID(), '_customer_name', true);
                    $customer_city = get_post_meta(get_the_ID(), '_customer_city', true);
                    $trip_destination = get_post_meta(get_the_ID(), '_trip_destination', true);
            ?>
                <div class="testimonial-card animate-on-scroll">
                    <div class="testimonial-content">
                        <div class="testimonial-quote">"</div>
                        <p><?php echo wp_trim_words(get_the_content(), 30); ?></p>
                    </div>
                    <div class="testimonial-author">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="author-image">
                                <?php the_post_thumbnail('thumbnail'); ?>
                            </div>
                        <?php endif; ?>
                        <div class="author-info">
                            <h4><?php echo esc_html($customer_name ?: get_the_title()); ?></h4>
                            <?php if ($customer_city) : ?>
                                <span class="author-location"><?php echo esc_html($customer_city); ?></span>
                            <?php endif; ?>
                            <?php if ($trip_destination) : ?>
                                <span class="trip-destination">Visited: <?php echo esc_html($trip_destination); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <!-- Fallback testimonials -->
                <div class="testimonial-card animate-on-scroll">
                    <div class="testimonial-content">
                        <div class="testimonial-quote">"</div>
                        <p>ClearEast Trip made our Bhutan journey absolutely magical. The attention to detail and local insights were incredible.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Priya Sharma</h4>
                            <span class="author-location">Mumbai</span>
                            <span class="trip-destination">Visited: Bhutan</span>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card animate-on-scroll">
                    <div class="testimonial-content">
                        <div class="testimonial-quote">"</div>
                        <p>Our Darjeeling trip was perfectly planned. The tea garden visits and toy train experience were highlights we'll never forget.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Rajesh Kumar</h4>
                            <span class="author-location">Delhi</span>
                            <span class="trip-destination">Visited: Darjeeling</span>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card animate-on-scroll">
                    <div class="testimonial-content">
                        <div class="testimonial-quote">"</div>
                        <p>The Sikkim adventure exceeded all expectations. The team's knowledge of local culture made all the difference.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Anita Patel</h4>
                            <span class="author-location">Bangalore</span>
                            <span class="trip-destination">Visited: Sikkim</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="testimonials-cta animate-on-scroll">
            <a href="<?php echo esc_url(home_url('/testimonials/')); ?>" class="btn-secondary">Read More Stories</a>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section contact-section" id="contact">
    <div class="container">
        <div class="contact-content">
            <div class="contact-info animate-on-scroll">
                <h2>Ready to Start Your Journey?</h2>
                <p>Let's create your perfect travel experience together. Get in touch with us today.</p>
                
                <div class="contact-methods">
                    <div class="contact-method">
                        <span class="method-icon">💬</span>
                        <div class="method-details">
                            <h4>WhatsApp</h4>
                            <p>Quick responses and instant quotes</p>
                            <a href="https://wa.me/919876543210" target="_blank" class="method-link">Start Chat</a>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <span class="method-icon">📞</span>
                        <div class="method-details">
                            <h4>Phone</h4>
                            <p>Speak directly with our travel experts</p>
                            <a href="tel:+919876543210" class="method-link">Call Now</a>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <span class="method-icon">📧</span>
                        <div class="method-details">
                            <h4>Email</h4>
                            <p>Detailed inquiries and custom plans</p>
                            <a href="mailto:hello@cleareasttrip.com" class="method-link">Send Email</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-container animate-on-scroll">
                <form class="contact-form" id="contactForm">
                    <h3>Send us a message</h3>
                    
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Your Phone">
                    </div>
                    
                    <div class="form-group">
                        <select name="destination" required>
                            <option value="">Select Destination</option>
                            <option value="Bhutan">Bhutan</option>
                            <option value="Darjeeling">Darjeeling</option>
                            <option value="Sikkim">Sikkim</option>
                            <option value="Dooars">Dooars</option>
                            <option value="Northeast India">Northeast India</option>
                            <option value="Custom">Custom Trip</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="message" placeholder="Tell us about your dream trip..." rows="4" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
