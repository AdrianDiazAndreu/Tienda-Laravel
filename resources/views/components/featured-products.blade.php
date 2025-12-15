<section class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Future-Proof Cooling</h2>
                <p class="text-gray-500 text-sm">Our water-cooling products protect PC components from overheating, prolonging their lifespan.</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="text-blue-600 text-sm hover:underline">View All</a>
                <button id="prevBtn" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300">
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>
                <button id="nextBtn" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300">
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Slider -->
        <div class="relative overflow-hidden">
            <div id="slider" class="flex space-x-0 transition-transform duration-500">
                @foreach ($featured as $item)    
                    <!-- Producto -->
                    <div class="min-w-[220px] bg-white shadow-sm hover:shadow-md transition p-4 text-center cursor-pointer">
                        <img src={{ $item->image_url }} alt="Producto 1" class="mx-auto h-32 object-contain mb-4">
                        <h3 class="text-sm text-gray-700">{{ $item->name }}</h3>
                        <p class="text-lg font-bold text-gray-800 mt-2">{{ $item->price }}</p>
                        <p class="text-green-600 text-sm mt-1 flex items-center justify-center">
                            <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span> In stock
                        </p>
                    </div>
                @endforeach

                
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-6 mt-16">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Future-Proof Cooling</h2>
                <p class="text-gray-500 text-sm">Our water-cooling products protect PC components from overheating, prolonging their lifespan.</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="text-blue-600 text-sm hover:underline">View All</a>
                <button id="prevBtn2" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300">
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>
                <button id="nextBtn2" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300">
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Slider -->
        <div class="relative overflow-hidden">
            <div id="slider2" class="flex space-x-0 transition-transform duration-500">
                @foreach ($featured as $item)    
                    <!-- Producto -->
                    <div class="min-w-[220px] bg-white shadow-sm hover:shadow-md transition p-4 text-center cursor-pointer">
                        <img src={{ $item->image_url }} alt="Producto 1" class="mx-auto h-32 object-contain mb-4">
                        <h3 class="text-sm text-gray-700">{{ $item->name }}</h3>
                        <p class="text-lg font-bold text-gray-800 mt-2">{{ $item->price }}</p>
                        <p class="text-green-600 text-sm mt-1 flex items-center justify-center">
                            <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span> In stock
                        </p>
                    </div>
                @endforeach

                
            </div>
        </div>
    </div>
</section>

<script>
    const slider = document.getElementById('slider');
    const next = document.getElementById('nextBtn');
    const prev = document.getElementById('prevBtn');

    let scrollAmount = 0;

    next.addEventListener('click', () => {
        console.log("next")
        slider.scrollBy({ left: 240, behavior: 'smooth' });
    });

    prev.addEventListener('click', () => {
        slider.scrollBy({ left: -240, behavior: 'smooth' });
    });
</script>
