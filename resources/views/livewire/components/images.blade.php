

<div id="informations" class="relative z-10 w-full flex overflow-hidden p-4 sm:p-10">
    <style>
        #informations #scroll-animation-section .cabaret-item p.cabaret-desc {
            max-height: 0;
            opacity: 0;
            margin-top: 0;
            overflow: hidden;
            transition: all 0.5s ease-in-out;
            color: #4b5563;
            display: block;
        }
        #informations #scroll-animation-section .cabaret-item.is-active p.cabaret-desc {
            max-height: 150px;
            opacity: 1;
            margin-top: 0.75rem;
            color: #111111;
        }
    </style>
    @php
        $slides = [
            [
                'label' => 'Koleksiyonlarımız',
                'description' => 'Eğitici, güvenli ve sevimli peluş oyuncak koleksiyonumuzla tanışın.',
                'image' => '/images/instagramResimleri/mezuniyet-ayicik.jpg',
                'alt' => 'IkuToys Koleksiyonları',
            ],
            [
                'label' => 'Özel Tasarım',
                'description' => 'Üniversitelere, kurumlara ve mesleklere özel temalı peluş tasarımları.',
                'image' => '/images/instagramResimleri/daphne-ozel-tasarim.webp',
                'alt' => 'Özel Tasarım Oyuncaklar',
            ],
            [
                'label' => 'Premium Setler',
                'description' => 'Sevdiklerinizi mutlu edecek özenle hazırlanmış özel hediye kutuları.',
                'image' => '/images/instagramResimleri/pilot-ayicik-gokyuzu.jpg',
                'alt' => 'Premium Hediye Konseptleri',
            ],
            [
                'label' => 'Güvenli Alışveriş',
                'description' => 'Çocuklarımızın mutluluğu kadar güvenliğini de önemsiyoruz. %100 Güvenilir.',
                'image' => '/images/instagramResimleri/guvenli-alisveris.webp',
                'alt' => 'Güvenli Alışveriş IKU Toys',
            ],
            [
                'label' => 'Müşteri Memnuniyeti',
                'description' => 'Gülümseyen yüzler ve mutlu anılar, IkuToys\'un en büyük motivasyonudur.',
                'image' => '/images/instagramResimleri/iku-marka-yuzu.jpg',
                'alt' => 'Müşteri Memnuniyeti',
            ]
        ];
    @endphp

    <div id="scroll-animation-section" class="flex flex-col sm:flex-row items-center justify-evenly gap-8 sm:gap-32 w-full">
        <ul class="w-full shrink-0 sm:w-80 py-6 px-4 text-[#999] order-2 sm:order-1">
            @foreach ($slides as $index => $slide)
                <li class="cabaret-item group py-3 cursor-pointer" data-index="{{ $index }}">
                    <div class="flex items-start gap-5">
                        <div class="text-sm mt-2">({{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }})</div>
                        <div>
                            <h2 class="text-[1.8rem] sm:text-[2rem] font-normal leading-[1.1] uppercase text-[#aaaaaa] relative transition-all duration-400 ease-in-out group-hover:text-[#111] group-[.is-active]:text-[#111] group-[.is-active]:font-bold">
                                {{ $slide['label'] }}
                            </h2>
                            <p class="text-base font-normal cabaret-desc">
                                {{ $slide['description'] }}
                            </p>
                        </div>
                    </div>
                    <div class="w-full h-[2px] bg-transparent mt-3 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-[1px] bg-[#ddd] transition-all duration-300 ease-in-out group-hover:h-[1px] group-hover:bg-[#111] group-[.is-active]:h-[2px] group-[.is-active]:bg-[#111]"></div>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="cabaret-slides relative w-[240px] h-[320px] sm:w-[450px] sm:h-[600px] order-1 sm:order-2">
            @foreach ($slides as $slide)
                <figure class="cabaret-slides-fig absolute top-0 left-0 w-full h-full overflow-hidden border-[5px] border-[#fbf5e9] shadow-[0_0_30px_rgba(0,0,0,0.1)] opacity-0">
                    <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" class="w-full h-full object-cover">
                </figure>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const figures = document.querySelectorAll('.cabaret-slides-fig');
            const totalFigures = figures.length;
            const componentRoot = document.querySelector('#scroll-animation-section');
            const listItems = document.querySelectorAll('.cabaret-item');

            let currentMaxZIndex = 1000;
            let activeCardIndex = 0;
            const rotations = [-2.46155, -0.0521647, -6.50366];

            figures.forEach((fig, index) => {
                const rotation = rotations[index] !== undefined
                    ? rotations[index]
                    : (Math.random() - 0.5) * 8;

                const baseTransform = `translate3d(0, 0, 0) rotate(${rotation}deg)`;
                fig.dataset.baseTransform = baseTransform;
                fig.dataset.rotation = rotation;

                const zIndex = totalFigures - index + 990;
                fig.dataset.originalZIndex = zIndex;

                if (index === 0) {
                    fig.style.zIndex = currentMaxZIndex;
                } else {
                    fig.style.zIndex = zIndex;
                }

                const fromLeft = index % 2 === 0;
                const initialTranslate = fromLeft ? 'translateX(-100vw)' : 'translateX(100vw)';
                fig.style.transform = `${initialTranslate} rotate(${rotation}deg)`;
            });

            listItems.forEach(item => {
                item.addEventListener('click', () => {
                    const clickedIndex = parseInt(item.dataset.index);
                    if (clickedIndex === activeCardIndex) return;

                    const newTopCard = figures[clickedIndex];
                    const oldTopCard = figures[activeCardIndex];
                    const oldRotation = parseFloat(oldTopCard.dataset.rotation) || 0;
                    const oldBaseTransform = oldTopCard.dataset.baseTransform;
                    const oldOriginalZIndex = oldTopCard.dataset.originalZIndex;

                    currentMaxZIndex++;

                    listItems.forEach(btn => btn.classList.remove('is-active'));
                    item.classList.add('is-active');

                    activeCardIndex = clickedIndex;

                    newTopCard.style.zIndex = currentMaxZIndex;
                    newTopCard.style.transform = newTopCard.dataset.baseTransform;

                    oldTopCard.style.zIndex = currentMaxZIndex + 1;

                    const exitDirection = Math.random() < 0.5 ? '-100%' : '100%';
                    const exitRotation = Math.random() < 0.5 ? oldRotation + 10 : oldRotation - 10;

                    oldTopCard.style.transform = `translateX(${exitDirection}) rotate(${exitRotation}deg)`;
                    oldTopCard.style.transition = 'transform 0.5s ease-in-out';

                    setTimeout(() => {
                        oldTopCard.style.transition = 'none';
                        oldTopCard.style.zIndex = oldOriginalZIndex;
                        void oldTopCard.offsetWidth;
                        oldTopCard.style.transition = 'transform 0.8s cubic-bezier(0.25, 0.8, 0.25, 1)';
                        oldTopCard.style.transform = oldBaseTransform;
                    }, 500);
                });
            });

            if (listItems.length > 0) {
                listItems[0].classList.add('is-active');
            }

            function triggerSlideInAnimation() {
                figures.forEach((fig, index) => {
                    const baseTransform = fig.dataset.baseTransform;
                    const delay = 200 + index * 100;

                    setTimeout(() => {
                        fig.style.opacity = 1;
                        fig.style.transform = baseTransform;
                    }, delay);
                });
            }

            const observer = new IntersectionObserver((entries, observerInstance) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        triggerSlideInAnimation();
                        observerInstance.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                rootMargin: '0px',
                threshold: 0.2
            });

            if (componentRoot) {
                observer.observe(componentRoot);
            }
        });
    </script>
</div>
