<div 
    x-data="{
        activeSlide: 0,
        slides: [
            '/imgs/slide1.jpg',
            '/imgs/slide2.jpg',
            '/imgs/slide3.jpg'
        ],
        start() {
            setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length
            }, 8000) // cambia cada 5 segundos
        }
    }"
    x-init="start()"
    class="hidden xl:block relative w-full h-[450px] overflow-hidden"
>
    <!-- Slides -->
    <div class="relative w-full h-full">
        <template x-for="(slide, index) in slides" :key="index">
            <img 
                :src="slide" 
                class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000"
                x-transition.opacity.duration.700ms
                x-show="activeSlide === index"
            >
        </template>
    </div>

    <!-- Botón izquierda -->
    <button 
        @click="activeSlide = (activeSlide - 1 + slides.length) % slides.length"
        class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-gray-800 bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-70"
    >
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <!-- Botón derecha -->
    <button 
        @click="activeSlide = (activeSlide + 1) % slides.length"
        class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-gray-800 bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-70"
    >
        <i class="fa-solid fa-chevron-right"></i>
    </button>

    <!-- Indicadores -->
    <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-3">
        <template x-for="(slide, index) in slides" :key="index">
            <button 
                class="w-2 h-2 rounded-full border border-white"
                :class="activeSlide === index ? 'bg-white' : 'bg-transparent'"
                @click="activeSlide = index"
            ></button>
        </template>
    </div>
</div>
