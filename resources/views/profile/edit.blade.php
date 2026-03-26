<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('මගේ ගිණුමේ විස්තර') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6 flex justify-end">
                <a href="{{ route('dashboard') }}" class="bg-gray-800 text-white px-6 py-2 rounded-xl text-sm font-bold hover:bg-blue-600 transition shadow-sm">
                    Dashboard එකට යන්න
                </a>
            </div>

            <div class="bg-white shadow-xl sm:rounded-[35px] border border-gray-100 p-10">
                <div class="max-w-xl mx-auto text-center">

                    <div class="mb-8 text-center">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2563eb&color=fff&size=128"
                             class="w-32 h-32 rounded-full border-4 border-blue-50 shadow-md mx-auto mb-4" alt="Profile">
                        <h3 class="text-2xl font-black text-gray-800">{{ $user->name }}</h3>
                        <p class="text-gray-500">{{ $user->email }}</p>
                    </div>

                    <form method="post" action="{{ route('profile.update') }}" style="text-align: left;">
                        @csrf
                        @method('patch')

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-size: 11px; font-weight: 900; color: #9ca3af; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px;">මගේ නම</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                                   class="w-full border-gray-200 bg-gray-50 rounded-2xl p-4 font-bold text-gray-800 focus:bg-white transition-all shadow-sm">
                        </div>

                        <div style="margin-bottom: 30px;">
                            <label style="display: block; font-size: 11px; font-weight: 900; color: #9ca3af; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px;">ඊමේල් ලිපිනය</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full border-gray-200 bg-gray-50 rounded-2xl p-4 font-bold text-gray-800 focus:bg-white transition-all shadow-sm">
                        </div>

                        <div style="padding-top: 20px; border-top: 1px solid #f3f4f6;">
                            <button type="submit"
                                    style="width: 100%; background-color: #2563eb; color: white; font-weight: 900; padding: 16px; border-radius: 20px; border: none; cursor: pointer; font-size: 16px; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);">
                                තොරතුරු යාවත්කාලීන කරන්න
                            </button>
                        </div>

                        @if (session('status') === 'profile-updated')
                            <p style="text-align: center; font-weight: bold; color: #059669; margin-top: 20px;">
                                ✅ සාර්ථකව යාවත්කාලීන කරන ලදී!
                            </p>
                        @endif
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
