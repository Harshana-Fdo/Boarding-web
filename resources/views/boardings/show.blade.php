<x-app-layout>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <a href="/" class="inline-flex items-center text-blue-600 font-bold mb-6 hover:text-blue-800 transition group">
                <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition"></i> ආපසු මුල් පිටුවට
            </a>

            <div class="bg-white rounded-[40px] shadow-2xl overflow-hidden border border-gray-100">

                @php $images = json_decode($ad->images); @endphp
                @if($images && count($images) > 0)
                    <div class="relative h-[500px] group overflow-hidden bg-gray-900">
                        @foreach($images as $index => $img)
                            <img src="{{ asset('storage/' . $img) }}"
                                 class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                                 id="slide-{{ $index }}">
                        @endforeach

                        <button onclick="changeSlide(-1)" class="absolute left-6 top-1/2 -translate-y-1/2 z-20 bg-black/30 hover:bg-black/60 text-white w-14 h-14 rounded-full flex items-center justify-center transition backdrop-blur-sm">
                            <i class="fas fa-chevron-left text-xl"></i>
                        </button>

                        <button onclick="changeSlide(1)" class="absolute right-6 top-1/2 -translate-y-1/2 z-20 bg-black/30 hover:bg-black/60 text-white w-14 h-14 rounded-full flex items-center justify-center transition backdrop-blur-sm">
                            <i class="fas fa-chevron-right text-xl"></i>
                        </button>

                        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex space-x-3 bg-black/20 px-4 py-2 rounded-full backdrop-blur-md">
                            @foreach($images as $index => $img)
                                <button onclick="goToSlide({{ $index }})"
                                        class="w-2.5 h-2.5 rounded-full border border-white/50 transition-all duration-300 {{ $index === 0 ? 'bg-white w-6' : 'bg-white/30' }}"
                                        id="dot-{{ $index }}"></button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="p-8 md:p-12">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-8">
                        <div class="flex-1">
                            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-4 leading-tight">{{ $ad->title }}</h1>
                            <p class="text-2xl text-blue-600 font-bold flex items-center">
                                <i class="fas fa-map-marker-alt mr-3"></i> {{ $ad->location }}
                            </p>
                        </div>

                        <div class="bg-gray-50 p-8 rounded-[35px] border border-gray-100 text-center min-w-[280px] shadow-inner">
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-[0.2em] mb-2">Monthly Rent</p>
                            <p class="text-5xl font-black text-gray-900">Rs. {{ number_format($ad->price) }}</p>
                            <p class="text-blue-500 text-sm mt-2 font-bold italic">Negotiable</p>
                        </div>
                    </div>

                    <hr class="my-10 border-gray-100">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                        <div class="lg:col-span-2">
                            <h3 class="text-2xl font-black text-gray-800 mb-6 flex items-center">
                                <span class="w-2 h-8 bg-blue-600 rounded-full mr-4"></span>
                                Description
                            </h3>
                            <p class="text-gray-600 leading-relaxed text-lg whitespace-pre-line bg-blue-50/30 p-6 rounded-3xl border border-blue-50">
                                {{ $ad->description }}
                            </p>

                            <div class="mt-10 flex flex-wrap gap-4">
                                <div class="bg-white border border-gray-200 px-6 py-3 rounded-2xl flex items-center shadow-sm">
                                    <i class="fas fa-venus-mars text-blue-500 mr-3 text-xl"></i>
                                    <span class="font-bold text-gray-700">Suitable for: {{ $ad->gender }}</span>
                                </div>
                                <div class="bg-white border border-gray-200 px-6 py-3 rounded-2xl flex items-center shadow-sm">
                                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                                    <span class="font-bold text-gray-700">Verified Listing</span>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-1">
                            <div class="bg-blue-600 rounded-[40px] p-10 text-white shadow-2xl sticky top-24 relative overflow-hidden group">
                                <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full group-hover:scale-110 transition duration-700"></div>

                                <h4 class="text-xl font-bold mb-6 relative">Contact Details</h4>
                                <div class="space-y-6 relative">
                                    <div class="flex flex-col items-center justify-center p-6 bg-white/10 rounded-[30px] border border-white/20">
                                        <div class="w-14 h-14 bg-white text-blue-600 rounded-full flex items-center justify-center mb-4 shadow-xl">
                                            <i class="fas fa-phone text-2xl"></i>
                                        </div>
                                        <p class="text-3xl font-black tracking-tighter">{{ $ad->contact }}</p>
                                        <p class="text-blue-100 text-xs mt-2 font-bold uppercase tracking-widest">Call the owner now</p>
                                    </div>
                                    <p class="text-xs text-blue-100 leading-relaxed text-center italic">"බෝඩිම පරීක්ෂා කිරීමට යාමට පෙර අයිතිකරු අමතා වේලාවක් වෙන් කරවා ගන්න."</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentSlide = 0;
        const totalSlides = {{ count($images ?? []) }};

        function showSlide(n) {
            for (let i = 0; i < totalSlides; i++) {
                const slide = document.getElementById('slide-' + i);
                const dot = document.getElementById('dot-' + i);

                if (i === n) {
                    slide.classList.remove('opacity-0');
                    slide.classList.add('opacity-100');
                    dot.classList.remove('bg-white/30', 'w-2.5');
                    dot.classList.add('bg-white', 'w-6');
                } else {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0');
                    dot.classList.remove('bg-white', 'w-6');
                    dot.classList.add('bg-white/30', 'w-2.5');
                }
            }
        }

        function changeSlide(n) {
            currentSlide = (currentSlide + n + totalSlides) % totalSlides;
            showSlide(currentSlide);
        }

        function goToSlide(n) {
            currentSlide = n;
            showSlide(currentSlide);
        }

        // Auto-play (Optional: මකන්න පුළුවන් අවශ්‍ය නැත්නම්)
        setInterval(() => changeSlide(1), 5000);
    </script>
</x-app-layout>
