<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyBoarding | Find Your Perfect Stay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">

    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-black text-blue-600 tracking-tighter uppercase">
                        EasyBoarding<span class="text-yellow-500">.</span>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-gray-700 font-bold hover:text-blue-600 transition">Dashboard</a>
                            <a href="{{ route('boarding.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-700 transition shadow-md">
                                Post Ad
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 font-bold hover:text-blue-600 transition">Login</a>
                            <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-700 transition shadow-lg">
                                Post Ad
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <section class="relative bg-blue-900 h-[400px] flex items-center justify-center text-white">
        <div class="absolute inset-0 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1555854817-5b2247a8175f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" class="w-full h-full object-cover opacity-30" alt="Background">
        </div>
        <div class="relative z-10 text-center px-4 w-full">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 uppercase tracking-tight">බෝඩිමක් ලේසියෙන්ම සොයාගන්න</h1>
            <p class="text-lg md:text-xl text-gray-200 mb-8 font-medium italic">Find the best stay in just a few clicks.</p>

            <form action="/" method="GET" class="max-w-4xl mx-auto bg-white p-2 rounded-2xl shadow-2xl flex flex-col md:flex-row gap-2">

                <div class="flex-[2] flex items-center px-4 border-b md:border-b-0 md:border-r border-gray-100">
                    <i class="fas fa-search text-blue-500 mr-3 text-lg"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search by City or Name | නගරය හෝ නම මෙතන ටයිප් කරන්න..."
                           class="w-full p-4 text-gray-800 outline-none border-none focus:ring-0 font-bold text-sm">
                </div>

                <div class="flex-1 flex items-center px-4">
                    <i class="fas fa-venus-mars text-gray-400 mr-2"></i>
                    <select name="gender" class="w-full p-4 text-gray-800 outline-none border-none focus:ring-0 bg-transparent cursor-pointer font-black text-xs uppercase">
                        <option value="Anyone">Anyone (ඕනෑම අයෙකුට)</option>
                        <option value="Males Only" {{ request('gender') == 'Males Only' ? 'selected' : '' }}>Males Only (පිරිමි)</option>
                        <option value="Females Only" {{ request('gender') == 'Females Only' ? 'selected' : '' }}>Females Only (ගැහැණු)</option>
                    </select>
                </div>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-black py-4 px-12 rounded-xl transition shadow-lg shrink-0 uppercase tracking-widest text-sm">
                    Search
                </button>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 py-16">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">
                    @if(request('search') || (request('gender') != 'Anyone' && request('gender') != ""))
                        සෙවුම් ප්‍රතිඵල / Search Results ({{ $latestAds->count() }})
                    @else
                        අලුත්ම දැන්වීම් / Fresh Ads
                    @endif
                </h2>
            </div>
            @if(request('search') || request('gender') != 'Anyone')
                <a href="/" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg font-black text-[10px] hover:bg-red-100 transition uppercase tracking-widest">
                    Clear Search / මකන්න
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($latestAds as $ad)
                <div class="bg-white rounded-[40px] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 group">
                    <div class="relative h-60 overflow-hidden">
                        @php $images = json_decode($ad->images); @endphp
                        @if($images && count($images) > 0)
                            <img src="{{ asset('storage/' . $images[0]) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $ad->title }}">
                        @else
                            <img src="https://placehold.co/600x400?text=No+Image" class="w-full h-full object-cover">
                        @endif
                        <div class="absolute top-5 left-5">
                            <span class="bg-white/90 backdrop-blur text-blue-600 text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-sm border border-blue-50">Verified</span>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-800 truncate mb-1 group-hover:text-blue-600 transition">{{ $ad->title }}</h3>
                        <p class="text-gray-400 text-sm mb-6 flex items-center font-medium"><i class="fas fa-map-marker-alt mr-2 text-red-400"></i> {{ $ad->location }}</p>

                        <div class="flex justify-between items-center pt-6 border-t border-gray-50">
                            <div>
                                <p class="text-[10px] text-gray-300 uppercase font-black tracking-widest mb-1">Monthly</p>
                                <p class="text-2xl font-black text-gray-900">Rs. {{ number_format($ad->price) }}</p>
                            </div>
                            <a href="{{ route('boarding.show', $ad->id) }}" class="bg-blue-600 text-white p-4 rounded-2xl hover:bg-gray-900 transition shadow-lg">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-24 bg-white rounded-[50px] border-2 border-dashed border-gray-100">
                    <i class="fas fa-search-minus text-5xl text-gray-200 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800">ගැලපෙන තැන් කිසිවක් නැත</h3>
                    <p class="text-gray-400 mt-2">No boarding rooms found. Try a different city.</p>
                </div>
            @endforelse
        </div>
    </section>

    <footer class="bg-white border-t border-gray-100 py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-black text-blue-600 mb-2">EasyBoarding<span class="text-yellow-500">.</span></h2>
            <p class="text-gray-400 text-sm mb-10 font-medium tracking-tight tracking-widest">CONNECTING STUDENTS & WORKERS TO THEIR PERFECT HOMES.</p>
            <div class="pt-10 border-t border-gray-50">
                <p class="text-[10px] text-gray-300 font-black uppercase tracking-[5px]">&copy; 2026 EasyBoarding | Built by Harshana</p>
            </div>
        </div>
    </footer>

</body>
</html>
