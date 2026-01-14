{{-- Google Analytics Event Tracking --}}
@php
    $settings = \App\Models\Setting::first();
    $gaActive = $settings ? ($settings->google_analytics_active ?? true) : false;
    $gaId = $settings->google_analytics_id ?? null;
    $gtmId = $settings->google_tag_manager_id ?? null;
@endphp

@if($gaActive && ($gaId || $gtmId))
<script>
    // Google Analytics Event Tracking Fonksiyonları
    function trackEvent(category, action, label = '', value = null) {
        @if($gtmId)
        // Google Tag Manager için
        if (typeof dataLayer !== 'undefined') {
            dataLayer.push({
                'event': 'custom_event',
                'eventCategory': category,
                'eventAction': action,
                'eventLabel': label,
                'eventValue': value
            });
        }
        @elseif($gaId)
        // Google Analytics 4 için
        if (typeof gtag !== 'undefined') {
            gtag('event', action, {
                'event_category': category,
                'event_label': label,
                'value': value
            });
        }
        @endif
    }

    // İlan görüntüleme tracking
    @if(isset($listing))
    document.addEventListener('DOMContentLoaded', function() {
        trackEvent('İlan', 'Görüntüleme', '{{ $listing->title }}', {{ $listing->id ?? 0 }});
        
        @if($listing->category)
        trackEvent('İlan', 'Kategori', '{{ $listing->category->name }}');
        @endif
        
        @if($listing->city)
        trackEvent('İlan', 'Şehir', '{{ $listing->city->name }}');
        @endif
    });
    @endif

    // Form gönderimi tracking
    document.addEventListener('DOMContentLoaded', function() {
        // Yorum formu
        const reviewForm = document.querySelector('form[action*="yorum"]');
        if (reviewForm) {
            reviewForm.addEventListener('submit', function() {
                trackEvent('İlan', 'Yorum Gönderimi', 'Yorum Formu');
            });
        }

        // İlan ekleme formu
        const listingForm = document.querySelector('form[action*="ilan-ekle"]');
        if (listingForm) {
            listingForm.addEventListener('submit', function() {
                trackEvent('İlan', 'Yeni İlan', 'İlan Ekleme');
            });
        }

        // Arama tracking
        const searchForm = document.querySelector('form[action*="listings"] input[name="search"]');
        if (searchForm) {
            searchForm.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && this.value.trim()) {
                    trackEvent('Arama', 'Kelime Arama', this.value);
                }
            });
        }

        // Telefon butonu tıklama
        document.querySelectorAll('a[href^="tel:"]').forEach(function(link) {
            link.addEventListener('click', function() {
                trackEvent('İletişim', 'Telefon', this.href.replace('tel:', ''));
            });
        });

        // WhatsApp butonu tıklama
        document.querySelectorAll('a[href*="wa.me"], a[href*="whatsapp"]').forEach(function(link) {
            link.addEventListener('click', function() {
                trackEvent('İletişim', 'WhatsApp', 'WhatsApp İletişim');
            });
        });

        // Harita görüntüleme
        const mapElement = document.querySelector('[id*="map"], iframe[src*="maps"], [class*="map"]');
        if (mapElement) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        trackEvent('İlan', 'Harita Görüntüleme', 'Google Maps');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            observer.observe(mapElement);
        }
    });
</script>
@endif
