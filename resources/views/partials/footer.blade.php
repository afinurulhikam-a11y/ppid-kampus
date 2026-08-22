<!-- Footer -->
    <footer>
        <div class="footer-content">
            <!-- Kolom 1: Contact Info -->
            <div class="footer-section footer-contact">
                <h3>Politeknik Negeri Semarang</h3>
                <div class="contact-info">
                    <p class="address">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ __('messages.footer.address') }}
                    </p>
                    <p class="contact">
                        <i class="fas fa-envelope"></i>
                        {{ __('messages.footer.email_label') }}: sekretariat[at]polines.ac.id
                    </p>
                    <p class="contact">
                        <i class="fas fa-phone"></i>
                        {{ __('messages.footer.phone') }}: 024 7473417, 7499585, 7499586
                    </p>
                    <p class="contact">
                        <i class="fas fa-fax"></i>
                        Fax: 024 747239
                    </p>
                </div>
                
                <div class="social-media">
                    <h4>Social Media</h4>
                    <div class="social-icons">
                        <a href="https://www.instagram.com/PolinesOfficial/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://x.com/PolinesOfficial" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.facebook.com/PolinesOfficial" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://web.telegram.org/#/im?p=@polinesbot" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <a href="https://www.youtube.com/@PolinesOfficial" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Kolom 2: QR Code & App Download -->
            <div class="footer-section footer-qr">
                <h3>{{ __('messages.footer.quick_links') }}</h3>
                <div class="qr-code">
                    <img src="{{ asset('assets/qr-code-ppid.png') }}" alt="QR Code PPID" width="120" height="120">
                    <a href="https://drive.google.com/file/d/1DosGT69ZeugQcTCgRUyczpHj6RDqOjtd/view" target="_blank" class="download-app-btn">
                        <i class="fas fa-download"></i>
                        <span>Download .apk</span>
                    </a>
                </div>
            </div>
            
            <!-- Kolom 3: Operating Hours -->
            <div class="footer-section footer-hours">
                <h3>{{ __('messages.footer.operating_hours') }}</h3>
                <div class="operating-hours">
                    <div class="schedule">
                        <h4><i class="far fa-clock"></i> {{ __('messages.footer.monday_thursday') }}</h4>
                        <p>09:00 - 15:00 WIB</p>
                        <small>{{ __('messages.footer.break_time') }}: 12:00 - 13:00 WIB</small>
                    </div>
                    <div class="schedule">
                        <h4><i class="far fa-clock"></i> {{ __('messages.footer.friday') }}</h4>
                        <p>09:00 - 15:30 WIB</p>
                        <small>{{ __('messages.footer.break_time') }}: 11:30 - 13:00 WIB</small>
                    </div>
                </div>
            </div>
            
            <!-- Kolom 4: Map -->
            <div class="footer-section footer-map">
                <h3>Lokasi Polines</h3>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps?q=Politeknik+Negeri+Semarang,+Jl.+Prof.+Sudarto,+Tembalang,+Semarang&output=embed&z=16" 
                        width="100%" 
                        height="180" 
                        style="border:0; border-radius: 8px;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>{{ __('messages.footer.copyright') }}</p>
        </div>
    </footer>