

<section class="w-full py-20 relative overflow-hidden" style="font-family: 'Inter', sans-serif;">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 mb-16 text-center">
        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 tracking-tight mb-4">Iku Toys Üretim Ağı</h2>
        <div class="w-24 h-1 bg-[#911c27] mx-auto rounded-full"></div>
        <p class="mt-6 text-gray-600 max-w-2xl mx-auto text-lg">Her bir peluş oyuncağın ardındaki eşsiz işçilik ve kalite standartlarımız.</p>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

        @keyframes tasarim-pulse-glow {
            0%, 100% { box-shadow: 0 0 60px rgba(145, 28, 39, 0.1); }
            50% { box-shadow: 0 0 90px rgba(145, 28, 39, 0.25); }
        }
        .tasarim-badge-glow {
            animation: tasarim-pulse-glow 4s ease-in-out infinite;
        }
    </style>

    <div class="flex items-center justify-center w-full pb-12">
        <!-- 1600x1000 Canvas (Ekran boyutuna göre otomatik ölçeklenir) -->
        <div class="relative w-[1600px] h-[1000px] text-gray-900 overflow-hidden scale-[0.35] sm:scale-50 md:scale-75 lg:scale-90 xl:scale-100 origin-top -mb-[650px] sm:-mb-[500px] md:-mb-[250px] lg:-mb-[100px] xl:mb-0">
            
            <!-- Animasyonlu Çizgiler İçin Canvas Alanı -->
            <canvas id="circuit-canvas" width="1600" height="1000" class="absolute inset-0 pointer-events-none z-10"></canvas>

            <!-- Merkez 3D Ayıcık -->
            <div class="absolute left-[800px] top-[500px] -translate-x-1/2 -translate-y-1/2 z-20 flex flex-col items-center justify-center">
                
                <!-- 3D Görsel & Metin -->
                <div class="w-[280px] h-[280px] rounded-[40px] overflow-hidden shadow-[0_20px_50px_rgba(145,28,39,0.2)] border-[6px] border-white relative tasarim-badge-glow">
                    <img src="/images/instagramResimleri/iku-marka-yuzu-2.jpg" alt="Iku Toys Tasarım" class="w-full h-full object-cover">
                </div>
                
                <!-- Iku Toys Yazısı -->
                <div class="absolute -bottom-6 bg-white px-8 py-3 rounded-full shadow-lg border-2 border-red-50 z-30 flex items-center justify-center">
                    <span class="text-xl font-black text-[#911c27] tracking-[0.3em] uppercase">Iku Toys</span>
                </div>
            </div>

            <!-- 1. Kart: Yumuşacık Kumaşlar -->
            <div class="absolute left-[320px] top-[210px] -translate-x-1/2 -translate-y-1/2 z-20 w-[360px] bg-white/95 backdrop-blur-md rounded-[32px] border border-red-100 px-8 py-10 flex flex-col items-center text-center shadow-xl shadow-red-900/5">
                <div class="text-[#911c27] mb-4 bg-red-50 p-3 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"></path><line x1="16" y1="8" x2="2" y2="22"></line><line x1="17.5" y1="15" x2="9" y2="15"></line></svg>
                </div>
                <h2 class="text-[15px] font-bold text-gray-900 mb-2 uppercase">Yumuşacık Kumaşlar</h2>
                <p class="text-[13px] text-gray-600 mb-6 font-medium">En kaliteli, antialerjik ve organik pamuklarla hazırlanan, sarılmaya doyulmayan dokular.</p>
                <div class="flex gap-2">
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">%100 Pamuk</span>
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Antialerjik</span>
                </div>
            </div>

            <!-- 2. Kart: Oyuncak Hastanesi -->
            <div class="absolute left-[320px] top-[790px] -translate-x-1/2 -translate-y-1/2 z-20 w-[360px] bg-white/95 backdrop-blur-md rounded-[32px] border border-red-100 px-8 py-10 flex flex-col items-center text-center shadow-xl shadow-red-900/5">
                <div class="text-[#911c27] mb-4 bg-red-50 p-3 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="12" rx="2" ry="2"/><line x1="12" y1="8" x2="12" y2="20"/><line x1="8" y1="14" x2="16" y2="14"/><path d="M8 8V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                </div>
                <h2 class="text-[15px] font-bold text-gray-900 mb-2 uppercase">Oyuncak Hastanesi</h2>
                <p class="text-[13px] text-gray-600 mb-6 font-medium">Zamanla yıpranan, deforme olan veya hasar gören peluş dostlarınız için şifa dolu restorasyon.</p>
                <div class="flex gap-2">
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Şifa</span>
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Restorasyon</span>
                </div>
            </div>

            <!-- 3. Kart: Usta İşi Terzilik -->
            <div class="absolute left-[1280px] top-[210px] -translate-x-1/2 -translate-y-1/2 z-20 w-[360px] bg-white/95 backdrop-blur-md rounded-[32px] border border-red-100 px-8 py-10 flex flex-col items-center text-center shadow-xl shadow-red-900/5">
                <div class="text-[#911c27] mb-4 bg-red-50 p-3 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="20" y1="4" x2="8.12" y2="15.88"></line><line x1="14.47" y1="14.48" x2="20" y2="20"></line><line x1="8.12" y1="8.12" x2="12" y2="12"></line></svg>
                </div>
                <h2 class="text-[15px] font-bold text-gray-900 mb-2 uppercase">Usta İşi Terzilik</h2>
                <p class="text-[13px] text-gray-600 mb-6 font-medium">Usta ellerden çıkan, minik bir sökükten sıfırdan kalıba kadar kusursuz dikiş işçiliği.</p>
                <div class="flex gap-2">
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">El Emeği</span>
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Dayanıklı</span>
                </div>
            </div>

            <!-- 4. Kart: Özel Tasarım -->
            <div class="absolute left-[1280px] top-[790px] -translate-x-1/2 -translate-y-1/2 z-20 w-[360px] bg-white/95 backdrop-blur-md rounded-[32px] border border-red-100 px-8 py-10 flex flex-col items-center text-center shadow-xl shadow-red-900/5">
                <div class="text-[#911c27] mb-4 bg-red-50 p-3 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/><path d="M4 17v2"/><path d="M5 18H3"/></svg>
                </div>
                <h2 class="text-[15px] font-bold text-gray-900 mb-2 uppercase">Hayalden Gerçeğe</h2>
                <p class="text-[13px] text-gray-600 mb-6 font-medium">Çocuğunuzun çizdiği bir resmi veya aklınızdaki karakteri gerçeğe dönüştüren özgün tasarımlar.</p>
                <div class="flex gap-2">
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Kişiye Özel</span>
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Özgün</span>
                </div>
            </div>

            <!-- 5. Kart: Sizi Dinliyoruz (Sol Orta) -->
            <div class="absolute left-[320px] top-[500px] -translate-x-1/2 -translate-y-1/2 z-20 w-[360px] bg-white/95 backdrop-blur-md rounded-[32px] border border-red-100 px-8 py-10 flex flex-col items-center text-center shadow-xl shadow-red-900/5">
                <div class="text-[#911c27] mb-4 bg-red-50 p-3 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                </div>
                <h2 class="text-[15px] font-bold text-gray-900 mb-2 uppercase">Sizi Dinliyoruz</h2>
                <p class="text-[13px] text-gray-600 mb-6 font-medium">Hayalinizdeki oyuncağın tüm detaylarını veya onarım talebinizi özenle projelendiriyoruz.</p>
                <div class="flex gap-2">
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">İletişim</span>
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Planlama</span>
                </div>
            </div>

            <!-- 6. Kart: Randevu & Kayıt (Sağ Orta) -->
            <div class="absolute left-[1280px] top-[500px] -translate-x-1/2 -translate-y-1/2 z-20 w-[360px] bg-white/95 backdrop-blur-md rounded-[32px] border border-red-100 px-8 py-10 flex flex-col items-center text-center shadow-xl shadow-red-900/5">
                <div class="text-[#911c27] mb-4 bg-red-50 p-3 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><path d="M9 14h6"></path><path d="M9 18h6"></path><path d="M9 10h6"></path></svg>
                </div>
                <h2 class="text-[15px] font-bold text-gray-900 mb-2 uppercase">Randevu & Kayıt</h2>
                <p class="text-[13px] text-gray-600 mb-6 font-medium">Oyuncak hastanemize kayıt açarak veya özel dikim için randevu alarak ilk adımı atın.</p>
                <div class="flex gap-2">
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Randevu</span>
                    <span class="px-4 py-1.5 bg-red-50 rounded-xl text-[11px] font-bold text-[#911c27] border border-red-100">Kayıt</span>
                </div>
            </div>
        </div>
    </div>

    @script
    <script>
        const canvas = document.getElementById('circuit-canvas');
        if (canvas) {
            const ctx = canvas.getContext('2d');

            // Çizgilerin (hatların) koordinatları - Çipten dışarıdaki kartlara doğru
            const paths = [
                // Sol Üst
                { points: [{x:670, y:460}, {x:590, y:460}, {x:590, y:210}, {x:500, y:210}], flow: 'out', color: '#911c27' },
                // Sol Orta (Dekoratif/Bağlantısız)
                { points: [{x:670, y:500}, {x:590, y:500}, {x:500, y:500}], flow: 'in', color: '#911c27' },
                // Sol Alt
                { points: [{x:670, y:540}, {x:590, y:540}, {x:590, y:790}, {x:500, y:790}], flow: 'out', color: '#911c27' },
                // Sağ Üst
                { points: [{x:930, y:460}, {x:1010, y:460}, {x:1010, y:210}, {x:1100, y:210}], flow: 'out', color: '#911c27' },
                // Sağ Orta (Dekoratif/Bağlantısız)
                { points: [{x:930, y:500}, {x:1010, y:500}, {x:1100, y:500}], flow: 'in', color: '#911c27' },
                // Sağ Alt
                { points: [{x:930, y:540}, {x:1010, y:540}, {x:1010, y:790}, {x:1100, y:790}], flow: 'out', color: '#d62839' }
            ];

            // Animasyon offset değerleri (çizgilerin akış hareketi için)
            let offsetOut = 0;
            let offsetIn = 0;
            let animationId;

            function renderCircuit() {
                // Her karede canvas'ı temizle
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                // Her bir yolu sırayla çiz
                paths.forEach((pathData) => {
                    const pts = pathData.points;
                    
                    // 1. KATMAN: Arka plan sönük iz çizgisi
                    ctx.beginPath();
                    ctx.moveTo(pts[0].x, pts[0].y);
                    for(let i=1; i<pts.length; i++) {
                        ctx.lineTo(pts[i].x, pts[i].y);
                    }
                    ctx.strokeStyle = `rgba(${hexToRgb(pathData.color)}, 0.15)`; // Sönük versiyon
                    ctx.lineWidth = 2.5;
                    ctx.setLineDash([]); // Düz çizgi
                    ctx.stroke();

                    // 2. KATMAN: Kart bağlantı noktalarındaki sabit parlak noktalar
                    const endPoint = pts[pts.length - 1];
                    ctx.beginPath();
                    ctx.arc(endPoint.x, endPoint.y, 4, 0, Math.PI * 2);
                    ctx.fillStyle = pathData.color;
                    ctx.shadowColor = pathData.color;
                    ctx.shadowBlur = 15;
                    ctx.fill();
                    ctx.shadowBlur = 0; // Gölgeyi sıfırla

                    // 3. KATMAN: Hareketli Veri Paketleri (Kesik Çizgiler Animasyonu)
                    ctx.beginPath();
                    ctx.moveTo(pts[0].x, pts[0].y);
                    for(let i=1; i<pts.length; i++) {
                        ctx.lineTo(pts[i].x, pts[i].y);
                    }
                    
                    // Çizgi stili ve parlaklık
                    ctx.strokeStyle = pathData.color;
                    ctx.lineWidth = 3;
                    ctx.shadowColor = pathData.color;
                    ctx.shadowBlur = 12;
                    
                    // Çizgiyi kesik kesik yap (veri paketleri gibi görünmesi için)
                    // [çizgi uzunluğu, boşluk uzunluğu]
                    ctx.setLineDash([15, 120]); 
                    
                    // Akış yönüne göre offset değerini ata
                    if (pathData.flow === 'out') {
                        ctx.lineDashOffset = offsetOut; // Dışarı doğru
                    } else {
                        ctx.lineDashOffset = offsetIn;  // İçeri doğru
                    }
                    
                    ctx.stroke();
                    
                    // Stilleri sıfırla
                    ctx.shadowBlur = 0;
                    ctx.setLineDash([]);
                });

                // Akış hızını belirle
                offsetOut -= 1.5; 
                offsetIn += 1.5;

                // Sürekli animasyon döngüsü
                animationId = requestAnimationFrame(renderCircuit);
            }

            // Yardımcı fonksiyon: HEX rengi RGB formatına çevirme
            function hexToRgb(hex) {
                let r = 0, g = 0, b = 0;
                if (hex.length == 7) {
                    r = parseInt(hex.slice(1, 3), 16);
                    g = parseInt(hex.slice(3, 5), 16);
                    b = parseInt(hex.slice(5, 7), 16);
                }
                return `${r}, ${g}, ${b}`;
            }

            // Animasyonu başlat
            renderCircuit();
        }
    </script>
    @endscript
</section>
