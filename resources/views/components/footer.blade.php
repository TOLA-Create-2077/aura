<!-- ============================================
     FOOTER SECTION (AURA BOTANICAL BORDER STYLE)
============================================= -->
<footer class="relative z-10 text-[#10231e] overflow-hidden flex flex-col justify-center min-h-[calc(100vh-var(--header-h,0px)-var(--cta-h,0px))] text-center md:text-left"
        style="background-color: #efeee2;">

    <!-- Leaf pattern covering the full footer -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
         style="background-image: url('https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/leaf-pattern.webp');
                background-size: 360px 360px; background-repeat: repeat; background-position: top left;
                -webkit-mask-image: radial-gradient(ellipse at center, transparent 15%, black 65%);
                mask-image: radial-gradient(ellipse at center, transparent 15%, black 65%);
                opacity: 0.6;
                filter: brightness(0.8) contrast(1.2);">
    </div>

    <!-- Center Monstera Leaf (បង្ហាញតែលើទូរស័ព្ទ) -->
    <div aria-hidden="true" class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 flex items-center justify-center z-0 md:hidden">
        <img src="https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/plate-leaf.webp" alt="" draggable="false"
             class="w-[15rem] h-auto opacity-[0.25] -rotate-12">
    </div>

    <div class="relative z-10 w-full px-4 sm:px-8 pt-12 pb-6">
        <!-- 3-Column Main Grid -->
        <div class="grid grid-cols-1 md:grid-cols-[41.5fr_33.2fr_25.3fr] gap-10 md:gap-x-8 text-[13px] sm:text-[14px] leading-[1.7]">

            <!-- Column 1: OUR STORY -->
            <div class="md:max-w-[27rem]">
                <h4 class="font-sans text-[11px] sm:text-[12px] font-semibold uppercase tracking-[0.22em] text-[#10231e]/70 mb-4">
                    OUR STORY
                </h4>
                <!-- ពណ៌បៃតងស្រស់ -->
                <p class="text-[#3b7552] font-normal">
                    Inspired by Phnom Penh's rooftop nights and the warmth of Khmer hospitality, AURA blends Mekong Modern cuisine with craft cocktails and a garden setting above Bassac Lane.
                </p>
                <p class="mt-4 text-[#3b7552] font-normal">
                    AURA is a place for discovery, celebration, and connection — charcoal-grilled Wagyu, hand-shaken cocktails, and an open-air garden lounge in the heart of Phnom Penh.
                </p>
            </div>

            <!-- Column 2: VISIT & OPENING HOURS -->
            <div class="space-y-8">
                <div>
                    <h4 class="font-sans text-[11px] sm:text-[12px] font-semibold uppercase tracking-[0.22em] text-[#10231e]/70 mb-4">
                        VISIT
                    </h4>
                    <p class="text-[#10231e]">14 St 308, Tonle Bassac</p>
                    <p class="text-[#10231e]">Chamkar Mon, Phnom Penh</p>
                    <a href="https://maps.app.goo.gl/nLT65oUxsH11EoxY9"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-2 inline-block text-[13px] text-[#10231e]/70 underline underline-offset-4 decoration-[#10231e]/30 hover:text-[#10231e] transition">
                        Directions
                    </a>
                </div>

                <div>
                    <h4 class="font-sans text-[11px] sm:text-[12px] font-semibold uppercase tracking-[0.22em] text-[#10231e]/70 mb-4">
                        OPENING HOURS
                    </h4>
                    <p class="text-[#10231e]/80">Monday – Sunday</p>
                    <p class="text-[#10231e]/80">11:30 AM – 01:00 AM</p>

                    <p class="mt-3 text-[#10231e]/80">Lunch</p>
                    <p class="text-[#10231e]/80">11:30 AM – 03:30 PM</p>

                    <p class="mt-3 text-[#10231e]/80">Dinner</p>
                    <p class="text-[#10231e]/80">05:00 PM – 01:00 AM</p>
                </div>
            </div>

            <!-- Column 3: CONTACT & FOLLOW US ON SOCIAL MEDIA -->
            <div class="space-y-8">
                <div>
                    <h4 class="font-sans text-[11px] sm:text-[12px] font-semibold uppercase tracking-[0.22em] text-[#10231e]/70 mb-4">
                        CONTACT
                    </h4>
                    <ul class="space-y-1 text-[#10231e]">
                        <li>
                            <a href="mailto:sales@auracambodia.asia" class="hover:underline">
                                sales@auracambodia.asia
                            </a>
                        </li>
                        <li>
                            <a href="tel:+85592663389" class="hover:underline">
                                +855 92 663 389
                            </a>
                        </li>
                        <li>
                            <a href="tel:+85598663389" class="hover:underline">
                                +855 98 663 389
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-sans text-[11px] sm:text-[12px] font-semibold uppercase tracking-[0.22em] text-[#10231e]/70 mb-4">
                        FOLLOW US ON SOCIAL MEDIA
                    </h4>
                    <!-- ប្រើ justify-center លើទូរស័ព្ទ និង justify-start លើកុំព្យូទ័រ -->
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                        <a href="https://www.instagram.com/aura_phnompenh_/?hl=en"
                           target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                           class="w-9 h-9 rounded-full border border-[#10231e]/20 bg-white/40 hover:bg-[#10231e] hover:text-[#efeee2] flex items-center justify-center text-[#10231e] transition">
                            <i class="fa-brands fa-instagram text-sm"></i>
                        </a>
                        <a href="https://www.facebook.com/Aura.PhnomPenh/"
                           target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                           class="w-9 h-9 rounded-full border border-[#10231e]/20 bg-white/40 hover:bg-[#10231e] hover:text-[#efeee2] flex items-center justify-center text-[#10231e] transition">
                            <i class="fa-brands fa-facebook-f text-xs"></i>
                        </a>
                        <a href="https://www.tiktok.com/@aura.phnompenh"
                           target="_blank" rel="noopener noreferrer" aria-label="TikTok"
                           class="w-9 h-9 rounded-full border border-[#10231e]/20 bg-white/40 hover:bg-[#10231e] hover:text-[#efeee2] flex items-center justify-center text-[#10231e] transition">
                            <i class="fa-brands fa-tiktok text-xs"></i>
                        </a>
                        <a href="https://wa.me/85598663389"
                           target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
                           class="w-9 h-9 rounded-full border border-[#10231e]/20 bg-white/40 hover:bg-[#10231e] hover:text-[#efeee2] flex items-center justify-center text-[#10231e] transition">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                        </a>
                        <a href="https://t.me/auraphnompenh"
                           target="_blank" rel="noopener noreferrer" aria-label="Telegram"
                           class="w-9 h-9 rounded-full border border-[#10231e]/20 bg-white/40 hover:bg-[#10231e] hover:text-[#efeee2] flex items-center justify-center text-[#10231e] transition">
                            <i class="fa-brands fa-telegram text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom Bar: Copyright & Links -->
        <div class="mt-12 pt-6 border-t border-[#10231e]/20 flex flex-col md:flex-row items-center justify-between gap-4 text-[11px] sm:text-[12px] text-[#10231e]/70">
            <p>&copy; 2026 AURA Phnom Penh</p>
            <nav aria-label="Footer navigation" class="flex flex-wrap items-center justify-center md:justify-end gap-6">
                <a href="{{ url('about') }}" class="hover:text-[#10231e] transition">Our Story</a>
                <a href="{{ url('menu') }}" class="hover:text-[#10231e] transition">Menu</a>
                <a href="{{ url('events') }}" class="hover:text-[#10231e] transition">Private Events</a>
                <a href="{{ url('contact') }}" class="hover:text-[#10231e] transition">Contact Us</a>
            </nav>
        </div>
    </div>
</footer>