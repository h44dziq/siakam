@php $compact = $compact ?? false; @endphp

<footer class="site-footer {{ $compact ? 'is-compact' : '' }}" aria-label="Informasi institusi">
    <div class="footer-main">
        <div class="footer-identity">
            <span class="footer-seal">
                <img src="{{ asset('images/logo-upn.png') }}" alt="Logo UPN Veteran Jakarta" width="50" height="50">
            </span>
            <div>
                <p class="footer-kicker">Fakultas Ilmu Komputer</p>
                <p class="footer-univ">Universitas Pembangunan Nasional<br>&ldquo;Veteran&rdquo; Jakarta</p>
                @unless ($compact)
                    <p class="footer-note">SIAKAM mencatat, menangani, dan mengevaluasi laporan fasilitas kampus dalam satu alur yang dapat ditelusuri.</p>
                @endunless
            </div>
        </div>

        <div class="footer-col">
            <h4>Kunjungi</h4>
            <p>Jl. RS. Fatmawati, Pondok Labu<br>Jakarta Selatan 12450</p>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Fakultas+Ilmu+Komputer+UPN+Veteran+Jakarta"
               target="_blank" rel="noopener">Petunjuk arah</a>
        </div>

        <div class="footer-col">
            <h4>Hubungi</h4>
            <a href="mailto:fik@upnvj.ac.id">fik@upnvj.ac.id</a>
            <a href="https://wa.me/6285184554123" target="_blank" rel="noopener">+62 851-8455-4123</a>
        </div>

        <div class="footer-col footer-hours">
            <h4>Waktu layanan</h4>
            <div class="hours-group">
                <span class="hours-day">Senin &ndash; Kamis</span>
                <p>08.00 &ndash; 16.00 WIB<span class="hours-break">Istirahat 12.00 &ndash; 13.00 WIB</span></p>
            </div>
            <div class="hours-group">
                <span class="hours-day">Jumat</span>
                <p>08.00 &ndash; 16.30 WIB<span class="hours-break">Istirahat 11.30 &ndash; 13.00 WIB</span></p>
            </div>
        </div>

        <div class="footer-col">
            <h4>Ikuti</h4>
            <div class="footer-links">
                <a href="https://www.instagram.com/fikupnvj/" target="_blank" rel="noopener">Instagram</a>
                <a href="https://www.youtube.com/@fikupnvj" target="_blank" rel="noopener">YouTube</a>
            </div>
        </div>
    </div>

    <div class="footer-base">
        <span>&copy; {{ now()->year }} SIAKAM &middot; FIK UPN &ldquo;Veteran&rdquo; Jakarta</span>
        <span>Kampus Pondok Labu &middot; Jakarta Selatan</span>
    </div>
</footer>
