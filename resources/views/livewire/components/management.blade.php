<?php

use Livewire\Volt\Component;
use App\Models\Slide;

new class extends Component {
    public $slides;

    public function mount()
    {
        $this->slides = Slide::all()->map(function ($slide, $index) {
            return (object) [
                'number' => sprintf('%02d', $index + 1),
                'title' => $slide->title,
                'image' => $slide->image,
                'textTitle' => $slide->description_title,
                'textBody' => $slide->description,
            ];
        });
    }
}; ?>

<div
    x-data="{
        activeIndex: 0,
        totalSlides: $wire.slides.length,
        slides: $wire.slides,

        getSlideStyle: function(index) {
            if (this.totalSlides === 0) return '';

            const isMobile = window.innerWidth < 768;
            const activeSlideWidth = isMobile ? 192 : 256;
            const slideGap = isMobile ? 20 : 36;

            let diff = index - this.activeIndex;

            const half = this.totalSlides / 2;

            if (diff > half) {
                diff = diff - this.totalSlides;
            } else if (diff < -half) {
                diff = diff + this.totalSlides;
            }

            if (diff === 0) {
                return `transform: translateX(0) scale(1.0); opacity: 1; filter: grayscale(0) brightness(1); z-index: 10;`;
            }

            if (diff === 1 || diff === -1) {
                const dir = diff > 0 ? 1 : -1; // diff=1 (02), dir=1. diff=-1 (08), dir=-1.
                const translation = (activeSlideWidth / 2) + slideGap + (activeSlideWidth / 2);

                const position = (dir * translation);

                return `transform: translateX(${position}px) scale(0.9); opacity: 1; filter: grayscale(50%) brightness(0.5); z-index: 5;`;
            }

            if (diff === 2 || diff === -2) {
                const dir = diff > 0 ? 1 : -1;
                const translation = (activeSlideWidth / 2) + slideGap + activeSlideWidth + slideGap + (activeSlideWidth / 2);

                const position = (dir * translation);

                return `transform: translateX(${position}px) scale(0.825); opacity: 1; filter: grayscale(50%) brightness(0.5); z-index: 1;`;
            }

            return `transform: translateX(0) scale(0.75); opacity: 0; filter: grayscale(100%) brightness(0.5); z-index: 0;`;
        },

        nextSlide() {
            this.activeIndex = (this.activeIndex + 1) % this.totalSlides;
        },
        prevSlide() {
            this.activeIndex = (this.activeIndex - 1 + this.totalSlides) % this.totalSlides;
        }
    }"
    @keydown.arrow-left.prevent="prevSlide()"
    @keydown.arrow-right.prevent="nextSlide()"
    tabindex="0"
    class="w-full min-h-screen  overflow-hidden focus:outline-none"
>
    <div class="wrapper mx-auto w-full max-w-screen-xl px-4 sm:px-6 lg:px-8 py-16 md:py-24 relative z-10">
        <div class="text-center mb-16">
            <h3 class="text-3xl md:text-4xl lg:text-5xl font-medium  mb-2">Fikir Proje Ürün</h3>
        </div>

        <div class="carousel-wrapper relative mt-18 2xl:mt-16 xl:mt-14 lg:mt-10 md:mt-8 sm:mt-6">
            <img class="background-image fx-reveal-opacity pointer-events-none absolute left-0 top-0 block h-full w-full scale-150 object-contain object-center [mask-image:linear-gradient(180deg,black_45%,transparent_55%)] lg:object-cover sm:scale-200 sm:opacity-25" src="https://cdn.pentayazilim.com/assets/image/other/105.webp" alt="Background" loading="lazy" style="opacity: 0.15; filter: blur(20px);">

            <div class="web-design-process-image-carousel relative flex justify-center items-end min-h-[400px]">
                <template x-for="(slide, index) in slides" :key="index">
                    <div
                        class="absolute transition-all duration-450 ease-in-out h-full !w-48 md:!w-64"
                        :class="{
                            'z-10': activeIndex === index,
                            'z-0': activeIndex !== index,
                        }"
                        :style="getSlideStyle(index)"
                    >
                        <div class="image relative left-[-25%] aspect-[336/718] w-[150%] duration-450 [mask-image:linear-gradient(180deg,black_45%,transparent_55%)] xl:[mask-image:linear-gradient(180deg,black_40%,transparent_50%)]"
                             :class="{
                                 'scale-100 brightness-100 grayscale-0': activeIndex === index,
                                 'scale-75 brightness-50 grayscale': activeIndex !== index
                             }"
                        >
                            <img class="w-full h-full object-contain object-top block" loading="lazy" :src="slide.image" :alt="slide.title" width="182" height="551">
                        </div>

                        <div class="text-wrapper relative mt-[-200px] md:mt-[-300px] lg:mt-[-375px]">

                            <div class="text-content-small relative z-10 w-full text-center font-medium duration-450"
                                 :class="{
                                     'opacity-0 -translate-y-4': activeIndex === index,
                                     'opacity-60 ': activeIndex !== index
                                 }">
                                <div class="number text-xl md:text-2xl font-semibold" x-text="slide.number"></div>
                                <div class="title text-lg md:text-xl leading-tight" x-html="slide.title"></div>
                            </div>

                            <div class="number absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-[40%] text-[150px] md:text-[200px] font-medium leading-none  opacity-0 duration-350 [mask-image:linear-gradient(180deg,black,transparent_75%)] 2xl:text-[180px] xl:text-[150px] lg:text-[120px]"
                                 :class="{
                                     'translate-y-1/4 opacity-100': activeIndex === index
                                 }"
                                 x-text="slide.number">
                            </div>

                            <div class="absolute bottom-0 left-0 w-full text-center duration-350 z-20"
                                 :class="{
                                     'opacity-100 translate-y-[150px] md:translate-y-[175px]': activeIndex === index,
                                     'opacity-0 translate-y-[100px]': activeIndex !== index
                                 }">
                                <div class="text-xl md:text-2xl font-semibold  mb-1" x-text="slide.textTitle"></div>
                                <div class="text-sm md:text-base  max-w-xs mx-auto mb-2" x-text="slide.textBody"></div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="carousel-wrapper mt-8 flex items-center justify-center gap-4 md:gap-20 2xl:gap-16 xl:gap-12 lg:gap-8 md:gap-6 sm:gap-4 px-4">
            <div class="absolute left-0 xl:-left-12 text-white md:text-black bg-[#1E40AF] md:bg-white rounded-full md:rounded-none">
                <div @click="prevSlide()" class="navigation-prev relative flex aspect-square w-10 h-10 cursor-pointer items-center justify-center rounded-full border border-solid border-white/10 bg-white/5 duration-450 hover:border-white/20 2xl:w-16 xl:w-14 lg:w-12 md:w-10" style="z-index: 10; pointer-events: auto;">
                    <svg class="h-full w-full duration-300" fill="currentColor" clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m22 12.002c0-5.517-4.48-9.997-9.998-9.997-5.517 0-9.997 4.48-9.997 9.997 0 5.518 4.48 9.998 9.997 9.998 5.518 0 9.998-4.48 9.998-9.998zm-1.5 0c0 4.69-3.808 8.498-8.498 8.498s-8.497-3.808-8.497-8.498 3.807-8.497 8.497-8.497 8.498 3.807 8.498 8.497zm-6.711-4.845c.141-.108.3-.157.456-.157.389 0 .755.306.755.749v8.501c0 .445-.367.75-.755.75-.157 0-.316-.05-.457-.159-1.554-1.203-4.199-3.252-5.498-4.258-.184-.142-.29-.36-.29-.592 0-.23.107-.449.291-.591zm-.289 7.564v-5.446l-3.522 2.718z" fill-rule="nonzero"/></svg>
                </div>
            </div>

            <div class="web-design-process-text-carousel relative !mx-0 !h-auto w-full max-w-full sm:max-w-md md:!max-w-xl 2xl:!max-w-[800px] h-32 md:h-24 overflow-hidden">
                <template x-for="(slide, index) in slides" :key="'text-' + index">
                    <div class="absolute inset-0 transition-opacity duration-450 ease-in-out"
                         :class="{ 'opacity-100 z-10': activeIndex === index, 'opacity-0 z-0': activeIndex !== index }"
                    >
                        <div class="text-editor mx-auto max-w-full md:max-w-[800px] text-center">
                            <h3 class="title text-xl md:text-3xl font-medium mb-2 2xl:text-4xl xl:text-3xl lg:text-2xl"
                                x-text="slide.textTitle">
                            </h3>
                            <p class="text-sm md:text-base text-gray-300" x-text="slide.textBody"></p>
                        </div>
                    </div>
                </template>
            </div>

            <div class="absolute right-0 xl:-right-12 text-white md:text-black bg-[#1E40AF] md:bg-white rounded-full md:rounded-none">
                <div @click="nextSlide()" class="navigation-next relative flex aspect-square w-10 h-10 cursor-pointer items-center justify-center rounded-full border border-solid border-white/10 bg-white/5 duration-450 hover:border-white/20 2xl:w-16 xl:w-14 lg:w-12 md:w-10" style="z-index: 10; pointer-events: auto;">
                    <svg class="h-full w-full duration-300" fill="currentColor" clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m2.009 12.002c0-5.517 4.48-9.997 9.998-9.997s9.998 4.48 9.998 9.997c0 5.518-4.48 9.998-9.998 9.998s-9.998-4.48-9.998-9.998zm1.5 0c0 4.69 3.808 8.498 8.498 8.498s8.498-3.808 8.498-8.498-3.808-8.497-8.498-8.497-8.498 3.807-8.498 8.497zm6.711-4.845c-.141-.108-.3-.157-.456-.157-.389 0-.755.306-.755.749v8.501c0 .445.367.75.755.75.157 0 .316-.05.457-.159 1.554-1.203 4.199-3.252 5.498-4.258.184-.142.29-.36.29-.592 0-.23-.107-.449-.291-.591zm.289 7.564v-5.446l3.523 2.718z" fill-rule="nonzero"/></svg>
                </div>
            </div>
        </div>
    </div>
</div>
