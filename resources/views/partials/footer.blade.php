<!-- Footer -->
    <footer>
        <div class="footer-content">
            <!-- Kolom 1: Contact Info -->
            <div class="footer-section footer-contact">
                <h2>Politeknik Negeri Semarang</h2>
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
                    <h3>Social Media</h3>
                    <div class="social-icons">
                        <a href="https://www.instagram.com/PolinesOfficial/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg class="social-svg" viewBox="0 0 448 512" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M224.3 141a115 115 0 1 0 -.6 230 115 115 0 1 0 .6-230zm-.6 40.4a74.6 74.6 0 1 1 .6 149.2 74.6 74.6 0 1 1 -.6-149.2zm93.4-45.1a26.8 26.8 0 1 1 53.6 0 26.8 26.8 0 1 1 -53.6 0zm129.7 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM399 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg>
                        </a>
                        <a href="https://x.com/PolinesOfficial" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                            <svg class="social-svg" viewBox="0 0 448 512" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M357.2 48L427.8 48 273.6 224.2 455 464 313 464 201.7 318.6 74.5 464 3.8 464 168.7 275.5-5.2 48 140.4 48 240.9 180.9 357.2 48zM332.4 421.8l39.1 0-252.4-333.8-42 0 255.3 333.8z"/></svg>
                        </a>
                        <a href="https://www.facebook.com/PolinesOfficial" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <svg class="social-svg" viewBox="0 0 512 512" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M512 256C512 114.6 397.4 0 256 0S0 114.6 0 256C0 376 82.7 476.8 194.2 504.5l0-170.3-52.8 0 0-78.2 52.8 0 0-33.7c0-87.1 39.4-127.5 125-127.5 16.2 0 44.2 3.2 55.7 6.4l0 70.8c-6-.6-16.5-1-29.6-1-42 0-58.2 15.9-58.2 57.2l0 27.8 83.6 0-14.4 78.2-69.3 0 0 175.9C413.8 494.8 512 386.9 512 256z"/></svg>
                        </a>
                        <a href="https://web.telegram.org/#/im?p=@polinesbot" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                            <svg class="social-svg" viewBox="0 0 512 512" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M256 8a248 248 0 1 0 0 496 248 248 0 1 0 0-496zM371 176.7c-3.7 39.2-19.9 134.4-28.1 178.3-3.5 18.6-10.3 24.8-16.9 25.4-14.4 1.3-25.3-9.5-39.3-18.7-21.8-14.3-34.2-23.2-55.3-37.2-24.5-16.1-8.6-25 5.3-39.5 3.7-3.8 67.1-61.5 68.3-66.7 .2-.7 .3-3.1-1.2-4.4s-3.6-.8-5.1-.5c-2.2 .5-37.1 23.5-104.6 69.1-9.9 6.8-18.9 10.1-26.9 9.9-8.9-.2-25.9-5-38.6-9.1-15.5-5-27.9-7.7-26.8-16.3 .6-4.5 6.7-9 18.4-13.7 72.3-31.5 120.5-52.3 144.6-62.3 68.9-28.6 83.2-33.6 92.5-33.8 2.1 0 6.6 .5 9.6 2.9 2 1.7 3.2 4.1 3.5 6.7 .5 3.2 .6 6.5 .4 9.8z"/></svg>
                        </a>
                        <a href="https://www.youtube.com/@PolinesOfficial" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <svg class="social-svg" viewBox="0 0 576 512" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M549.7 124.1C543.5 100.4 524.9 81.8 501.4 75.5 458.9 64 288.1 64 288.1 64S117.3 64 74.7 75.5C51.2 81.8 32.7 100.4 26.4 124.1 15 167 15 256.4 15 256.4s0 89.4 11.4 132.3c6.3 23.6 24.8 41.5 48.3 47.8 42.6 11.5 213.4 11.5 213.4 11.5s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zM232.2 337.6l0-162.4 142.7 81.2-142.7 81.2z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Kolom 2: QR Code & App Download -->
            <div class="footer-section footer-qr">
                <h2>{{ __('messages.footer.quick_links') }}</h2>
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
                <h2>{{ __('messages.footer.operating_hours') }}</h2>
                <div class="operating-hours">
                    <div class="schedule">
                        <h3><i class="fas fa-clock"></i> {{ __('messages.footer.monday_thursday') }}</h3>
                        <p>09:00 - 15:00 WIB</p>
                        <small>{{ __('messages.footer.break_time') }}: 12:00 - 13:00 WIB</small>
                    </div>
                    <div class="schedule">
                        <h3><i class="fas fa-clock"></i> {{ __('messages.footer.friday') }}</h3>
                        <p>09:00 - 15:30 WIB</p>
                        <small>{{ __('messages.footer.break_time') }}: 11:30 - 13:00 WIB</small>
                    </div>
                </div>
            </div>
            
            <!-- Kolom 4: Map -->
            <div class="footer-section footer-map">
                <h2>Lokasi Polines</h2>
                <div class="map-container">
                    <iframe 
                        title="Peta lokasi Politeknik Negeri Semarang"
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