<x-app-layout>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-2xl sm:rounded-[35px] p-10 border border-gray-100">

                <form action="{{ route('boarding.update', $ad->id) }}" method="POST" enctype="multipart/form-data" id="edit-form">
                    @csrf
                    @method('PUT')

                    <div class="space-y-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">දැන්වීමේ නම</label>
                            <input type="text" name="title" value="{{ old('title', $ad->title) }}" required
                                   class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 font-bold text-gray-800 focus:bg-white transition-all">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">නගරය (Location)</label>
                                <input type="text" name="location" value="{{ old('location', $ad->location) }}" required placeholder="Ex: Wennappuwa"
                                       class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 font-bold text-gray-800 focus:bg-white transition-all">
                            </div>

                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">මාසික කුලිය (රු.)</label>
                                <input type="number" name="price" value="{{ old('price', $ad->price) }}" required
                                       class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 font-bold text-gray-800">
                            </div>

                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">සුදුසු වන්නේ</label>
                                <select name="gender" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 font-bold text-gray-800">
                                    <option value="Males Only" {{ $ad->gender == 'Males Only' ? 'selected' : '' }}>Males Only</option>
                                    <option value="Females Only" {{ $ad->gender == 'Females Only' ? 'selected' : '' }}>Females Only</option>
                                    <option value="Anyone" {{ $ad->gender == 'Anyone' ? 'selected' : '' }}>Anyone</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">දුරකථන අංකය</label>
                                <input type="text" name="contact" value="{{ old('contact', $ad->contact) }}" required
                                       class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 font-bold text-gray-800">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">විස්තරය</label>
                            <textarea name="description" rows="4" required
                                      class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 font-bold text-gray-800 focus:bg-white transition-all">{{ old('description', $ad->description) }}</textarea>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-[30px] border border-gray-100">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-4">දැනට පවතින පින්තූර (ඉවත් කිරීමට X ඔබන්න)</label>

                            <div class="flex flex-wrap gap-3 mb-6">
                                @php $images = json_decode($ad->images); @endphp
                                @if($images)
                                    @foreach($images as $index => $img)
                                        <div class="relative w-20 h-20 group ad-image-container" id="img-container-{{ $index }}">
                                            <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover rounded-xl border-2 border-white shadow-sm">

                                            <button type="button" onclick="removeImage('{{ $img }}', '{{ $index }}')"
                                                    class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs shadow-lg hover:bg-red-700 transition">
                                                <i class="fas fa-times"></i>
                                            </button>

                                            {{-- ඉවත් කළ පින්තූර track කිරීමට hidden input එකක් --}}
                                            <input type="hidden" name="existing_images[]" value="{{ $img }}" id="input-{{ $index }}">
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <label class="block text-[11px] font-black text-blue-600 mb-2 uppercase tracking-widest">අලුත් පින්තූර එකතු කරන්න</label>
                            <input type="file" name="images[]" multiple
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-6 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                        </div>

                        <div class="pt-8 flex justify-center">
                            <button type="submit" class="w-full md:w-auto bg-gray-900 text-white font-black py-5 px-20 rounded-2xl hover:bg-blue-600 transition transform hover:scale-[1.03] shadow-2xl tracking-widest">
                                දත්ත යාවත්කාලීන කරන්න
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function removeImage(imageName, index) {
            if(confirm('මෙම පින්තූරය ඉවත් කිරීමට ඔබට විශ්වාසද?')) {
                // UI එකෙන් අයින් කරනවා
                document.getElementById('img-container-' + index).style.display = 'none';
                // Hidden input එක අයින් කරනවා (එතකොට controller එකට මේක යන්නේ නැහැ)
                document.getElementById('input-' + index).remove();
            }
        }
    </script>
</x-app-layout>
