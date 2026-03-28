    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand -->
                <div class="footer-brand">
                    <a href="<?php echo SITE_URL; ?>" class="footer-logo">
                        <span class="logo-bracket">{'</span>
                        <span class="logo-text">Uğur Kaya</span>
                        <span class="logo-bracket">'}</span>
                    </a>
                    <p class="footer-description">
                        <?php echo sanitize($settings['site_description'] ?? SITE_DESCRIPTION); ?>
                    </p>
                    <div class="footer-social">
                        <a href="<?php echo GITHUB_URL; ?>" target="_blank" rel="noopener" aria-label="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="<?php echo LINKEDIN_URL; ?>" target="_blank" rel="noopener" aria-label="LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="<?php echo TWITTER_URL; ?>" target="_blank" rel="noopener" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="<?php echo INSTAGRAM_URL; ?>" target="_blank" rel="noopener" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-links">
                    <h4>Hızlı Bağlantılar</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>">Ana Sayfa</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/about.php">Hakkımda</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/portfolio.php">Portföy</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/blog.php">Blog</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/contact.php">İletişim</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div class="footer-links">
                    <h4>Hizmetler</h4>
                    <ul>
                        <li><a href="#">Web Geliştirme</a></li>
                        <li><a href="#">API Entegrasyonu</a></li>
                        <li><a href="#">Veritabanı Tasarımı</a></li>
                        <li><a href="#">Danışmanlık</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div class="footer-contact">
                    <h4>İletişim</h4>
                    <ul>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo $settings['email'] ?? SITE_EMAIL; ?>">
                                <?php echo sanitize($settings['email'] ?? SITE_EMAIL); ?>
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $settings['phone'] ?? SITE_PHONE); ?>">
                                <?php echo sanitize($settings['phone'] ?? SITE_PHONE); ?>
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php echo sanitize($settings['location'] ?? SITE_LOCATION); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Uğur Kaya. Tüm hakları saklıdır.</p>
                <p class="footer-code">
                    <span class="code-tag">&lt;?php</span> 
                    echo <span class="code-string">"Made with ❤️ and Code"</span>; 
                    <span class="code-tag">?&gt;</span>
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Scroll to Top -->
    <button class="scroll-top" id="scrollTop" aria-label="Yukarı Çık">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Custom JavaScript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
