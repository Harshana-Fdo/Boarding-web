<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Dashboard') }}
            </h2>
            <a href="/" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-600 transition shadow-sm">
                <i class="fas fa-home mr-2"></i> Go to Home Page
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm" role="alert">
                <p class="font-bold">සාර්ථකයි!</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="py-12" style="background-color: #f3f4f6; min-height: 100vh;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6 p-6" style="background-color: white; border-radius: 15px; border-left: 6px solid #2563eb; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 style="font-size: 1.5rem; font-weight: bold; color: #1e40af;">ආයුබෝවන්, {{ Auth::user()->name }}!</h3>
                        <p style="color: #4b5563;">ඔබේ බෝඩිං දැන්වීම් මෙතැනින් පහසුවෙන් පාලනය කරන්න.</p>
                    </div>
                    <a href="/" class="hidden md:block border-2 border-blue-600 text-blue-600 px-6 py-2 rounded-xl font-bold hover:bg-blue-600 hover:text-white transition">
                        View Website
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div style="background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%); padding: 2rem; border-radius: 20px; color: white; text-align: center;">
                    <h3 style="font-size: 1.25rem; font-weight: bold;">Post a New Ad</h3>
                    <p style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 1.5rem;">නව දැන්වීමක් ඇතුළත් කරන්න</p>
                    <a href="{{ route('boarding.create') }}" style="background-color: #facc15; color: #1e3a8a; font-weight: bold; padding: 0.75rem 1.5rem; border-radius: 10px; text-decoration: none; display: block; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
                        START NOW
                    </a>
                </div>

                <div style="background-color: white; padding: 2rem; border-radius: 20px; border: 1px solid #e5e7eb; text-align: center;">
                    <p style="color: #9ca3af; font-size: 0.75rem; font-weight: bold; letter-spacing: 0.1em; text-transform: uppercase;">Active Ads</p>
                    <h2 style="font-size: 3rem; font-weight: 900; color: #1f2937; margin: 0.5rem 0;">{{ $adCount ?? 0 }}</h2>
                    <p style="color: #2563eb; font-weight: bold;">මගේ දැන්වීම් සංඛ්‍යාව</p>
                </div>

                <div style="background-color: white; padding: 2rem; border-radius: 20px; border: 1px solid #e5e7eb; text-align: center;">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" style="width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 1rem; border: 4px solid #dbeafe;" alt="Profile">
                    <h3 style="font-weight: bold; color: #374151;">{{ Auth::user()->name }}</h3>
                    <p style="font-size: 0.75rem; color: #6b7280;">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div style="background-color: white; border-radius: 20px; overflow: hidden; border: 1px solid #e5e7eb; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);">
                <div style="padding: 1.5rem; border-bottom: 1px solid #e5e7eb; background-color: #f9fafb;">
                    <h4 style="font-weight: bold; color: #374151;">මගේ දැන්වීම් ලැයිස්තුව (My Listings)</h4>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; text-align: left; border-collapse: collapse;">
                        <thead style="background-color: #f9fafb; color: #6b7280; font-size: 0.75rem; text-transform: uppercase;">
                            <tr>
                                <th style="padding: 1rem 1.5rem;">පින්තූරය</th>
                                <th style="padding: 1rem 1.5rem;">දැන්වීමේ නම</th>
                                <th style="padding: 1rem 1.5rem;">මිල (රු.)</th>
                                <th style="padding: 1rem 1.5rem;">තත්ත්වය</th>
                                <th style="padding: 1rem 1.5rem;">ක්‍රියාකාරකම්</th>
                            </tr>
                        </thead>
                        <tbody style="color: #4b5563; font-size: 0.875rem;">
                            @forelse($myAds as $ad)
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 1rem 1.5rem;">
                                        @php $images = json_decode($ad->images); @endphp
                                        @if($images && count($images) > 0)
                                            <img src="{{ asset('storage/' . $images[0]) }}"
                                                 style="width: 60px; height: 45px; object-fit: cover; border-radius: 8px;"
                                                 alt="Ad Image"
                                                 onerror="this.onerror=null;this.src='https://placehold.co/60x45?text=No+Image';">
                                        @else
                                            <div style="width: 60px; height: 45px; background-color: #e5e7eb; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 8px;">No Image</div>
                                        @endif
                                    </td>
                                    <td style="padding: 1rem 1.5rem; font-weight: 600; color: #1f2937;">
                                        <a href="{{ route('boarding.show', $ad->id) }}" style="color: #2563eb; text-decoration: none; hover: underline;">{{ $ad->title }}</a>
                                    </td>
                                    <td style="padding: 1rem 1.5rem; font-weight: bold; color: #059669;">Rs. {{ number_format($ad->price) }}</td>
                                    <td style="padding: 1rem 1.5rem;">
                                        <span style="background-color: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: bold;">Active</span>
                                    </td>
                                    <td style="padding: 1rem 1.5rem;">
                                        <div style="display: flex; align-items: center; gap: 1.5rem;">
                                            <a href="{{ route('boarding.edit', $ad->id) }}" style="color: #2563eb; font-weight: bold; display: flex; align-items: center; gap: 0.4rem; text-decoration: none;">
                                                <i class="fas fa-edit"></i> සංස්කරණය
                                            </a>

                                            <form action="{{ route('boarding.destroy', $ad->id) }}" method="POST" onsubmit="return confirm('මෙම දැන්වීම මකා දැමීමට ඔබට විශ්වාසද?');" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="color: #ef4444; font-weight: bold; display: flex; align-items: center; gap: 0.4rem; border: none; background: none; cursor: pointer; padding: 0;">
                                                    <i class="fas fa-trash-alt"></i> මකන්න
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 3rem; text-align: center; color: #9ca3af;">
                                        ඔබ තවමත් කිසිදු දැන්වීමක් පළ කර නොමැත.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
