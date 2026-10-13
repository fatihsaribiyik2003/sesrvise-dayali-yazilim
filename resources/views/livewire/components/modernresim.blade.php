<div>
    <div class="relative min-h-screen overflow-x-hidden p-4  md:p-6 font-sans ">
        <div class="relative z-10 flex items-center justify-center">
            <div class="w-full max-w-7xl transition-all duration-1000 ease-out transform">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-8 gap-x-4 md:gap-y-10 md:gap-x-8">
                    <div x-data="{ show: false }" x-intersect.threshold.20.once="show = true" :class="show ? 'fade-in-right show' : 'fade-in-right'" class="gradient-card group relative flex flex-col items-center   
                                p-5 md:p-8 rounded-3xl z-10 transition-all duration-300 ease-out cursor-pointer select-none
                                shadow-sm hover:shadow-xl md:shadow-none border border-slate-100 md:border-none"
                        onclick="toggleCard(this)">

                        <div class="glare-effect absolute inset-0 -z-10 rounded-3xl pointer-events-none 
                                    transition-all duration-300 bg-transparent
                                    group-hover:bg-[radial-gradient(circle,rgba(30,153,86,0.25),rgba(0,61,160,0.25),rgba(30,153,86,0.25))]
                                    group-hover:blur-[7px] hidden md:block">
                        </div>

                        <div class="flex items-center justify-between w-full md:w-auto md:flex-col md:justify-center">
                            
                            <div class="flex items-center md:flex-col md:text-center">
                                <div class="w-12 h-12 md:w-[72px] md:h-[72px] flex items-center justify-center 
                                            mr-4 md:mr-0 md:mb-6 
                                            bg-slate-50 rounded-full md:bg-transparent md:rounded-none
                                            transition-all duration-300 group-hover:text-corp-blue-light md:group-hover:text-white text-slate-700">
                                    <svg class="w-6 h-6 md:w-9 md:h-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                                </div>

                                <h3 class="text-sm md:text-xl font-bold text-slate-800 mb-0 md:mb-3">
                                    Otonom ve Alternatif Enerji
                                </h3>
                            </div>

                            <div class="arrow-icon md:hidden text-slate-300 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>
                        
                        <div class="desc-content hidden md:block w-full">
                            <p class="mt-3 md:mt-0 text-sm text-slate-500 leading-relaxed font-medium text-left md:text-center pl-[64px] md:pl-0 border-t border-slate-100 pt-3 md:border-none md:pt-0">
                                Sürdürülebilir gelecek için yenilenebilir enerji kaynakları ve otonom sistemler.
                            </p>
                        </div>
                    </div>


                    <div x-data="{ show: false }" x-intersect.threshold.20.once="show = true" :class="show ? 'fade-in-left show' : 'fade-in-left'" class="gradient-card group relative flex flex-col items-center   
                                p-5 md:p-8 rounded-3xl z-10 transition-all duration-300 ease-out cursor-pointer select-none
                                shadow-sm hover:shadow-xl md:shadow-none border border-slate-100 md:border-none"
                        onclick="toggleCard(this)">

                        <div class="glare-effect absolute inset-0 -z-10 rounded-3xl pointer-events-none 
                                    transition-all duration-300 bg-transparent
                                    group-hover:bg-[radial-gradient(circle,rgba(30,153,86,0.25),rgba(0,61,160,0.25),rgba(30,153,86,0.25))]
                                    group-hover:blur-[7px] hidden md:block">
                        </div>

                        <div class="flex items-center justify-between w-full md:w-auto md:flex-col md:justify-center">
                            <div class="flex items-center md:flex-col md:text-center">
                                <div class="w-12 h-12 md:w-[72px] md:h-[72px] flex items-center justify-center 
                                            mr-4 md:mr-0 md:mb-6 
                                            bg-slate-50 rounded-full md:bg-transparent md:rounded-none
                                            transition-all duration-300 group-hover:text-corp-blue-light md:group-hover:text-white text-slate-700">
                                    <svg class="w-6 h-6 md:w-9 md:h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 1.98-3A2.5 2.5 0 0 1 9.5 2Z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-1.98-3A2.5 2.5 0 0 0 14.5 2Z"/></svg>
                                </div>
                                <h3 class="text-sm md:text-xl font-bold text-slate-800 mb-0 md:mb-3">
                                    Endüstriyel Yapay Zeka
                                </h3>
                            </div>
                            <div class="arrow-icon md:hidden text-slate-300 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>
                        
                        <div class="desc-content hidden md:block w-full">
                            <p class="mt-3 md:mt-0 text-sm text-slate-500 leading-relaxed font-medium text-left md:text-center pl-[64px] md:pl-0 border-t border-slate-100 pt-3 md:border-none md:pt-0">
                                Verimliliği artıran akıllı algoritmalar ve endüstriyel otomasyon çözümleri.
                            </p>
                        </div>
                    </div>


                    <div x-data="{ show: false }" x-intersect.threshold.20.once="show = true" :class="show ? 'fade-in-right show' : 'fade-in-right'" class="gradient-card group relative flex flex-col items-center   
                                p-5 md:p-8 rounded-3xl z-10 transition-all duration-300 ease-out cursor-pointer select-none
                                shadow-sm hover:shadow-xl md:shadow-none border border-slate-100 md:border-none"
                        onclick="toggleCard(this)">

                        <div class="glare-effect absolute inset-0 -z-10 rounded-3xl pointer-events-none 
                                    transition-all duration-300 bg-transparent
                                    group-hover:bg-[radial-gradient(circle,rgba(30,153,86,0.25),rgba(0,61,160,0.25),rgba(30,153,86,0.25))]
                                    group-hover:blur-[7px] hidden md:block"></div>

                        <div class="flex items-center justify-between w-full md:w-auto md:flex-col md:justify-center">
                            <div class="flex items-center md:flex-col md:text-center">
                                <div class="w-12 h-12 md:w-[72px] md:h-[72px] flex items-center justify-center 
                                            mr-4 md:mr-0 md:mb-6 
                                            bg-slate-50 rounded-full md:bg-transparent md:rounded-none
                                            transition-all duration-300 group-hover:text-corp-blue-light md:group-hover:text-white text-slate-700">
                                    <svg class="w-6 h-6 md:w-9 md:h-9"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <rect x="2" y="18" width="8" height="3" rx="1"/>
                                        <path d="M6 18V10" />
                                        <circle cx="6" cy="10" r="2" />
                                        <path d="M7.7 8.3l4.6-4.6" />
                                        <circle cx="13.5" cy="3.5" r="2" />
                                        <path d="M15 5l4 5" />
                                        <circle cx="19.5" cy="10" r="1.7" />
                                        <path d="M20.5 11l2 2" />
                                        <path d="M18.5 11l-2 2" />
                                    </svg>
                                </div>
                                <h3 class="text-sm md:text-xl font-bold text-slate-800 mb-0 md:mb-3">
                                    Mekatronik İmalat
                                </h3>
                            </div>

                            <div class="arrow-icon md:hidden text-slate-300 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>

                        <div class="desc-content hidden md:block w-full">
                            <p class="mt-3 md:mt-0 text-sm text-slate-500 leading-relaxed font-medium text-left md:text-center pl-[64px] md:pl-0 border-t border-slate-100 pt-3 md:border-none md:pt-0">
                                Hassas üretim teknolojileri ve ileri mühendislik ile entegre makine sistemleri.
                            </p>
                        </div>
                    </div>


                    <div x-data="{ show: false }" x-intersect.threshold.20.once="show = true" :class="show ? 'fade-in-left show' : 'fade-in-left'" class="gradient-card group relative flex flex-col items-center   
                                p-5 md:p-8 rounded-3xl z-10 transition-all duration-300 ease-out cursor-pointer select-none
                                shadow-sm hover:shadow-xl md:shadow-none border border-slate-100 md:border-none"
                        onclick="toggleCard(this)">

                        <div class="glare-effect absolute inset-0 -z-10 rounded-3xl pointer-events-none 
                                    transition-all duration-300 bg-transparent
                                    group-hover:bg-[radial-gradient(circle,rgba(30,153,86,0.25),rgba(0,61,160,0.25),rgba(30,153,86,0.25))]
                                    group-hover:blur-[7px] hidden md:block"></div>

                        <div class="flex items-center justify-between w-full md:w-auto md:flex-col md:justify-center">
                            <div class="flex items-center md:flex-col md:text-center">
                                <div class="w-12 h-12 md:w-[72px] md:h-[72px] flex items-center justify-center 
                                            mr-4 md:mr-0 md:mb-6 
                                            bg-slate-50 rounded-full md:bg-transparent md:rounded-none
                                            transition-all duration-300 group-hover:text-corp-blue-light md:group-hover:text-white text-slate-700">
                                    <svg class="w-6 h-6 md:w-9 md:h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path d="M2 22h20"/><path d="M12 22v-7l-2-3"/><path d="M9 15c-4.5-.5-6.5-3-6.5-5.5S4.5 4 9 4s6.5 2.5 6.5 5.5c0 1.5-.5 2.5-1 3.5"/></svg>
                                </div>
                                <h3 class="text-sm md:text-xl font-bold text-slate-800 mb-0 md:mb-3">
                                    Tarım Teknolojileri
                                </h3>
                            </div>
                            <div class="arrow-icon md:hidden text-slate-300 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>

                        <div class="desc-content hidden md:block w-full">
                            <p class="mt-3 md:mt-0 text-sm text-slate-500 leading-relaxed font-medium text-left md:text-center pl-[64px] md:pl-0 border-t border-slate-100 pt-3 md:border-none md:pt-0">
                                Verimliliği artıran akıllı tarım uygulamaları ve sürdürülebilir gıda üretimi.
                            </p>
                        </div>
                    </div>

                    <div x-data="{ show: false }" x-intersect.threshold.20.once="show = true" :class="show ? 'fade-in-right show' : 'fade-in-right'" class="gradient-card group relative flex flex-col items-center   
                                p-5 md:p-8 rounded-3xl z-10 transition-all duration-300 ease-out cursor-pointer select-none
                                shadow-sm hover:shadow-xl md:shadow-none border border-slate-100 md:border-none"
                        onclick="toggleCard(this)">

                        <div class="glare-effect absolute inset-0 -z-10 rounded-3xl pointer-events-none 
                                    transition-all duration-300 bg-transparent
                                    group-hover:bg-[radial-gradient(circle,rgba(30,153,86,0.25),rgba(0,61,160,0.25),rgba(30,153,86,0.25))]
                                    group-hover:blur-[7px] hidden md:block"></div>

                        <div class="flex items-center justify-between w-full md:w-auto md:flex-col md:justify-center">
                            <div class="flex items-center md:flex-col md:text-center">
                                <div class="w-12 h-12 md:w-[72px] md:h-[72px] flex items-center justify-center 
                                            mr-4 md:mr-0 md:mb-6 
                                            bg-slate-50 rounded-full md:bg-transparent md:rounded-none
                                            transition-all duration-300 group-hover:text-corp-blue-light md:group-hover:text-white text-slate-700">
                                    <svg class="w-6 h-6 md:w-9 md:h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                                </div>
                                <h3 class="text-sm md:text-xl font-bold text-slate-800 mb-0 md:mb-3">
                                    Sağlık Teknolojileri
                                </h3>
                            </div>
                            <div class="arrow-icon md:hidden text-slate-300 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>

                        <div class="desc-content hidden md:block w-full">
                            <p class="mt-3 md:mt-0 text-sm text-slate-500 leading-relaxed font-medium text-left md:text-center pl-[64px] md:pl-0 border-t border-slate-100 pt-3 md:border-none md:pt-0">
                                Yaşam kalitesini yükselten medikal cihazlar ve dijital sağlık çözümleri.
                            </p>
                        </div>
                    </div>


                    <div x-data="{ show: false }" x-intersect.threshold.20.once="show = true" :class="show ? 'fade-in-left show' : 'fade-in-left'" class="gradient-card group relative flex flex-col items-center   
                                p-5 md:p-8 rounded-3xl z-10 transition-all duration-300 ease-out cursor-pointer select-none
                                shadow-sm hover:shadow-xl md:shadow-none border border-slate-100 md:border-none"
                        onclick="toggleCard(this)">

                        <div class="glare-effect absolute inset-0 -z-10 rounded-3xl pointer-events-none 
                                    transition-all duration-300 bg-transparent
                                    group-hover:bg-[radial-gradient(circle,rgba(30,153,86,0.25),rgba(0,61,160,0.25),rgba(30,153,86,0.25))]
                                    group-hover:blur-[7px] hidden md:block"></div>

                        <div class="flex items-center justify-between w-full md:w-auto md:flex-col md:justify-center">
                            <div class="flex items-center md:flex-col md:text-center">
                                <div class="w-12 h-12 md:w-[72px] md:h-[72px] flex items-center justify-center 
                                            mr-4 md:mr-0 md:mb-6 
                                            bg-slate-50 rounded-full md:bg-transparent md:rounded-none
                                            transition-all duration-300 group-hover:text-corp-blue-light md:group-hover:text-white text-slate-700">
                                    <svg class="w-6 h-6 md:w-9 md:h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                </div>
                                <h3 class="text-sm md:text-xl font-bold text-slate-800 mb-0 md:mb-3">
                                    Savunma Sanayi
                                </h3>
                            </div>
                            <div class="arrow-icon md:hidden text-slate-300 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>

                        <div class="desc-content hidden md:block w-full">
                            <p class="mt-3 md:mt-0 text-sm text-slate-500 leading-relaxed font-medium text-left md:text-center pl-[64px] md:pl-0 border-t border-slate-100 pt-3 md:border-none md:pt-0">
                                Ulusal güvenlik için geliştirilen yerli ve milli savunma teknolojileri.
                            </p>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
    <script>
        // --- MOBİL AKORDİYON MANTIĞI ---
        function toggleCard(element) {
            // Eğer masaüstündeysek (768px üstü), tıklama bir şey yapmasın
            if (window.innerWidth >= 768) return;

            const arrow = element.querySelector('.arrow-icon');
            const content = element.querySelector('.desc-content');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                content.classList.add('block', 'animate-fadeIn'); // Basit fade efekti
                arrow.classList.add('rotate-90', 'text-slate-800');
            } else {
                content.classList.add('hidden');
                content.classList.remove('block');
                arrow.classList.remove('rotate-90', 'text-slate-800');
            }
        }

        // --- MASAÜSTÜ 3D TILT MANTIĞI ---
        const cards = document.querySelectorAll('.gradient-card');

        cards.forEach(card => {
            const glare = card.querySelector('.glare-effect');
            
            card.addEventListener('mousemove', (e) => {
                // Bu efekt sadece masaüstünde (768px üstü) çalışsın
                if (window.innerWidth < 768) return;

                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;
                
                // Dönüş hassasiyeti (Daha düşük sayı = Daha çok dönüş)
                const rotateFactor = 25; 
                const rotateY = x / rotateFactor;
                const rotateX = -y / rotateFactor;
                
                // Parlama hesaplaması
                const glareX = ((e.clientX - rect.left) / rect.width) * 100;
                const glareY = ((e.clientY - rect.top) / rect.height) * 100;

                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
                
                if(glare) {
                    glare.style.setProperty('--glare-x', `${glareX}%`);
                    glare.style.setProperty('--glare-y', `${glareY}%`);
                    glare.style.opacity = '1';
                }
            });

            card.addEventListener('mouseleave', () => {
                if (window.innerWidth < 768) return;

                card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
                if(glare) {
                    glare.style.opacity = '0';
                }
            });
        });
    </script>
</div>

                              


          