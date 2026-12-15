<!-- ============================================
     FOOTER SECTION (AURA BOTANICAL BORDER STYLE)
============================================= -->
<footer class="relative z-10 text-[#10231e] overflow-hidden text-center md:text-left"
        style="background-color: #efeee2;">

    <!-- Leaf pattern covering the full footer (ពណ៌ស្រាលជាង និងតិចជាងមុន) -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
         style="background-image: url('https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/leaf-pattern.webp');
                background-size: 360px 360px; background-repeat: repeat; background-position: top left;
                -webkit-mask-image: radial-gradient(ellipse at center, transparent 25%, black 75%);
                mask-image: radial-gradient(ellipse at center, transparent 25%, black 75%);
                opacity: 0.28;
                filter: brightness(1.15) contrast(0.85);">
    </div>

    <!-- Center Monstera Leaf (all screen sizes) -->
    <div aria-hidden="true" class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 flex items-center justify-center z-0">
        <img src="https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/plate-leaf.webp" alt="" draggable="false"
             class="w-[13rem] md:w-[22rem] lg:w-[24rem] h-auto opacity-[0.18] -rotate-12">
    </div>

    <div class="relative z-10 w-full px-5 sm:px-8 lg:px-[4.5%] pt-4 sm:pt-5 pb-4">
        <div class="w-full">

            <!-- 3-Column Main Grid -->
            <div class="grid grid-cols-1 md:grid-cols-[41.5fr_33.2fr_25.3fr] gap-8 md:gap-x-8 text-[13.5px] leading-[1.55]">

                <!-- Column 1: OUR STORY -->
                <div class="md:max-w-[21rem]">
                    <h4 class="font-sans text-[10.5px] font-semibold uppercase tracking-[0.2em] text-[#10231e]/70 mb-2.5">
                        OUR STORY
                    </h4>
                    <p class="text-[#6ea583] font-normal text-[13px] sm:text-[13.5px] leading-[1.75]">
                        Inspired by Phnom Penh's rooftop nights and the warmth of Khmer hospitality, AURA blends Mekong Modern cuisine with craft cocktails and a garden setting above Bassac Lane.
                    </p>
                    <p class="mt-3.5 text-[#6ea583] font-normal text-[13px] sm:text-[13.5px] leading-[1.75]">
                        AURA is a place for discovery, celebration, and connection — charcoal-grilled Wagyu, hand-shaken cocktails, and an open-air garden lounge in the heart of Phnom Penh.
                    </p>
                </div>

                <!-- Column 2: VISIT & OPENING HOURS -->
                <div class="space-y-6">
                    <div>
                        <h4 class="font-sans text-[10.5px] font-semibold uppercase tracking-[0.2em] text-[#10231e]/70 mb-2.5">
                            VISIT
                        </h4>
                        <p class="text-[#10231e]">2nd Floor, Street 29 &amp; Street 308</p>
                        <p class="text-[#10231e]">Sangkat Tonle Bassac, Khan Chamkarmon, Phnom Penh</p>
                        <a href="https://maps.app.goo.gl/nLT65oUxsH11EoxY9"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-3.5 inline-block text-[#10231e] underline underline-offset-4 decoration-[#10231e] hover:opacity-70 transition">
                            Directions
                        </a>
                    </div>

                    <div>
                        <h4 class="font-sans text-[10.5px] font-semibold uppercase tracking-[0.2em] text-[#10231e]/70 mb-2.5">
                            OPENING HOURS
                        </h4>
                        <p class="text-[#10231e]/60">Monday – Sunday</p>
                        <p class="text-[#10231e]">11:30 AM – 01:00 AM</p>

                        <p class="mt-2.5 text-[#10231e]/60">Lunch</p>
                        <p class="text-[#10231e]">11:30 AM – 03:30 PM</p>

                        <p class="mt-2.5 text-[#10231e]/60">Dinner</p>
                        <p class="text-[#10231e]">05:00 PM – 01:00 AM</p>
                    </div>
                </div>

                <!-- Column 3: CONTACT & FOLLOW US ON SOCIAL MEDIA -->
                <div class="space-y-6">
                    <div>
                        <h4 class="font-sans text-[10.5px] font-semibold uppercase tracking-[0.2em] text-[#10231e]/70 mb-2.5">
                            CONTACT
                        </h4>
                        <ul class="text-[#10231e]">
                            <li><a href="mailto:sales@auracambodia.asia" class="hover:underline">sales@auracambodia.asia</a></li>
                            <li><a href="tel:+85592663389" class="hover:underline">+855 92 663 389</a></li>
                            <li><a href="tel:+85598663389" class="hover:underline">+855 98 663 389</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-sans text-[10.5px] font-semibold uppercase tracking-[0.2em] text-[#10231e]/70 mb-2.5">
                            FOLLOW US ON SOCIAL MEDIA
                        </h4>
                        <div class="flex flex-wrap items-center justify-center md:justify-start gap-2.5">
                            @php
                                $socials = [
                                    ['Instagram', 'https://www.instagram.com/aura_phnompenh_/?hl=en', 'fa-instagram'],
                                    ['Facebook',  'https://www.facebook.com/Aura.PhnomPenh/',          'fa-facebook-f'],
                                    ['TikTok',    'https://www.tiktok.com/@aura.phnompenh',            'fa-tiktok'],
                                    ['WhatsApp',  'https://wa.me/85598663389',                         'fa-whatsapp'],
                                    ['Telegram',  'https://t.me/auraphnompenh',                        'fa-telegram'],
                                ];
                            @endphp
                            @foreach($socials as [$name, $href, $icon])
                                <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $name }}"
                                   class="w-10 h-10 rounded-full border border-[#10231e]/20 bg-white/40 hover:bg-[#10231e] hover:text-[#efeee2] flex items-center justify-center text-[#10231e] transition">
                                    <i class="fa-brands {{ $icon }} text-[15px]"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Bar: Copyright & Links -->
            <div class="mt-7 pt-3.5 border-t border-[#10231e]/15 flex flex-col md:flex-row items-center justify-between gap-2.5 text-[12px] text-[#10231e]/70">
                <p>&copy; 2026 AURA Phnom Penh</p>
                <nav aria-label="Footer navigation" class="flex flex-wrap items-center justify-center md:justify-end gap-x-4 gap-y-1">
                    <a href="{{ url('about') }}" class="hover:text-[#10231e] transition">Our Story</a>
                    <a href="{{ url('menu') }}" class="hover:text-[#10231e] transition">Menu</a>
                    <a href="{{ url('events') }}" class="hover:text-[#10231e] transition">Private Events</a>
                    <a href="{{ url('contact') }}" class="hover:text-[#10231e] transition">Contact Us</a>
                </nav>
            </div>
        </div>
    </div>
</footer>