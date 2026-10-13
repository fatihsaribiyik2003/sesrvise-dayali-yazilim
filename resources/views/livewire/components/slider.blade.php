<!DOCTYPE html>
<html lang="tr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Özel Slider Testi</title>

    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}

    <style>
      .scrollbar-hide {
        -ms-overflow-style: none; /* IE ve Edge */
        scrollbar-width: none; /* Firefox */
      }
      .scrollbar-hide::-webkit-scrollbar {
        display: none; /* Chrome, Safari ve Opera */
      }
    </style>
  </head>

  <div class="bg-gray-900">
    <div class="container mx-auto px-4 md:px-8 lg:px-2 relative py-20">
      <h4
        class="text-[40px] md:text-[3.5rem] text-gray-100 text-center font-extrabold leading-1 md:leading-[3.75rem] uppercase"
      >
        <span style="color: #2d50f8">NEDEN </span>
        BİZE KATILMALISIN?
      </h4>

      <div class="mt-[40px] md:mt-[70px]">
        <div
          id="slider-wrapper"
          class="mb-16 flex overflow-x-auto scroll-smooth scroll-snap-type-x-mandatory scrollbar-hide space-x-4 lg:space-x-8"
          style="cursor: grab"
        >
          <div
            class="w-full lg:w-[836px] flex-shrink-0 scroll-snap-align-start grid grid-cols-1 lg:grid-cols-2 h-[700px] lg:h-[370px] p-[40px] bg-[#2D50F8]/10 rounded-[15px]"
          >
            <div class="flex flex-col items-start gap-[25px]">
              <h6 class="font-[700] text-gray-100 text-[30px]">ZİYARETÇİ</h6>
              <p class="text-gray-300 text-xl font-[400] h-[115px] mb-4">
                İstanbul'da, alanının uzmanlarından oluşan geniş bir kitleyi bir
                araya gelin.
              </p>
              <a
                href="https://takeoffistanbul.com/tr/hakkimizda/"
                target="_blank"
                class="hidden lg:flex text-xl text-white px-[64px] md:py-[20px] border border-white/50 rounded-lg justify-center items-center transition-all hover:bg-white hover:text-black"
                >İncele</a
              >
            </div>
            <div class="flex justify-end items-center h-[250px] lg:h-full">
              <img
                src="https://images.unsplash.com/photo-1758270705290-62b6294dd044?auto=format&fit=crop&fm=jpg&q=80&w=1600"
                alt="Dijital sinif"
                class="max-w-full max-h-full object-contain"
                loading="lazy"
              />
            </div>
            <a
              href="https://takeoffistanbul.com/tr/hakkimizda/"
              target="_blank"
              class="text-xl text-white px-[1px] h-14 mt-auto border border-white/50 rounded-lg flex lg:hidden justify-center items-center transition-all hover:bg-white hover:text-black"
              >İncele</a
            >
          </div>

          <div
            class="w-full lg:w-[836px] flex-shrink-0 scroll-snap-align-start grid grid-cols-1 lg:grid-cols-2 h-[700px] lg:h-[370px] p-[40px] bg-[#2D50F8]/10 rounded-[15px]"
          >
            <div class="flex flex-col items-start gap-[25px]">
              <h6 class="font-[700] text-gray-100 text-[30px]">GİRİŞİM</h6>
              <p class="text-gray-300 text-xl font-[400] h-[115px] mb-4">
                Parlak fikirlerde olası işbirlikleri ve yatırım fırsatları için
                ulusal ve uluslararası girişimleri keşfedin.
              </p>
              <a
                href="https://takeoffistanbul.com/tr/startuplar/"
                target="_blank"
                class="hidden lg:flex text-xl text-white px-[64px] md:py-[20px] border border-white/50 rounded-lg justify-center items-center transition-all hover:bg-white hover:text-black"
                >Keşfet</a
              >
            </div>
            <div class="flex justify-end items-center h-[250px] lg:h-full">
              <img
                src="https://images.unsplash.com/photo-1556565681-67b9cd907d20?auto=format&fit=crop&fm=jpg&q=80&w=1600"
                alt="Grup calismasi"
                class="max-w-full max-h-full object-contain"
                loading="lazy"
              />
            </div>
            <a
              href="https://takeoffistanbul.com/tr/startuplar/"
              target="_blank"
              class="text-xl text-white px-[1px] h-14 mt-auto border border-white/50 rounded-lg flex lg:hidden justify-center items-center transition-all hover:bg-white hover:text-black"
              >Keşfet</a
            >
          </div>

          <div
            class="w-full lg:w-[836px] flex-shrink-0 scroll-snap-align-start grid grid-cols-1 lg:grid-cols-2 h-[700px] lg:h-[370px] p-[40px] bg-[#2D50F8]/10 rounded-[15px]"
          >
            <div class="flex flex-col items-start gap-[25px]">
              <h6 class="font-[700] text-gray-100 text-[30px]">PARTNER</h6>
              <p class="text-gray-300 text-xl font-[400] h-[115px] mb-4">
                Birlikte daha büyük bir etki yaratmak için partnerimiz olun.
              </p>
              <a
                href="https://takeoffistanbul.com/tr/paydaslar/"
                target="_blank"
                class="hidden lg:flex text-xl text-white px-[64px] md:py-[20px] border border-white/50 rounded-lg justify-center items-center transition-all hover:bg-white hover:text-black"
                >İncele</a
              >
            </div>
            <div class="flex justify-end items-center h-[250px] lg:h-full">
              <img
                src="https://images.unsplash.com/photo-1758270705290-62b6294dd044?auto=format&fit=crop&fm=jpg&q=80&w=1600"
                alt="Uzaktan ogrenme"
                class="max-w-full max-h-full object-contain"
                loading="lazy"
              />
            </div>
            <a
              href="https://takeoffistanbul.com/tr/paydaslar/"
              target="_blank"
              class="text-xl text-white px-[1px] h-14 mt-auto border border-white/50 rounded-lg flex lg:hidden justify-center items-center transition-all hover:bg-white hover:text-black"
              >İncele</a
            >
          </div>

          <div
            class="w-full lg:w-[836px] flex-shrink-0 scroll-snap-align-start grid grid-cols-1 lg:grid-cols-2 h-[700px] lg:h-[370px] p-[40px] bg-[#2D50F8]/10 rounded-[15px]"
          >
            <div class="flex flex-col items-start gap-[25px]">
              <h6 class="font-[700] text-gray-100 text-[30px]">YATIRIMCI</h6>
              <p
                class="text-gray-300 text-xl font-[400] h-[115px] mb-4 line-clamp-3 lg:line-clamp-none"
              >
                Take Off, dünyanın dört bir yanından en parlak girişimleri,
                yatırımcıları ve ekosistem liderlerini aynı sahnede buluşturan
                Avrupa ve Asya pazarına bir köprü. Burada yalnızca girişimleri
                değil, geleceğin sektör liderlerini de keşfedeceksiniz.
              </p>
              <a
                href="/tr/olanaklar/d/yatirimci/"
                target="_blank"
                class="hidden lg:flex text-xl text-white px-[64px] md:py-[20px] border border-white/50 rounded-lg justify-center items-center transition-all hover:bg-white hover:text-black"
                >Yatırımcı Olarak Katılın</a
              >
            </div>
            <div class="flex justify-end items-center h-[250px] lg:h-full">
              <img
                src="https://images.unsplash.com/photo-1556565681-67b9cd907d20?auto=format&fit=crop&fm=jpg&q=80&w=1600"
                alt="Atolye ve proje"
                class="max-w-full max-h-full object-contain rounded-md"
                loading="lazy"
              />
            </div>
            <a
              href="/tr/olanaklar/d/yatirimci/"
              target="_blank"
              class="text-xl text-white px-[1px] h-14 mt-auto border border-white/50 rounded-lg flex lg:hidden justify-center items-center transition-all hover:bg-white hover:text-black"
              >Yatırımcı Olarak Katılın</a
            >
          </div>
        </div>

        <div
          id="slider-scrollbar-track"
          class="absolute w-full h-1.5 bg-white/20 rounded-full bottom-5 left-0"
        >
          <div
            id="slider-scrollbar-thumb"
            class="absolute h-full bg-white rounded-full cursor-pointer"
            style="width: 25%; left: 0%"
          ></div>
        </div>
      </div>
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
        const sliderWrapper = document.getElementById("slider-wrapper");
        const scrollbarTrack = document.getElementById(
          "slider-scrollbar-track"
        );
        const scrollbarThumb = document.getElementById(
          "slider-scrollbar-thumb"
        );

        if (!sliderWrapper || !scrollbarTrack || !scrollbarThumb) {
          console.error(
            "Kaydırıcı elemanları bulunamadı. ID'leri kontrol edin."
          );
          return;
        }

        // --- DEĞİŞKENLER ---
        let isThumbDragging = false; // *** GÜNCELLEME: 'isDragging' -> 'isThumbDragging'
        let isSliderDragging = false; // *** YENİ: Slider sürüklemesi için
        let startX;
        let scrollLeftStart;
        let autoScrollInterval; // *** YENİ: Otomatik kayma için

        // --- FONKSİYONLAR ---

        // Scrollbar'ı güncelleyen ana fonksiyon (Orijinal kodunuz)
        function updateScrollbar() {
          if (!sliderWrapper || !scrollbarThumb || !scrollbarTrack) return;

          const scrollWidth = sliderWrapper.scrollWidth;
          const clientWidth = sliderWrapper.clientWidth;

          if (scrollWidth <= clientWidth) {
            scrollbarTrack.style.display = "none";
            return;
          }

          scrollbarTrack.style.display = "block";

          const thumbWidthPercentage = (clientWidth / scrollWidth) * 100;
          scrollbarThumb.style.width = `${thumbWidthPercentage}%`;

          const scrollableWidth = scrollWidth - clientWidth;
          if (scrollableWidth === 0) {
            scrollbarThumb.style.left = "0%";
            return;
          }

          const scrollPercentage = sliderWrapper.scrollLeft / scrollableWidth;
          const thumbMaxMovePercentage = 100 - thumbWidthPercentage;

          scrollbarThumb.style.left = `${
            scrollPercentage * thumbMaxMovePercentage
          }%`;
        }

        // *** YENİ: Otomatik kaymayı durdurma fonksiyonu
        function stopAutoScroll() {
          clearInterval(autoScrollInterval);
        }

        // *** YENİ: Otomatik kayma fonksiyonu
        function autoScroll() {
          const firstSlide = sliderWrapper.children[0];
          const secondSlide = sliderWrapper.children[1];

          // Eğer 2'den az slide varsa otomatik kayma (veya mesafe hesaplama) yapma
          if (!firstSlide || !secondSlide) return;

          const scrollDistance =
            secondSlide.getBoundingClientRect().left -
            firstSlide.getBoundingClientRect().left;

          const maxScroll =
            sliderWrapper.scrollWidth - sliderWrapper.clientWidth;

          // Sona gelip gelmediğini kontrol et (küçük bir tolerans payı ile)
          if (sliderWrapper.scrollLeft >= maxScroll - 20) {
            // Sondayız, başa dön
            sliderWrapper.scrollTo({ left: 0, behavior: "smooth" });
          } else {
            // Değiliz, bir sonraki slide'a git
            sliderWrapper.scrollBy({ left: scrollDistance, behavior: "smooth" });
          }
        }

        // --- OLAY DİNLEYİCİLERİ ---

        // 1. SCROLLBAR ÇUBUĞUNU (THUMB) SÜRÜKLEME
        scrollbarThumb.addEventListener("mousedown", (e) => {
          e.preventDefault();
          stopAutoScroll(); // *** YENİ: Kullanıcı etkileşimi, otomatik kaymayı durdurur
          isThumbDragging = true;
          scrollbarThumb.style.cursor = "grabbing";

          const startX = e.clientX;
          const thumbStartLeft =
            scrollbarThumb.getBoundingClientRect().left -
            scrollbarTrack.getBoundingClientRect().left;

          function onMouseMove(e) {
            if (!isThumbDragging) return;
            e.preventDefault();

            const deltaX = e.clientX - startX;
            const trackWidth = scrollbarTrack.clientWidth;
            const thumbWidth = scrollbarThumb.clientWidth;
            const maxThumbLeft = trackWidth - thumbWidth;

            let newThumbLeft = thumbStartLeft + deltaX;
            newThumbLeft = Math.max(0, Math.min(newThumbLeft, maxThumbLeft));

            const scrollableWidth =
              sliderWrapper.scrollWidth - sliderWrapper.clientWidth;

            if (maxThumbLeft > 0) {
              const scrollPercentage = newThumbLeft / maxThumbLeft;
              sliderWrapper.scrollLeft = scrollPercentage * scrollableWidth;
            } else {
              sliderWrapper.scrollLeft = 0;
            }
          }

          function onMouseUp() {
            if (!isThumbDragging) return;
            isThumbDragging = false;
            scrollbarThumb.style.cursor = "pointer";

            document.removeEventListener("mousemove", onMouseMove);
            document.removeEventListener("mouseup", onMouseUp);
            document.removeEventListener("mouseleave", onMouseUp);
          }

          document.addEventListener("mousemove", onMouseMove);
          document.addEventListener("mouseup", onMouseUp);
          document.addEventListener("mouseleave", onMouseUp);
        });

        // 2. *** YENİ: SLIDER ALANINI (WRAPPER) SÜRÜKLEME ***
        sliderWrapper.addEventListener("mousedown", (e) => {
          // Sol tıkla sürüklemeyi başlat
          if (e.button !== 0) return;
            
          stopAutoScroll(); // *** YENİ: Kullanıcı etkileşimi, otomatik kaymayı durdurur
          isSliderDragging = true;
          sliderWrapper.style.cursor = "grabbing";
          // Sürüklerken metin seçilmesini engelle
          sliderWrapper.style.userSelect = "none";

          startX = e.pageX - sliderWrapper.offsetLeft;
          scrollLeftStart = sliderWrapper.scrollLeft;
        });

        sliderWrapper.addEventListener("mouseleave", () => {
          if (!isSliderDragging) return;
          isSliderDragging = false;
          sliderWrapper.style.cursor = "grab";
          sliderWrapper.style.userSelect = "auto";
        });

        sliderWrapper.addEventListener("mouseup", () => {
          if (!isSliderDragging) return;
          isSliderDragging = false;
          sliderWrapper.style.cursor = "grab";
          sliderWrapper.style.userSelect = "auto";
        });

        sliderWrapper.addEventListener("mousemove", (e) => {
          if (!isSliderDragging) return;
          e.preventDefault();
          const x = e.pageX - sliderWrapper.offsetLeft;
          const walk = (x - startX) * 2; // Sürükleme hızını artırmak için * 2
          sliderWrapper.scrollLeft = scrollLeftStart - walk;
        });

        // 3. GENEL OLAYLAR (SCROLL, RESIZE, LOAD)
        sliderWrapper.addEventListener("scroll", () => {
          // 'isDragging' kontrolü olmadan her zaman güncellenmeli
          window.requestAnimationFrame(updateScrollbar);
        });

        window.addEventListener("resize", () => {
          window.requestAnimationFrame(updateScrollbar);
        });

        // İlk yüklemede scrollbar'ı ayarla
        window.addEventListener("load", updateScrollbar);
        updateScrollbar();

        // *** YENİ: Otomatik kaymayı başlat
        autoScrollInterval = setInterval(autoScroll, 33000); // 33 saniye
      });
    </script>
  </div>

  </html>
